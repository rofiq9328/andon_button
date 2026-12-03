<?php

namespace App\Controllers\Pendataan;

use App\Controllers\BaseController;
use App\Libraries\Roles;
use App\Models\Pendataan\AreaModel;
use App\Models\Pendataan\StandarBarangAreaModel;

class StandarBarangAreaController extends BaseController
{
    private function adminOnly()
    {
        if (!Roles::has('admin')) {
            session()->setFlashdata('error', 'Hanya Admin yang dapat mengubah Kebutuhan Area.');
            return redirect()->to('pendataan/master/kebutuhan-area');
        }

        return null;
    }

    public function index()
    {
        $db = db_connect();
        $today = date('Y-m-d');
        $areaFilter = trim((string) $this->request->getGet('area'));
        $keyword = trim((string) $this->request->getGet('q'));

        // Hanya satu baris per area di daftar utama. Jumlah kebutuhan
        // dihitung sekali untuk semua area, bukan query di setiap baris.
        $dateSql = $db->escape($today);
        $counts = $db->table('standar_barang_area s')
            ->select(
                's.id_area, ' .
                'COUNT(DISTINCT s.id_barang) AS jenis_terdaftar, ' .
                'COUNT(DISTINCT CASE WHEN s.status = 1 ' .
                'AND s.berlaku_mulai <= ' . $dateSql . ' ' .
                'AND (s.berlaku_sampai IS NULL OR s.berlaku_sampai >= ' . $dateSql . ') ' .
                'THEN s.id_barang ELSE NULL END) AS jenis_berlaku',
                false
            )
            ->groupBy('s.id_area')
            ->get()
            ->getResultArray();

        $countsByArea = [];
        foreach ($counts as $entry) {
            $countsByArea[(int) $entry['id_area']] = $entry;
        }

        $areas = (new AreaModel())
            ->where('status', 1)
            ->orderBy('nama_area', 'ASC')
            ->findAll();

        $areaRows = [];
        $areasWithNeeds = 0;
        foreach ($areas as $area) {
            $areaId = (int) $area['id_area'];
            $count = $countsByArea[$areaId] ?? [];
            $active = (int) ($count['jenis_berlaku'] ?? 0);
            if ($active > 0) {
                $areasWithNeeds++;
            }

            if ($areaFilter !== '' && ctype_digit($areaFilter) && (int) $areaFilter !== $areaId) {
                continue;
            }
            if ($keyword !== '' && stripos($area['nama_area'] . ' ' . $area['kode_area'], $keyword) === false) {
                continue;
            }

            $area['jenis_berlaku'] = $active;
            $area['jenis_terdaftar'] = (int) ($count['jenis_terdaftar'] ?? 0);
            $areaRows[] = $area;
        }

        // Katalog ini hanya dipakai Admin di modal tambah/ubah.
        $barang = Roles::has('admin')
            ? $db->table('barang b')
                ->select([
                    'b.id_barang', 'b.kode_barang', 'b.nama_barang',
                    'b.id_kategori', 'b.merek', 'b.model_tipe',
                    'k.nama_kategori', 'u.kode_satuan',
                ])
                ->join('kategori_barang k', 'k.id_kategori = b.id_kategori', 'left')
                ->join('satuan u', 'u.id_satuan = b.id_satuan', 'left')
                ->where('b.status', 1)
                ->orderBy('b.nama_barang', 'ASC')
                ->get()->getResultArray()
            : [];

        return view('pendataan/master/kebutuhan_area', [
            'title'         => 'Kebutuhan Area',
            'areaRows'      => $areaRows,
            'areas'         => $areas,
            'barang'        => $barang,
            'areasWithNeeds'=> $areasWithNeeds,
            'filter'        => [
                'area' => $areaFilter,
                'q'    => $keyword,
            ],
        ]);
    }

    /**
     * Rincian satu area, termasuk standar berakhir/nonaktif untuk histori.
     * Seluruh role Pendataan yang dapat melihat daftar boleh membacanya.
     */
    public function areaDetails(int $id)
    {
        $area = (new AreaModel())->where('status', 1)->find($id);
        if (!$area) {
            return $this->response->setStatusCode(404)->setJSON([
                'ok' => false,
                'message' => 'Area tidak ditemukan atau sudah nonaktif.',
            ]);
        }

        $items = db_connect()->table('standar_barang_area s')
            ->select([
                's.id_standar', 's.id_area', 's.id_barang',
                's.jumlah_standar', 's.berlaku_mulai', 's.berlaku_sampai',
                's.status', 's.keterangan',
                'b.kode_barang', 'b.nama_barang', 'u.kode_satuan',
            ])
            ->join('barang b', 'b.id_barang = s.id_barang')
            ->join('satuan u', 'u.id_satuan = b.id_satuan', 'left')
            ->where('s.id_area', $id)
            ->orderBy('b.nama_barang', 'ASC')
            ->orderBy('s.berlaku_mulai', 'DESC')
            ->get()->getResultArray();

        return $this->response->setJSON([
            'ok'    => true,
            'today' => date('Y-m-d'),
            'area'  => [
                'id_area'   => (int) $area['id_area'],
                'kode_area' => $area['kode_area'],
                'nama_area' => $area['nama_area'],
            ],
            'items' => $items,
        ]);
    }

    /**
     * Satu area memiliki daftar kebutuhan sendiri. Halaman ini hanya
     * menampilkan standar yang sedang berlaku pada tanggal efektif.
     * Riwayat standar lama tetap tersedia di halaman daftar.
     */
    /**
     * Tautan dari versi lama diarahkan ke daftar dengan modal terbuka.
     * Riwayat browser atau bookmark /atur tetap dapat digunakan.
     */
    public function legacyAreaEditor()
    {
        if ($response = $this->adminOnly()) {
            return $response;
        }

        $params = ['modal' => 1];
        $area = trim((string) $this->request->getGet('area'));
        $date = trim((string) $this->request->getGet('mulai'));
        if (ctype_digit($area) && (int) $area > 0) {
            $params['area'] = (int) $area;
        }
        if ($this->isValidDate($date) && $date >= date('Y-m-d')) {
            $params['mulai'] = $date;
        }

        return redirect()->to(
            base_url('pendataan/master/kebutuhan-area') . '?' . http_build_query($params)
        );
    }

    /**
     * Berikan daftar kebutuhan yang berlaku untuk modal sesuai area + tanggal.
     * Tidak mengubah data dan hanya bisa dipanggil Admin.
     */
    public function areaData()
    {
        if (!Roles::has('admin')) {
            return $this->response->setStatusCode(403)->setJSON([
                'ok' => false, 'message' => 'Akses hanya untuk Admin.',
            ]);
        }

        $areaRaw = trim((string) $this->request->getGet('area'));
        $areaId = ctype_digit($areaRaw) ? (int) $areaRaw : 0;
        $effectiveDate = trim((string) $this->request->getGet('mulai'));
        $today = date('Y-m-d');

        if ($areaId < 1 || !$this->isValidDate($effectiveDate) || $effectiveDate < $today) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok' => false, 'message' => 'Pilih area dan tanggal berlaku yang valid.',
            ]);
        }

        $area = (new AreaModel())->where('status', 1)->find($areaId);
        if (!$area) {
            return $this->response->setStatusCode(404)->setJSON([
                'ok' => false, 'message' => 'Area tidak tersedia atau sudah nonaktif.',
            ]);
        }

        return $this->response->setJSON([
            'ok' => true,
            'area' => [
                'id_area' => (int) $area['id_area'],
                'nama_area' => $area['nama_area'],
                'kode_area' => $area['kode_area'],
            ],
            'existing' => $this->getActiveAreaStandards($areaId, $effectiveDate),
        ]);
    }

    private function getActiveAreaStandards(int $areaId, string $date): array
    {
        return db_connect()->table('standar_barang_area s')
            ->select([
                's.id_standar', 's.id_area', 's.id_barang',
                's.jumlah_standar', 's.berlaku_mulai', 's.berlaku_sampai',
                's.keterangan', 'b.kode_barang', 'b.nama_barang', 'u.kode_satuan',
            ])
            ->join('barang b', 'b.id_barang = s.id_barang')
            ->join('satuan u', 'u.id_satuan = b.id_satuan', 'left')
            ->where('s.id_area', $areaId)
            ->where('s.status', 1)
            ->where('b.status', 1)
            ->where('s.berlaku_mulai <=', $date)
            ->groupStart()
                ->where('s.berlaku_sampai', null)
                ->orWhere('s.berlaku_sampai >=', $date)
            ->groupEnd()
            ->orderBy('b.nama_barang', 'ASC')
            ->get()->getResultArray();
    }

    private function normalizeQuantity($raw): ?string
    {
        if (!is_scalar($raw)) {
            return null;
        }

        $value = trim((string) $raw);
        if (!preg_match('/^\d{1,12}(?:\.\d{1,2})?$/', $value) || (float) $value <= 0) {
            return null;
        }

        return number_format((float) $value, 2, '.', '');
    }

    /**
     * Satu permintaan menyimpan perubahan banyak barang secara atomik.
     * Jumlah lama yang sudah berjalan ditutup H-1, lalu periode baru
     * dibuat untuk menjaga laporan dan riwayat standar.
     */
    public function saveAreaBulk()
    {
        if ($response = $this->adminOnly()) {
            return $response;
        }

        $db = db_connect();
        $today = date('Y-m-d');
        $areaRaw = trim((string) $this->request->getPost('id_area'));
        $areaId = ctype_digit($areaRaw) ? (int) $areaRaw : 0;
        $effectiveDate = trim((string) $this->request->getPost('berlaku_mulai'));
        $existingInput = $this->request->getPost('existing');
        $newInput = $this->request->getPost('baru');
        $existingInput = is_array($existingInput) ? $existingInput : [];
        $newInput = is_array($newInput) ? $newInput : [];

        $validDate = $this->isValidDate($effectiveDate) && $effectiveDate >= $today;
        $url = 'pendataan/master/kebutuhan-area?area=' . $areaId .
            '&modal=1&mulai=' . rawurlencode($validDate ? $effectiveDate : $today);
        $returnUrl = 'pendataan/master/kebutuhan-area?area=' . $areaId;
        $fail = static function (array $errors) use ($url, $areaId, $effectiveDate, $existingInput, $newInput) {
            return redirect()->to($url)
                ->with('bulk_errors', $errors)
                ->with('bulk_draft', [
                    'id_area' => $areaId,
                    'berlaku_mulai' => $effectiveDate,
                    'existing' => $existingInput,
                    'baru' => $newInput,
                ]);
        };

        $errors = [];
        if ($areaId < 1 || !(new AreaModel())->where('status', 1)->find($areaId)) {
            $errors[] = 'Pilih area yang masih aktif.';
        }
        if (!$validDate) {
            $errors[] = 'Tanggal berlaku harus valid dan tidak boleh sebelum hari ini.';
        }
        if (count($existingInput) > 400 || count($newInput) > 200) {
            $errors[] = 'Terlalu banyak barang dalam satu penyimpanan. Batasi maksimal 200 barang baru.';
        }
        if ($errors !== []) {
            return $fail($errors);
        }

        $current = $this->getActiveAreaStandards($areaId, $effectiveDate);
        $currentById = [];
        $currentGoods = [];
        foreach ($current as $row) {
            $id = (int) $row['id_standar'];
            $goodId = (int) $row['id_barang'];
            if (isset($currentGoods[$goodId])) {
                $errors[] = 'Ada standar aktif yang bertumpuk pada area ini. Periksa riwayat kebutuhan terlebih dahulu.';
            }
            $currentById[$id] = $row;
            $currentGoods[$goodId] = true;
        }

        if (count($existingInput) !== count($currentById)) {
            $errors[] = 'Daftar standar sudah berubah. Muat ulang area sebelum menyimpan.';
        }

        $changed = [];
        foreach ($existingInput as $idRaw => $values) {
            $id = ctype_digit((string) $idRaw) ? (int) $idRaw : 0;
            if (!$id || !isset($currentById[$id]) || !is_array($values)) {
                $errors[] = 'Ada baris kebutuhan lama yang tidak dikenal.';
                continue;
            }

            $newQty = $this->normalizeQuantity($values['jumlah'] ?? null);
            $originalQty = $this->normalizeQuantity($values['asal'] ?? null);
            $actualQty = $this->normalizeQuantity($currentById[$id]['jumlah_standar']);
            if ($newQty === null) {
                $errors[] = 'Jumlah untuk ' . $currentById[$id]['nama_barang'] . ' harus lebih dari nol (maksimal 2 desimal).';
            } elseif ($originalQty !== $actualQty) {
                $errors[] = 'Jumlah untuk ' . $currentById[$id]['nama_barang'] . ' telah diubah pengguna lain. Muat ulang halaman.';
            } elseif ($newQty !== $actualQty) {
                $changed[$id] = ['row' => $currentById[$id], 'jumlah' => $newQty];
            }
        }

        $toInsert = [];
        $newGoods = [];
        foreach ($newInput as $values) {
            if (!is_array($values)) {
                $errors[] = 'Format baris barang baru tidak valid.';
                continue;
            }
            $rawGoodId = trim((string) ($values['id_barang'] ?? ''));
            $goodId = ctype_digit($rawGoodId) ? (int) $rawGoodId : 0;
            $qty = $this->normalizeQuantity($values['jumlah_standar'] ?? null);
            if ($goodId < 1 || $qty === null) {
                $errors[] = 'Setiap barang baru wajib memiliki barang dan jumlah standar yang benar.';
                continue;
            }
            if (isset($newGoods[$goodId]) || isset($currentGoods[$goodId])) {
                $errors[] = 'Barang tidak boleh didaftarkan dua kali pada area dan periode yang sama.';
                continue;
            }
            $newGoods[$goodId] = true;
            $toInsert[$goodId] = $qty;
        }

        if ($toInsert !== []) {
            $goods = $db->table('barang')
                ->select('id_barang')->where('status', 1)
                ->whereIn('id_barang', array_keys($toInsert))
                ->get()->getResultArray();
            $activeIds = array_fill_keys(array_map('intval', array_column($goods, 'id_barang')), true);
            foreach (array_keys($toInsert) as $id) {
                if (!isset($activeIds[$id])) {
                    $errors[] = 'Ada barang baru yang tidak ditemukan atau sudah nonaktif.';
                }
            }
        }

        if ($errors !== []) {
            return $fail(array_values(array_unique($errors)));
        }
        if ($changed === [] && $toInsert === []) {
            return redirect()->to($returnUrl)->with('success', 'Tidak ada perubahan kebutuhan yang perlu disimpan.');
        }

        if (!$db->transBegin()) {
            return $fail(['Database tidak dapat memulai penyimpanan. Silakan coba lagi.']);
        }
        try {
            // Lock baris area untuk mencegah dua proses simpan-banyak pada
            // area sama membuat periode baru secara bersamaan.
            $lock = $db->query(
                'SELECT id_area FROM area WHERE id_area = ? AND status = 1 FOR UPDATE',
                [$areaId]
            );
            if ($lock === false || $lock->getRowArray() === null) {
                throw new \RuntimeException('Area tidak ditemukan atau sudah nonaktif.');
            }
            $fresh = $this->getActiveAreaStandards($areaId, $effectiveDate);
            $freshById = [];
            foreach ($fresh as $row) {
                if (isset($freshById[(int) $row['id_standar']])) {
                    throw new \RuntimeException('Daftar kebutuhan berubah. Silakan muat ulang.');
                }
                $freshById[(int) $row['id_standar']] = $row;
            }
            if (count($freshById) !== count($currentById)) {
                throw new \RuntimeException('Daftar kebutuhan berubah. Silakan muat ulang.');
            }
            foreach ($currentById as $id => $row) {
                $latest = $freshById[$id] ?? null;
                if ($latest === null
                    || $latest['jumlah_standar'] != $row['jumlah_standar']
                    || $latest['berlaku_mulai'] !== $row['berlaku_mulai']
                    || $latest['berlaku_sampai'] !== $row['berlaku_sampai']
                ) {
                    throw new \RuntimeException('Ada perubahan data kebutuhan. Muat ulang sebelum menyimpan.');
                }
            }

            $model = new StandarBarangAreaModel();
            $userId = (int) (session()->get('user_id') ?? 0) ?: null;
            foreach ($changed as $id => $entry) {
                $row = $entry['row'];
                $goodId = (int) $row['id_barang'];
                $oldStart = (string) $row['berlaku_mulai'];
                $oldEnd = $row['berlaku_sampai'] ?: null;
                $qty = $entry['jumlah'];

                if ($oldStart === $effectiveDate) {
                    // Standar baru dimulai hari ini / tanggal pilihan:
                    // belum ada periode sebelumnya yang harus ditutup.
                    if (!$model->update($id, ['jumlah_standar' => $qty])) {
                        throw new \RuntimeException('Gagal memperbarui jumlah standar.');
                    }
                    continue;
                }

                if ($this->hasOverlap($areaId, $goodId, $effectiveDate, $oldEnd, $id)) {
                    throw new \RuntimeException('Periode ' . $row['nama_barang'] . ' bertumpuk dengan standar lain.');
                }
                $sameStart = $db->table('standar_barang_area')
                    ->where('id_area', $areaId)->where('id_barang', $goodId)
                    ->where('berlaku_mulai', $effectiveDate)->countAllResults();
                if ($sameStart > 0) {
                    throw new \RuntimeException('Sudah ada periode untuk ' . $row['nama_barang'] . ' pada tanggal tersebut.');
                }

                $previousDay = date('Y-m-d', strtotime($effectiveDate . ' -1 day'));
                if (!$model->update($id, ['berlaku_sampai' => $previousDay])) {
                    throw new \RuntimeException('Gagal menutup periode sebelumnya.');
                }
                if (!$model->insert([
                    'id_area' => $areaId,
                    'id_barang' => $goodId,
                    'jumlah_standar' => $qty,
                    'berlaku_mulai' => $effectiveDate,
                    'berlaku_sampai' => $oldEnd,
                    'keterangan' => $row['keterangan'],
                    'status' => 1,
                    'created_by' => $userId,
                ])) {
                    throw new \RuntimeException('Gagal menyimpan periode standar baru.');
                }
            }

            foreach ($toInsert as $goodId => $qty) {
                if ($this->hasOverlap($areaId, $goodId, $effectiveDate, null)) {
                    throw new \RuntimeException('Ada barang yang sudah memiliki standar aktif pada periode tersebut.');
                }
                $sameStart = $db->table('standar_barang_area')
                    ->where('id_area', $areaId)->where('id_barang', $goodId)
                    ->where('berlaku_mulai', $effectiveDate)->countAllResults();
                if ($sameStart > 0) {
                    throw new \RuntimeException('Barang sudah memiliki riwayat pada tanggal mulai yang dipilih. Periksa daftar kebutuhan.');
                }
                if (!$model->insert([
                    'id_area' => $areaId,
                    'id_barang' => $goodId,
                    'jumlah_standar' => $qty,
                    'berlaku_mulai' => $effectiveDate,
                    'berlaku_sampai' => null,
                    'status' => 1,
                    'created_by' => $userId,
                ])) {
                    throw new \RuntimeException('Gagal menambahkan barang baru.');
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database menolak salah satu perubahan.');
            }
            if (!$db->transCommit()) {
                throw new \RuntimeException('Transaksi database gagal disimpan.');
            }
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Bulk kebutuhan area: ' . $e->getMessage());
            return $fail([$e instanceof \RuntimeException
                ? $e->getMessage()
                : 'Penyimpanan gagal. Periksa data dan coba lagi.']);
        }

        return redirect()->to($returnUrl)->with(
            'success',
            count($toInsert) . ' kebutuhan baru ditambahkan dan ' .
            count($changed) . ' kebutuhan diperbarui untuk area ini.'
        );
    }

    private function isValidDate(string $value): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return false;
        }

        $date = \DateTime::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value;
    }

    private function hasOverlap(
        int $areaId,
        int $barangId,
        string $startDate,
        ?string $endDate,
        ?int $exceptId = null
    ): bool {
        $builder = db_connect()->table('standar_barang_area')
            ->where('id_area', $areaId)
            ->where('id_barang', $barangId)
            ->where('status', 1);

        if ($exceptId !== null) {
            $builder->where('id_standar !=', $exceptId);
        }

        if ($endDate === null) {
            $builder->groupStart()
                ->where('berlaku_sampai', null)
                ->orWhere('berlaku_sampai >=', $startDate)
                ->groupEnd();
        } else {
            $builder->where('berlaku_mulai <=', $endDate)
                ->groupStart()
                    ->where('berlaku_sampai', null)
                    ->orWhere('berlaku_sampai >=', $startDate)
                ->groupEnd();
        }

        return $builder->countAllResults() > 0;
    }

    public function toggleStatus(int $id)
    {
        if ($response = $this->adminOnly()) {
            return $response;
        }

        $model = new StandarBarangAreaModel();
        $item = $model->find($id);

        if (!$item) {
            return redirect()->to('pendataan/master/kebutuhan-area')
                ->with('error', 'Data Kebutuhan Area tidak ditemukan.');
        }

        $detailUrl = 'pendataan/master/kebutuhan-area?detail=' . (int) $item['id_area'];
        $newStatus = (int) $item['status'] === 1 ? 0 : 1;

        if ($newStatus === 1 && $this->hasOverlap(
            (int) $item['id_area'],
            (int) $item['id_barang'],
            $item['berlaku_mulai'],
            $item['berlaku_sampai'] ?: null,
            $id
        )) {
            return redirect()->to($detailUrl)
                ->with('error', 'Standar tidak dapat diaktifkan karena periodenya bertumpuk dengan standar aktif lain.');
        }

        if (!$model->update($id, ['status' => $newStatus])) {
            return redirect()->to($detailUrl)
                ->with('error', 'Status Kebutuhan Area gagal diperbarui.');
        }

        return redirect()->to($detailUrl)
            ->with('success', $newStatus === 1
                ? 'Kebutuhan Area berhasil diaktifkan.'
                : 'Kebutuhan Area berhasil dinonaktifkan.');
    }
}
