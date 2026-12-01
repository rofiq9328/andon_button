<?php

namespace App\Controllers\Pendataan;

use App\Controllers\BaseController;

class HomeController extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));

        // Kartu ringkasan memakai query agregasi, bukan mengambil semua baris.
        $summary = [
            'area' => (int) $db->table('area')->where('status', 1)->countAllResults(),
            'barang' => (int) $db->table('barang')->where('status', 1)->countAllResults(),
            'kurang' => 0,
            'transaksi_hari_ini' => (int) $db->table('transaksi_barang')
                ->where('status_transaksi', 'DIPOSTING')
                ->where('tanggal_transaksi >=', $today . ' 00:00:00')
                ->where('tanggal_transaksi <', $tomorrow . ' 00:00:00')
                ->countAllResults(),
        ];

        // Selaras dengan Saldo Barang: bandingkan standar yang aktif dan berlaku
        // hari ini dengan stok BAIK. LEFT JOIN tetap mendeteksi barang yang
        // belum mempunyai saldo sama sekali (stok = 0).
        // Tabel saldo unik pada (id_area, id_barang, kondisi); tidak perlu
        // memuat seluruh saldo atau membuat agregasi besar di dashboard.
        $shortageQuery = $db->table('standar_barang_area s')
            ->join('area a', 'a.id_area = s.id_area')
            ->join('barang b', 'b.id_barang = s.id_barang')
            ->join('satuan u', 'u.id_satuan = b.id_satuan', 'left')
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

        // Hitungan tetap dari seluruh area-barang, tabel hanya mengambil 8.
        $summary['kurang'] = (int) (clone $shortageQuery)->countAllResults();
        $shortages = $shortageQuery
            ->select('a.kode_area, a.nama_area, b.kode_barang, b.nama_barang, u.kode_satuan')
            ->select(
                's.jumlah_standar, COALESCE(sb.jumlah, 0) AS stok_baik, ' .
                '(s.jumlah_standar - COALESCE(sb.jumlah, 0)) AS kekurangan',
                false
            )
            ->orderBy('COALESCE(sb.jumlah, 0) / NULLIF(s.jumlah_standar, 0)', 'ASC', false)
            ->orderBy('a.nama_area', 'ASC')
            ->orderBy('b.nama_barang', 'ASC')
            ->limit(8)
            ->get()
            ->getResultArray();

        // Aktivitas hanya transaksi yang sudah memengaruhi saldo.
        $recentTransactions = $db->table('transaksi_barang t')
            ->select(
                't.id_transaksi, t.nomor_transaksi, t.jenis_transaksi, ' .
                't.tanggal_transaksi, u.full_name AS nama_pencatat, u.username'
            )
            ->join('users u', 'u.id = t.dibuat_oleh', 'left')
            ->where('t.status_transaksi', 'DIPOSTING')
            ->orderBy('t.tanggal_transaksi', 'DESC')
            ->orderBy('t.id_transaksi', 'DESC')
            ->limit(8)
            ->get()
            ->getResultArray();

        // Ambil area terkait hanya untuk 8 transaksi terpilih.
        // Tidak ada query per transaksi (menghindari N+1).
        $areaByTransaction = [];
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
                    $areaByTransaction[$id][$label] = $label;
                }
            }
        }

        foreach ($recentTransactions as &$transaction) {
            $areas = array_values($areaByTransaction[(int) $transaction['id_transaksi']] ?? []);
            $transaction['area_ringkas'] = $areas === []
                ? '-'
                : $areas[0] . (count($areas) > 1 ? ' +' . (count($areas) - 1) . ' lainnya' : '');
        }
        unset($transaction);

        return view('pendataan/dashboard', [
            'title' => 'Dashboard Pendataan Barang',
            'summary' => $summary,
            'shortages' => $shortages,
            'recentTransactions' => $recentTransactions,
            'asOf' => $today,
        ]);
    }
}
