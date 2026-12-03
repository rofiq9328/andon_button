<?php

namespace App\Controllers\Pendataan;

use App\Controllers\BaseController;
use App\Libraries\Roles;
use App\Models\Pendataan\AreaModel;
use App\Models\Pendataan\BarangModel;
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
        $areaFilter = trim((string) $this->request->getGet('area'));
        $statusFilter = strtoupper(trim((string) $this->request->getGet('status')));
        $keyword = trim((string) $this->request->getGet('q'));

        $builder = $db->table('standar_barang_area s')
            ->select([
                's.*',
                'a.kode_area',
                'a.nama_area',
                'a.fungsi_stok',
                'b.kode_barang',
                'b.nama_barang',
                'u.kode_satuan',
                'u.nama_satuan',
            ])
            ->join('area a', 'a.id_area = s.id_area')
            ->join('barang b', 'b.id_barang = s.id_barang')
            ->join('satuan u', 'u.id_satuan = b.id_satuan');

        if ($areaFilter !== '' && ctype_digit($areaFilter) && (int) $areaFilter > 0) {
            $builder->where('s.id_area', (int) $areaFilter);
        }

        if ($statusFilter === 'AKTIF') {
            $builder->where('s.status', 1);
        } elseif ($statusFilter === 'NONAKTIF') {
            $builder->where('s.status', 0);
        }

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('a.kode_area', $keyword)
                ->orLike('a.nama_area', $keyword)
                ->orLike('b.kode_barang', $keyword)
                ->orLike('b.nama_barang', $keyword)
                ->orLike('s.keterangan', $keyword)
                ->groupEnd();
        }

        $items = $builder
            ->orderBy('a.nama_area', 'ASC')
            ->orderBy('b.nama_barang', 'ASC')
            ->orderBy('s.berlaku_mulai', 'DESC')
            ->get()
            ->getResultArray();

        $today = date('Y-m-d');
        $activeCount = $db->table('standar_barang_area')
            ->where('status', 1)
            ->countAllResults();
        $currentCount = $db->table('standar_barang_area')
            ->where('status', 1)
            ->where('berlaku_mulai <=', $today)
            ->groupStart()
                ->where('berlaku_sampai', null)
                ->orWhere('berlaku_sampai >=', $today)
            ->groupEnd()
            ->countAllResults();

        $areas = (new AreaModel())
            ->where('status', 1)
            ->orderBy('nama_area', 'ASC')
            ->findAll();

        $barang = (new BarangModel())
            ->where('status', 1)
            ->orderBy('nama_barang', 'ASC')
            ->findAll();

        return view('pendataan/master/kebutuhan_area', [
            'title'        => 'Kebutuhan Area',
            'items'        => $items,
            'areas'        => $areas,
            'barang'       => $barang,
            'activeCount'  => $activeCount,
            'currentCount' => $currentCount,
            'filter'       => [
                'area'   => $areaFilter,
                'status' => $statusFilter,
                'q'      => $keyword,
            ],
        ]);
    }

    /**
     * Satu area memiliki daftar kebutuhan sendiri. Halaman ini hanya
     * menampilkan standar yang sedang berlaku pada tanggal efektif.
     * Riwayat standar lama tetap tersedia di halaman daftar.
     */
    public function manageArea()
    {
        if ($response = $this->adminOnly()) {
            return $response;
        }

        $db = db_connect();
        $today = date('Y-m-d');
        $dateRaw = trim((string) $this->request->getGet('mulai'));
        $effectiveDate = $this->isValidDate($dateRaw) && $dateRaw >= $today
            ? $dateRaw : $today;

        $areas = (new AreaModel())->where('status', 1)
            ->orderBy('nama_area', 'ASC')->findAll();
        $areaRaw = trim((string) $this->request->getGet('area'));
        $areaId = ctype_digit($areaRaw) ? (int) $areaRaw : 0;
        $selectedArea = null;
        foreach ($areas as $area) {
            if ((int) $area['id_area'] === $areaId) {
                $selectedArea = $area;
                break;
            }
        }
        if ($areaId && !$selectedArea) {
            return redirect()->to('pendataan/master/kebutuhan-area/atur')
                ->with('error', 'Area tidak ditemukan atau sudah nonaktif.');
        }

        // Data barang tersedia untuk pencarian sisi-klien. Tidak dibuat
        // satu baris standar untuk semua barang secara otomatis.
        $goods = $db->table('barang b')
            ->select('b.id_barang, b.kode_barang, b.nama_barang, u.kode_satuan')
            ->join('satuan u', 'u.id_satuan = b.id_satuan', 'left')
            ->where('b.status', 1)
            ->orderBy('b.nama_barang', 'ASC')
            ->get()->getResultArray();

        $existing = $selectedArea
            ? $this->getActiveAreaStandards($areaId, $effectiveDate)
            : [];

        // Salin hanya sebagai daftar usulan yang bisa dihapus satu-satu.
        // Tidak mengubah target dan tidak menimpa barang yang sudah ada.
        $copyRows = [];
        $sourceArea = null;
        $sourceRaw = trim((string) $this->request->getGet('salin_dari'));
        $sourceId = ctype_digit($sourceRaw) ? (int) $sourceRaw : 0;
        if ($selectedArea && $sourceId && $sourceId !== $areaId) {
            foreach ($areas as $area) {
                if ((int) $area['id_area'] === $sourceId) {
                    $sourceArea = $area;
                    break;
                }
            }
            if ($sourceArea !== null) {
                $currentGoods = array_fill_keys(array_map('intval', array_column($existing, 'id_barang')), true);
                foreach ($this->getActiveAreaStandards($sourceId, $effectiveDate) as $row) {
                    $goodId = (int) $row['id_barang'];
                    if (!isset($currentGoods[$goodId]) && !isset($copyRows[$goodId])) {
                        $copyRows[$goodId] = [
                            'id_barang' => $goodId,
                            'jumlah_standar' => $row['jumlah_standar'],
                        ];
                    }
                }
                $copyRows = array_values($copyRows);
            }
        }

        $draft = session()->getFlashdata('bulk_draft');
        if (!is_array($draft)
            || (int) ($draft['id_area'] ?? 0) !== $areaId
            || ($draft['berlaku_mulai'] ?? '') !== $effectiveDate
        ) {
            $draft = [];
        }

        return view('pendataan/master/kebutuhan_area_bulk', [
            'title'         => 'Atur Kebutuhan Area',
            'areas'         => $areas,
            'goods'         => $goods,
            'selectedArea'  => $selectedArea,
            'existing'      => $existing,
            'effectiveDate' => $effectiveDate,
            'sourceArea'    => $sourceArea,
            'copyRows'      => $copyRows,
            'draft'         => $draft,
            'errors'        => session()->getFlashdata('bulk_errors') ?? [],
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
        $url = 'pendataan/master/kebutuhan-area/atur?area=' . $areaId .
            '&mulai=' . rawurlencode($validDate ? $effectiveDate : $today);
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
            return redirect()->to($url)->with('success', 'Tidak ada perubahan kebutuhan yang perlu disimpan.');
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

        return redirect()->to($url)->with(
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

    private function validatedInput(?int $exceptId = null): array
    {
        $areaRaw = trim((string) $this->request->getPost('id_area'));
        $barangRaw = trim((string) $this->request->getPost('id_barang'));
        $jumlahRaw = trim((string) $this->request->getPost('jumlah_standar'));
        $mulai = trim((string) $this->request->getPost('berlaku_mulai'));
        $sampai = trim((string) $this->request->getPost('berlaku_sampai'));
        $keterangan = trim((string) $this->request->getPost('keterangan'));
        $status = (string) ($this->request->getPost('status') ?? '1');
        $errors = [];

        $areaId = null;
        $barangId = null;

        if ($areaRaw === '' || !ctype_digit($areaRaw) || (int) $areaRaw < 1) {
            $errors[] = 'Area wajib dipilih.';
        } else {
            $areaId = (int) $areaRaw;
            if (!(new AreaModel())->where('status', 1)->find($areaId)) {
                $errors[] = 'Area tidak ditemukan atau sudah nonaktif.';
            }
        }

        if ($barangRaw === '' || !ctype_digit($barangRaw) || (int) $barangRaw < 1) {
            $errors[] = 'Barang wajib dipilih.';
        } else {
            $barangId = (int) $barangRaw;
            if (!(new BarangModel())->where('status', 1)->find($barangId)) {
                $errors[] = 'Barang tidak ditemukan atau sudah nonaktif.';
            }
        }

        $jumlahStandar = null;
        if (!preg_match('/^\d{1,12}(?:\.\d{1,2})?$/', $jumlahRaw) || (float) $jumlahRaw <= 0) {
            $errors[] = 'Jumlah standar harus lebih dari nol dan maksimal dua angka desimal.';
        } else {
            $jumlahStandar = number_format((float) $jumlahRaw, 2, '.', '');
        }

        if (!$this->isValidDate($mulai)) {
            $errors[] = 'Tanggal Berlaku Mulai wajib diisi dengan tanggal yang benar.';
        }

        $sampaiValue = null;
        if ($sampai !== '') {
            if (!$this->isValidDate($sampai)) {
                $errors[] = 'Tanggal Berlaku Sampai tidak valid.';
            } elseif ($this->isValidDate($mulai) && $sampai < $mulai) {
                $errors[] = 'Tanggal Berlaku Sampai tidak boleh sebelum Berlaku Mulai.';
            } else {
                $sampaiValue = $sampai;
            }
        }

        if (strlen($keterangan) > 5000) {
            $errors[] = 'Keterangan maksimal 5.000 karakter.';
        }

        if (!in_array($status, ['0', '1'], true)) {
            $errors[] = 'Status Kebutuhan Area tidak valid.';
        }

        if (
            $areaId !== null
            && $barangId !== null
            && $this->isValidDate($mulai)
            && ($sampai === '' || $sampaiValue !== null)
            && $status === '1'
            && $this->hasOverlap($areaId, $barangId, $mulai, $sampaiValue, $exceptId)
        ) {
            $errors[] = 'Periode standar barang ini bertumpuk dengan standar aktif lain pada Area yang sama. Akhiri periode sebelumnya terlebih dahulu.';
        }

        return [[
            'id_area'        => $areaId,
            'id_barang'      => $barangId,
            'jumlah_standar' => $jumlahStandar,
            'berlaku_mulai'  => $mulai,
            'berlaku_sampai' => $sampaiValue,
            'keterangan'     => $keterangan === '' ? null : $keterangan,
            'status'         => (int) $status,
        ], array_values(array_unique($errors))];
    }

    public function store()
    {
        if ($response = $this->adminOnly()) {
            return $response;
        }

        [$data, $errors] = $this->validatedInput();
        if ($errors) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $data['created_by'] = (int) (session()->get('user_id') ?? 0) ?: null;

        if (!(new StandarBarangAreaModel())->insert($data)) {
            return redirect()->back()->withInput()
                ->with('errors', ['Kebutuhan Area gagal disimpan. Periksa apakah periode dan barang sudah terdaftar.']);
        }

        return redirect()->to('pendataan/master/kebutuhan-area')
            ->with('success', 'Kebutuhan Area berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        if ($response = $this->adminOnly()) {
            return $response;
        }

        $model = new StandarBarangAreaModel();
        if (!$model->find($id)) {
            return redirect()->to('pendataan/master/kebutuhan-area')
                ->with('error', 'Data Kebutuhan Area tidak ditemukan.');
        }

        [$data, $errors] = $this->validatedInput($id);
        if ($errors) {
            return redirect()->back()->withInput()
                ->with('errors', $errors)
                ->with('edit_standar_id', $id);
        }

        if (!$model->update($id, $data)) {
            return redirect()->back()->withInput()
                ->with('errors', ['Perubahan Kebutuhan Area gagal disimpan.'])
                ->with('edit_standar_id', $id);
        }

        return redirect()->to('pendataan/master/kebutuhan-area')
            ->with('success', 'Kebutuhan Area berhasil diperbarui.');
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

        $newStatus = (int) $item['status'] === 1 ? 0 : 1;

        if ($newStatus === 1 && $this->hasOverlap(
            (int) $item['id_area'],
            (int) $item['id_barang'],
            $item['berlaku_mulai'],
            $item['berlaku_sampai'] ?: null,
            $id
        )) {
            return redirect()->to('pendataan/master/kebutuhan-area')
                ->with('error', 'Standar tidak dapat diaktifkan karena periodenya bertumpuk dengan standar aktif lain.');
        }

        if (!$model->update($id, ['status' => $newStatus])) {
            return redirect()->to('pendataan/master/kebutuhan-area')
                ->with('error', 'Status Kebutuhan Area gagal diperbarui.');
        }

        return redirect()->to('pendataan/master/kebutuhan-area')
            ->with('success', $newStatus === 1
                ? 'Kebutuhan Area berhasil diaktifkan.'
                : 'Kebutuhan Area berhasil dinonaktifkan.');
    }
}
