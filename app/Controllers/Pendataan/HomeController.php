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

        // Utamakan daftar AREA. Admin dapat membuka Saldo Barang untuk
        // melihat seluruh jenis barang yang kurang pada area tersebut.
        $shortageAreas = $shortageQuery
            ->select('a.id_area, a.kode_area, a.nama_area')
            ->select(
                'COUNT(DISTINCT s.id_barang) AS jenis_kurang, ' .
                'MIN(b.nama_barang) AS contoh_barang',
                false
            )
            ->groupBy(['a.id_area', 'a.kode_area', 'a.nama_area'])
            ->orderBy('jenis_kurang', 'DESC')
            ->orderBy('a.nama_area', 'ASC')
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

        return view('pendataan/dashboard', [
            'title' => 'Dashboard Pendataan Barang',
            'summary' => $summary,
            'shortageAreas' => $shortageAreas,
            'damagedItems' => $damagedItems,
            'asOf' => $today,
        ]);
    }
}
