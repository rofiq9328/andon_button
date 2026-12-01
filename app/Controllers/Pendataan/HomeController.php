<?php

namespace App\Controllers\Pendataan;

use App\Controllers\BaseController;

class HomeController extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $today = date('Y-m-d');

        $summary = [
            'area' => (int) $db->table('area')->where('status', 1)->countAllResults(),
            'area_kurang' => 0,
            'barang_kurang' => 0,
            'area_rusak' => 0,
            'barang_rusak' => 0,
        ];

        // Selaras dengan menu Saldo Barang: kekurangan dihitung dari
        // standar aktif yang berlaku hari ini dikurangi stok kondisi BAIK.
        // LEFT JOIN membuat kebutuhan dengan stok nol tetap terdeteksi.
        $shortageQuery = $db->table('standar_barang_area s')
            ->join('area a', 'a.id_area = s.id_area')
            ->join('barang b', 'b.id_barang = s.id_barang')
            ->join(
                'saldo_barang_area sb',
                "sb.id_area = s.id_area AND sb.id_barang = s.id_barang AND sb.kondisi = 'BAIK'",
                'left'
            )
            ->where('s.status', 1)
            ->where('a.status', 1)
            ->where('b.status', 1)
            ->where('a.fungsi_stok !=', 'PENYIMPANAN')
            ->where('s.berlaku_mulai <=', $today)
            ->groupStart()
                ->where('s.berlaku_sampai', null)
                ->orWhere('s.berlaku_sampai >=', $today)
            ->groupEnd()
            ->where('s.jumlah_standar > COALESCE(sb.jumlah, 0)', null, false);

        // Jumlah baris kebutuhan kurang dan jumlah area terdampak
        // dihitung dari seluruh data, bukan hanya 10 yang ditampilkan.
        $summary['barang_kurang'] = (int) (clone $shortageQuery)->countAllResults();

        $shortageAreaCount = (clone $shortageQuery)
            ->select('COUNT(DISTINCT s.id_area) AS total', false)
            ->get()
            ->getRowArray();
        $summary['area_kurang'] = (int) ($shortageAreaCount['total'] ?? 0);

        // Daftar tindak lanjut: tampilkan barang dan kekurangannya langsung,
        // bukan hanya satu contoh barang per area. Jumlah tetap dihitung
        // dari seluruh standar aktif; hanya 10 baris yang dirender.
        $shortageItems = $shortageQuery
            ->join('satuan u', 'u.id_satuan = b.id_satuan', 'left')
            ->select([
                'a.id_area', 'a.kode_area', 'a.nama_area',
                'b.kode_barang', 'b.nama_barang', 'u.kode_satuan',
                's.jumlah_standar',
            ])
            ->select(
                'COALESCE(sb.jumlah, 0) AS stok_baik, ' .
                '(s.jumlah_standar - COALESCE(sb.jumlah, 0)) AS kekurangan',
                false
            )
            ->orderBy('COALESCE(sb.jumlah, 0) / NULLIF(s.jumlah_standar, 0)', 'ASC', false)
            ->orderBy('a.nama_area', 'ASC')
            ->orderBy('b.nama_barang', 'ASC')
            ->limit(10)
            ->get()
            ->getResultArray();

        // Stok RUSAK ditampilkan terpisah dari kebutuhan yang kurang.
        // Barang RUSAK bisa berada di area dengan kebutuhan yang sudah
        // terpenuhi, sehingga tidak boleh ikut tersaring oleh standar.
        $damagedQuery = $db->table('saldo_barang_area sb')
            ->join('area a', 'a.id_area = sb.id_area')
            ->join('barang b', 'b.id_barang = sb.id_barang')
            ->join('satuan u', 'u.id_satuan = b.id_satuan', 'left')
            ->where('sb.kondisi', 'RUSAK')
            ->where('sb.jumlah >', 0)
            ->where('a.status', 1)
            ->where('b.status', 1);

        $summary['barang_rusak'] = (int) (clone $damagedQuery)->countAllResults();
        $damagedAreaCount = (clone $damagedQuery)
            ->select('COUNT(DISTINCT sb.id_area) AS total', false)
            ->get()
            ->getRowArray();
        $summary['area_rusak'] = (int) ($damagedAreaCount['total'] ?? 0);

        // Hanya 10 baris agar dashboard ringan. Rincian lengkap tetap
        // tersedia di Saldo Barang melalui tautan area/barang.
        $damagedItems = $damagedQuery
            ->select([
                'a.id_area',
                'a.kode_area',
                'a.nama_area',
                'b.kode_barang',
                'b.nama_barang',
                'u.kode_satuan',
                'sb.jumlah',
                'sb.updated_at',
            ])
            ->orderBy('sb.updated_at', 'DESC')
            ->orderBy('a.nama_area', 'ASC')
            ->orderBy('b.nama_barang', 'ASC')
            ->limit(10)
            ->get()
            ->getResultArray();


        // Hanya aktivitas yang sudah memengaruhi saldo. Batasi 8 transaksi
        // terbaru agar dashboard tetap cepat dan tanpa N+1 query detail.
        $recentTransactions = $db->table('transaksi_barang t')
            ->select([
                't.id_transaksi',
                't.nomor_transaksi',
                't.jenis_transaksi',
                't.tanggal_transaksi',
                'u.full_name AS nama_pencatat',
                'u.username',
            ])
            ->join('users u', 'u.id = t.dibuat_oleh', 'left')
            ->where('t.status_transaksi', 'DIPOSTING')
            ->orderBy('t.tanggal_transaksi', 'DESC')
            ->orderBy('t.id_transaksi', 'DESC')
            ->limit(8)
            ->get()
            ->getResultArray();

        $areasByTransaction = [];
        if ($recentTransactions !== []) {
            $ids = array_map('intval', array_column($recentTransactions, 'id_transaksi'));
            $types = [];
            foreach ($recentTransactions as $transaction) {
                $types[(int) $transaction['id_transaksi']] = $transaction['jenis_transaksi'];
            }

            $details = $db->table('detail_transaksi_barang d')
                ->select('d.id_transaksi, asal.nama_area AS area_asal, tujuan.nama_area AS area_tujuan')
                ->join('area asal', 'asal.id_area = d.id_area_asal', 'left')
                ->join('area tujuan', 'tujuan.id_area = d.id_area_tujuan', 'left')
                ->whereIn('d.id_transaksi', $ids)
                ->get()
                ->getResultArray();

            foreach ($details as $detail) {
                $id = (int) $detail['id_transaksi'];
                $from = trim((string) ($detail['area_asal'] ?? ''));
                $to = trim((string) ($detail['area_tujuan'] ?? ''));
                $type = $types[$id] ?? '';

                if ($type === 'TRANSFER' && $from !== '' && $to !== '') {
                    $label = $from . ' → ' . $to;
                } elseif (in_array($type, ['PENERIMAAN', 'SALDO_AWAL', 'PENEMPATAN'], true)) {
                    $label = $to !== '' ? $to : $from;
                } elseif ($type === 'PENGELUARAN') {
                    $label = $from !== '' ? $from : $to;
                } else {
                    $label = $from !== '' && $to !== '' && $from !== $to
                        ? $from . ' → ' . $to
                        : ($to !== '' ? $to : $from);
                }

                if ($label !== '') {
                    $areasByTransaction[$id][$label] = $label;
                }
            }
        }

        foreach ($recentTransactions as &$transaction) {
            $areas = array_values($areasByTransaction[(int) $transaction['id_transaksi']] ?? []);
            $transaction['area_ringkas'] = $areas === []
                ? '-'
                : $areas[0] . (count($areas) > 1 ? ' +' . (count($areas) - 1) . ' lainnya' : '');
        }
        unset($transaction);

        return view('pendataan/dashboard', [
            'title' => 'Dashboard Pendataan Barang',
            'summary' => $summary,
            'shortageItems' => $shortageItems,
            'damagedItems' => $damagedItems,
            'recentTransactions' => $recentTransactions,
            'asOf' => $today,
        ]);
    }
}
