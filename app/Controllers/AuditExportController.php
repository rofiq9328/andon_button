<?php

namespace App\Controllers;

use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\IReadFilter;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\Fill;

/**
 * Export data audit andon memakai file Excel asli di root project sebagai template.
 * Format, merge, lebar kolom, dan dropdown diambil dari template.
 * Data dan rumus SUMMARY diisi dari database.
 */
class AuditExportController extends BaseController
{
    private const TEMPLATE  = 'Audit andon november (new).xlsx';
    private const FIRST_ROW = 10;   // baris data pertama di sheet bulan
    private const SUM_FIRST = 31;   // baris data pertama di tabel PERLINE

    /** Rincian durasi tahap fill untuk investigasi performa. */
    private array $fillStepMs = [];

    private const MONTHS = [
        'JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI',
        'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER',
    ];

    /** Huruf kolom => field database, urut sesuai file Excel (A dan B diisi terpisah). */
    private const COLUMNS = [
        'C' => 'tersedia',
        'D' => 'kondisi_remote',
        'E' => 'visual_nomor',
        'F' => 'material_lampu',
        'G' => 'material_layar',
        'H' => 'mekanik_lampu',
        'I' => 'mekanik_layar',
        'J' => 'qc_lampu',
        'K' => 'qc_layar',
        'L' => 'spv_lampu',
        'M' => 'spv_layar',
        'N' => 'perbaikan_rusak',
        'O' => 'ganti_baterai',
    ];

    /** Pilihan dropdown tiap kolom, sama dengan file Excel asli. */
    private const DROPDOWNS = [
        'C' => 'ADA,TIDAK ADA',
        'D' => 'ON,OFF',
        'E' => 'ADA,TIDAK ADA',
        'F' => 'ON,OFF',
        'G' => 'MUNCUL,TIDAK',
        'H' => 'ON,OFF',
        'I' => 'MUNCUL,TIDAK',
        'J' => 'ON,OFF',
        'K' => 'MUNCUL,TIDAK',
        'L' => 'ON,OFF',
        'M' => 'MUNCUL,TIDAK',
        'N' => 'YES,-',
        'O' => 'YES,-',
    ];

    public function excel()
    {
        if (!class_exists(IOFactory::class)) {
            return redirect()->to('audit-andon')
                ->with('error', 'PhpSpreadsheet belum terpasang di server. Jalankan composer install.');
        }

        $templatePath = ROOTPATH . self::TEMPLATE;
        if (!is_file($templatePath)) {
            return redirect()->to('audit-andon')
                ->with('error', 'File template Excel tidak ditemukan di root project.');
        }

        @set_time_limit(300);
        @ini_set('memory_limit', '512M');

        $periode = (string) $this->request->getGet('periode');
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            $periode = date('Y-m');
        }

        [$year, $month] = explode('-', $periode);
        $monthName = self::MONTHS[(int) $month - 1];
        $filename = 'Audit Andon ' . $monthName . ' ' . $year . '.xlsx';

        try {
            $startedAt = microtime(true);
            $db = db_connect();
            // Hanya kolom yang digunakan Excel; jangan memuat id, catatan,
            // timestamp, dan field sesi yang tidak dipakai oleh export.
            $units = $db->table('audit_andon_units')
                ->select('line, line_no')
                ->orderBy('line', 'ASC')
                ->orderBy('line_no', 'ASC')
                ->get()
                ->getResultArray();

            $details = [];
            $detailColumns = array_merge(['line', 'line_no'], array_values(self::COLUMNS));
            foreach ($db->table('audit_andon_detail')
                         ->select(implode(', ', $detailColumns))
                         ->where('periode', $periode)
                         ->get()
                         ->getResultArray() as $d) {
                $details[$d['line'] . '-' . $d['line_no']] = $d;
            }
            $databaseAt = microtime(true);

            // Simpan file hasil untuk periode yang datanya BELUM berubah.
            // Key mengikuti data hasil query, tanggal laporan, template, dan
            // kode export. Setiap autosave/edit otomatis membuat key baru.
            // Cache server berada di writable/, bukan di public/.
            ksort($details, SORT_STRING);
            $cacheStartedAt = microtime(true);
            $cacheKey = hash('sha256', serialize([
                $periode,
                date('Y-m-d'),
                $units,
                $details,
                hash_file('sha256', $templatePath),
                hash_file('sha256', __FILE__),
            ]));
            $cachePath = WRITEPATH . 'cache/audit-excel/'
                . $periode . '-' . $cacheKey . '.xlsx';

            if (is_file($cachePath)) {
                $cachedContent = @file_get_contents($cachePath);
                if (is_string($cachedContent)
                    && strlen($cachedContent) > 1024
                    && substr($cachedContent, 0, 2) === 'PK') {
                    $cacheHitAt = microtime(true);
                    $timings = [
                        'db;dur=' . round(($databaseAt - $startedAt) * 1000, 1),
                        'cache;dur=' . round(($cacheHitAt - $cacheStartedAt) * 1000, 1),
                    ];
                    log_message('info', 'Export Audit Andon cache HIT {periode}; {units} unit; total={seconds}s', [
                        'periode' => $periode,
                        'units' => count($units),
                        'seconds' => round($cacheHitAt - $startedAt, 3),
                    ]);
                    return $this->downloadExcel($cachedContent, $filename, $timings, 'HIT');
                }
            }
            $cacheLookupMs = round((microtime(true) - $cacheStartedAt) * 1000, 1);

            // Template memiliki 2.058 baris berformat; hanya sel di rentang
            // unit dan SUMMARY yang diperlukan untuk laporan bulan ini.
            // Tetap baca style, merge, dropdown dan conditional formatting.
            $unitLastRow = self::FIRST_ROW + max(count($units), 1) - 1;
            $uniqueLines = array_unique(array_column($units, 'line'));
            $summaryLastRow = max(33, self::SUM_FIRST + max(count($uniqueLines), 1) - 1);

            $reader = IOFactory::createReader('Xlsx');
            $reader->setReadFilter(new class($unitLastRow, $summaryLastRow) implements IReadFilter {
                private int $unitLastRow;
                private int $summaryLastRow;

                public function __construct(int $unitLastRow, int $summaryLastRow)
                {
                    $this->unitLastRow = $unitLastRow;
                    $this->summaryLastRow = $summaryLastRow;
                }

                public function readCell(string $columnAddress, int $row, string $worksheetName = ''): bool
                {
                    if ($worksheetName === 'NOVEMBER') {
                        return $row <= $this->unitLastRow;
                    }

                    if ($worksheetName === 'SUMMARY') {
                        return $row <= $this->summaryLastRow;
                    }

                    // Pertahankan isi worksheet tambahan bila template berubah.
                    return true;
                }
            });
            $spreadsheet = $reader->load($templatePath);
            $templateAt = microtime(true);

            $sheet   = $spreadsheet->getSheetByName('NOVEMBER') ?? $spreadsheet->getSheet(0);
            $summary = $spreadsheet->getSheetByName('SUMMARY');
            if ($summary === null) {
                throw new \RuntimeException('Sheet SUMMARY tidak ditemukan di template.');
            }

            $sheet->setTitle($monthName);
            $this->fillUnits($sheet, $year, $units, $details);
            $this->fillSummary($summary, $year, $monthName, $units);
            $filledAt = microtime(true);

            $spreadsheet->setActiveSheetIndex(0);

            $writer = new Xlsx($spreadsheet);
            // Rumus tidak dihitung di server. Excel menghitungnya saat file dibuka.
            $writer->setPreCalculateFormulas(false);

            ob_start();
            $writer->save('php://output');
            $content = ob_get_clean();

            $finishedAt = microtime(true);
            $durationsMs = [
                'db' => round(($databaseAt - $startedAt) * 1000, 1),
                'template' => round(($templateAt - $databaseAt) * 1000, 1),
                'fill' => round(($filledAt - $templateAt) * 1000, 1),
                'xlsx' => round(($finishedAt - $filledAt) * 1000, 1),
            ];

            // Durasi tiap tahap terlihat pada DevTools > Network > Timing.
            // Tetap tersedia walaupun logging info dimatikan di production.
            $serverTiming = [];
            foreach ($durationsMs as $phase => $duration) {
                $serverTiming[] = $phase . ';dur=' . $duration;
            }
            $serverTiming[] = 'cache;dur=' . $cacheLookupMs;
            foreach ($this->fillStepMs as $phase => $duration) {
                // Detail untuk DevTools > Network > Timing (termasuk jika <15s).
                $serverTiming[] = 'fill_' . $phase . ';dur=' . $duration;
            }

            $cacheWriteStartedAt = microtime(true);
            $this->storeExcelCache($cachePath, $content, $periode);
            $serverTiming[] = 'cache_write;dur='
                . round((microtime(true) - $cacheWriteStartedAt) * 1000, 1);

            $totalDuration = round(($finishedAt - $startedAt), 3);
            log_message('info', 'Export Audit Andon {periode}: {units} unit; durasi {seconds}s; tahap={stages}; fill_detail={fillDetail}', [
                'periode' => $periode,
                'units' => count($units),
                'seconds' => $totalDuration,
                'stages' => json_encode($durationsMs),
                'fillDetail' => json_encode($this->fillStepMs),
            ]);
            if ($totalDuration > 15) {
                // Logger production biasanya tidak merekam info/warning.
                log_message('error', '[PERF] Export Audit Andon lambat: {periode}; {units} unit; {seconds}s; tahap={stages}; fill_detail={fillDetail}', [
                    'periode' => $periode,
                    'units' => count($units),
                    'seconds' => $totalDuration,
                    'stages' => json_encode($durationsMs),
                'fillDetail' => json_encode($this->fillStepMs),
                ]);
            }
        } catch (\Throwable $e) {
            if (ob_get_level() > 0) {
                ob_end_clean();
            }
            log_message('error', 'Export audit gagal: ' . $e->getMessage());

            return redirect()->to('audit-andon?periode=' . $periode)
                ->with('error', 'Export gagal: ' . $e->getMessage());
        }

        return $this->downloadExcel($content, $filename, $serverTiming, 'MISS');
    }

    /**
     * Kirim hasil ekspor dengan header sama untuk cache HIT dan MISS.
     */
    private function downloadExcel(string $content, string $filename, array $serverTiming, string $cacheStatus)
    {
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'private, no-store')
            ->setHeader('Server-Timing', implode(', ', $serverTiming))
            ->setHeader('X-Export-Cache', $cacheStatus)
            ->setBody($content);
    }

    /**
     * Tulis cache secara atomik agar request paralel tidak membaca ZIP parsial.
     * Cache hanya optimasi; bila disk penuh atau tidak writable, unduhan
     * tetap berjalan seperti biasa tanpa kegagalan export.
     */
    private function storeExcelCache(string $path, string $content, string $periode): void
    {
        $directory = dirname($path);
        if (!is_dir($directory) && !@mkdir($directory, 0775, true) && !is_dir($directory)) {
            log_message('warning', 'Cache export audit tidak dapat membuat folder {dir}', ['dir' => $directory]);
            return;
        }

        $tempPath = @tempnam($directory, 'audit-');
        if ($tempPath === false) {
            return;
        }

        try {
            $written = @file_put_contents($tempPath, $content, LOCK_EX);
            if ($written !== strlen($content) || !@rename($tempPath, $path)) {
                return;
            }
        } finally {
            if (is_file($tempPath)) {
                @unlink($tempPath);
            }
        }

        // Batasi jumlah cache bulan yang sama agar tidak menumpuk
        // ketika user/PIC sering mengedit hasil audit.
        $files = glob($directory . DIRECTORY_SEPARATOR . $periode . '-*.xlsx') ?: [];
        if (count($files) > 8) {
            usort($files, static function (string $a, string $b): int {
                return (int) (@filemtime($b) ?: 0) <=> (int) (@filemtime($a) ?: 0);
            });
            foreach (array_slice($files, 8) as $oldFile) {
                @unlink($oldFile);
            }
        }
    }

    /**
     * Reset area data template tanpa membuat/menulis ulang puluhan ribu sel kosong.
     * Periksa style merah lewat XF index (74 style dalam template saat ini),
     * bukan memanggil getStyle() 13 kali untuk setiap baris kosong.
     */
    private function clearTemplateUnits(Worksheet $sheet, int $lastRow): void
    {
        $workbook = $sheet->getParent();
        $redStyleIds = [];
        foreach ($workbook->getCellXfCollection() as $id => $style) {
            $fill = $style->getFill();
            if ($fill->getFillType() !== Fill::FILL_NONE
                && $fill->getStartColor()->getARGB() === 'FFFFC7CE') {
                $redStyleIds[(int) $id] = true;
            }
        }

        $unfilledStyles = [];
        // Hanya sel yang sudah ada di template, tanpa membuat sel baru.
        foreach ($sheet->getCellCollection()->getCoordinates() as $coordinate) {
            if (!preg_match('/^([A-O])([1-9][0-9]*)$/', $coordinate, $match)
                || (int) $match[2] < self::FIRST_ROW) {
                continue;
            }

            $cell = $sheet->getCell($coordinate);
            if ($cell->getValue() !== null) {
                $cell->setValueExplicit(null, DataType::TYPE_NULL);
            }

            $baseXf = $cell->getXfIndex();
            if ($match[1] >= 'C' && (int) $match[2] <= $lastRow
                && isset($redStyleIds[$baseXf])) {
                $cell->setXfIndex($this->withoutFillXfIndex($workbook, $baseXf, $unfilledStyles));
            }
        }
    }

    /**
     * Pakai ulang style tanpa background; perubahan pada satu salinan XF
     * berlaku ke ribuan sel tanpa memproses getStyle() pada setiap sel.
     */
    private function withoutFillXfIndex(Spreadsheet $workbook, int $baseXf, array &$cache): int
    {
        if (isset($cache[$baseXf])) {
            return $cache[$baseXf];
        }

        $style = $workbook->getCellXfByIndex($baseXf);
        if ($style->getFill()->getFillType() === Fill::FILL_NONE) {
            return $cache[$baseXf] = $baseXf;
        }

        $plain = clone $style;
        $plain->getFill()->setFillType(Fill::FILL_NONE);
        $workbook->addCellXf($plain);

        return $cache[$baseXf] = $plain->getIndex();
    }

    /**
     * Isi sheet bulan. Format dari template dipertahankan.
     */
    private function fillUnits(Worksheet $sheet, string $year, array $units, array $details): void
    {
        $sheet->setCellValue('H1', 'DATA REKAN ANDON ' . $year);
        $sheet->setCellValue('N4', date('d/m/Y'));

        $lastRow = self::FIRST_ROW + max(count($units), 1) - 1;
        // Template menyimpan puluhan ribu cell, kebanyakan kosong tetapi berformat.
        // Jangan tulis null ke semuanya atau buat ulang style cell yang kosong.
        $stageStart = microtime(true);
        $this->clearTemplateUnits($sheet, $lastRow);
        $this->fillStepMs['clear_template'] = round((microtime(true) - $stageStart) * 1000, 1);

        $stageStart = microtime(true);
        $fields = array_values(self::COLUMNS);
        $rows   = [];

        foreach ($units as $u) {
            $d   = $details[$u['line'] . '-' . $u['line_no']] ?? [];
            $row = [(int) $u['line'], (int) $u['line_no']];

            foreach ($fields as $field) {
                // Kolom kondisi hanya menampilkan YES atau tanda strip.
                if (in_array($field, ['perbaikan_rusak', 'ganti_baterai'], true)) {
                    $row[] = !empty($d[$field]) && strtoupper(trim((string) $d[$field])) === 'YES' ? 'YES' : '-';
                } else {
                    $row[] = $d[$field] ?? null;
                }
            }

            $rows[] = $row;
        }

        if (!empty($rows)) {
            $sheet->fromArray($rows, null, 'A' . self::FIRST_ROW, false);
        }
        $this->fillStepMs['write_data'] = round((microtime(true) - $stageStart) * 1000, 1);

        $stageStart = microtime(true);
        // Aturan kondisional dari template dipertahankan untuk semua line.
        $this->restrictConditionalFormats($sheet, $lastRow);
        $this->fillStepMs['conditional'] = round((microtime(true) - $stageStart) * 1000, 1);

        $stageStart = microtime(true);
        // Kolom LINE dan LINE NO tanpa warna latar, tanpa range style
        // yang membuat ribuan salinan XF per sel.
        $workbook = $sheet->getParent();
        $plainStyleMap = [];
        for ($r = self::FIRST_ROW; $r <= $lastRow; $r++) {
            foreach (['A', 'B'] as $col) {
                $cell = $sheet->getCell($col . $r);
                $oldXf = $cell->getXfIndex();
                $plainXf = $this->withoutFillXfIndex($workbook, $oldXf, $plainStyleMap);
                if ($plainXf !== $oldXf) {
                    $cell->setXfIndex($plainXf);
                }
            }
        }

        // Sel bermasalah diberi merah langsung dari nilainya, untuk semua line.
        $bad = [
            'C' => 'TIDAK ADA', 'D' => 'OFF', 'E' => 'TIDAK ADA',
            'F' => 'OFF', 'G' => 'TIDAK', 'H' => 'OFF', 'I' => 'TIDAK',
            'J' => 'OFF', 'K' => 'TIDAK', 'L' => 'OFF', 'M' => 'TIDAK',
            'N' => 'YES', 'O' => 'YES',
        ];

        $redStyleMap = [];
        foreach ($units as $i => $u) {
            $r = self::FIRST_ROW + $i;
            $d = $details[$u['line'] . '-' . $u['line_no']] ?? [];

            foreach ($bad as $col => $value) {
                if (($d[self::COLUMNS[$col]] ?? null) !== $value) {
                    continue;
                }

                $cell = $sheet->getCell($col . $r);
                $oldXf = $cell->getXfIndex();
                if (!isset($redStyleMap[$oldXf])) {
                    $redStyle = clone $workbook->getCellXfByIndex($oldXf);
                    $redStyle->getFill()->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('FFFFC7CE');
                    $redStyle->getFont()->getColor()->setARGB('FF9C0006');
                    $workbook->addCellXf($redStyle);
                    $redStyleMap[$oldXf] = $redStyle->getIndex();
                }
                $cell->setXfIndex($redStyleMap[$oldXf]);
            }
        }
        $this->fillStepMs['format_colors'] = round((microtime(true) - $stageStart) * 1000, 1);

        $stageStart = microtime(true);
        // Gunakan satu aturan validasi untuk satu rentang kolom, bukan clone untuk setiap baris.
        // Ini memangkas jumlah objek DataValidation dari ribuan menjadi 13 aturan.
        $last = self::FIRST_ROW + max(count($units), 1) - 1;

        // Hapus aturan lama yang berada di area input C:O agar tidak ada validasi bertumpuk.
        foreach ($sheet->getDataValidationCollection() as $coordinate => $existingValidation) {
            if (preg_match('/^([C-O])(\\d+)$/', (string) $coordinate, $match)
                && (int) $match[2] >= self::FIRST_ROW
                && (int) $match[2] <= $last) {
                $sheet->setDataValidation((string) $coordinate, null);
            }
        }

        foreach (self::DROPDOWNS as $col => $list) {
            $dv = new DataValidation();
            $dv->setType(DataValidation::TYPE_LIST);
            $dv->setErrorStyle(DataValidation::STYLE_STOP);
            $dv->setAllowBlank(true);
            $dv->setFormula1('"' . $list . '"');
            $dv->setSqref($col . self::FIRST_ROW . ':' . $col . $last);

            // Aturan disimpan pada sel pertama, sedangkan sqref mencakup seluruh rentang kolom.
            $sheet->getCell($col . self::FIRST_ROW)->setDataValidation($dv);
        }

        $sheet->freezePane('C' . self::FIRST_ROW);
        $this->fillStepMs['validations'] = round((microtime(true) - $stageStart) * 1000, 1);
    }

    /**
     * Isi sheet SUMMARY dengan rumus yang merujuk ke sheet bulan.
     * Semua line ditampilkan, mengikuti susunan kolom yang benar.
     */
    private function fillSummary(Worksheet $s, string $year, string $monthName, array $units): void
    {
        $stageStart = microtime(true);
        $lines = array_values(array_unique(array_map(static fn ($u) => (int) $u['line'], $units)));
        $p     = self::SUM_FIRST;
        $q     = $p + max(count($lines), 1) - 1;
        $last  = self::FIRST_ROW + max(count($units), 1) - 1;

        $rng = static fn (string $c): string => "'" . $monthName . "'!\$" . $c . '$' . self::FIRST_ROW . ':$' . $c . '$' . $last;
        $rA = $rng('A');
        $rC = $rng('C');
        $rD = $rng('D');
        $rE = $rng('E');
        $rF = $rng('F');
        $rH = $rng('H');
        $rJ = $rng('J');
        $rL = $rng('L');

        // Lepas merge di area per-line, karena jumlah dan urutan line berubah
        foreach ($s->getMergeCells() as $range) {
            [$start] = explode(':', $range);
            if ((int) preg_replace('/\D/', '', $start) >= $p) {
                $s->unmergeCells($range);
            }
        }

        // Hanya hapus sel yang benar-benar berisi data/formula.
        // Baris summary yang sekadar memiliki style jangan ditulis ulang.
        $clearColumns = array_fill_keys(['A', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M'], true);
        foreach ($s->getCellCollection()->getCoordinates() as $coordinate) {
            if (!preg_match('/^([A-M])([1-9][0-9]*)$/', $coordinate, $match)
                || (int) $match[2] < $p
                || !isset($clearColumns[$match[1]])) {
                continue;
            }

            $cell = $s->getCell($coordinate);
            if ($cell->getValue() !== null) {
                $cell->setValueExplicit(null, DataType::TYPE_NULL);
            }
        }

        // Format baris per-line mengikuti format baris 33 di template
        if ($q >= $p) {
            $s->duplicateStyle($s->getStyle('A33:M33'), "A{$p}:M{$q}");
        }

        $s->setCellValue('F1', 'DATA REKAN ANDON ' . $year);
        $s->setCellValue('L4', date('d/m/Y'));

        // Rekap total
        $s->setCellValue('D10', "=SUM(D{$p}:D{$q})");
        $s->setCellValue('D11', "=SUM(E{$p}:E{$q})");
        $s->setCellValue('D12', "=SUM(F{$p}:F{$q})");
        $s->setCellValue('D13', "=SUM(G{$p}:G{$q})");
        $s->setCellValue('D14', "=SUM(H{$p}:H{$q})");
        $s->setCellValue('D15', "=SUM(I{$p}:I{$q})");
        $s->setCellValue('D16', "=COUNTIF(J{$p}:J{$q},\"OFF\")");
        $s->setCellValue('D17', "=COUNTIF(J{$p}:J{$q},\"ON\")");
        $s->setCellValue('D18', "=COUNTIF(K{$p}:K{$q},\"OFF\")");
        $s->setCellValue('D19', "=COUNTIF(K{$p}:K{$q},\"ON\")");
        $s->setCellValue('D20', "=COUNTIF(L{$p}:L{$q},\"OFF\")");
        $s->setCellValue('D21', "=COUNTIF(L{$p}:L{$q},\"ON\")");
        $s->setCellValue('D22', "=COUNTIF(M{$p}:M{$q},\"OFF\")");
        $s->setCellValue('D23', "=COUNTIF(M{$p}:M{$q},\"ON\")");
        $s->setCellValue('D24', "=SUM(C{$p}:C{$q})");
        $s->setCellValue('D25', "=COUNTA(A{$p}:A{$q})");

        // Rekap per line
        foreach ($lines as $i => $line) {
            $r = $p + $i;

            $s->setCellValue("A{$r}", $line);
            $s->setCellValue("C{$r}", "=D{$r}+E{$r}");
            $s->setCellValue("D{$r}", "=COUNTIFS({$rA},\$A{$r},{$rC},\"ADA\")");
            $s->setCellValue("E{$r}", "=COUNTIFS({$rA},\$A{$r},{$rC},\"TIDAK ADA\")");
            $s->setCellValue("F{$r}", "=COUNTIFS({$rA},\$A{$r},{$rD},\"ON\")");
            $s->setCellValue("G{$r}", "=COUNTIFS({$rA},\$A{$r},{$rD},\"OFF\")");
            $s->setCellValue("H{$r}", "=COUNTIFS({$rA},\$A{$r},{$rE},\"ADA\")");
            $s->setCellValue("I{$r}", "=COUNTIFS({$rA},\$A{$r},{$rE},\"TIDAK ADA\")");
            $s->setCellValue("J{$r}", "=IF(COUNTIFS({$rA},\$A{$r},{$rF},\"OFF\")>0,\"OFF\",IF(COUNTIFS({$rA},\$A{$r},{$rF},\"ON\")>0,\"ON\",\"-\"))");
            $s->setCellValue("K{$r}", "=IF(COUNTIFS({$rA},\$A{$r},{$rH},\"OFF\")>0,\"OFF\",IF(COUNTIFS({$rA},\$A{$r},{$rH},\"ON\")>0,\"ON\",\"-\"))");
            $s->setCellValue("L{$r}", "=IF(COUNTIFS({$rA},\$A{$r},{$rJ},\"OFF\")>0,\"OFF\",IF(COUNTIFS({$rA},\$A{$r},{$rJ},\"ON\")>0,\"ON\",\"-\"))");
            $s->setCellValue("M{$r}", "=IF(COUNTIFS({$rA},\$A{$r},{$rL},\"OFF\")>0,\"OFF\",IF(COUNTIFS({$rA},\$A{$r},{$rL},\"ON\")>0,\"ON\",\"-\"))");
        }
        $this->fillStepMs['summary'] = round((microtime(true) - $stageStart) * 1000, 1);
    }

    /**
     * Hapus aturan pewarnaan bawaan template. Kalau struktur library berbeda,
     * aturan dibiarkan agar file tidak rusak.
     */
    private function clearConditionalFormats(Worksheet $sheet): void
    {
        try {
            $prop = new \ReflectionProperty(Worksheet::class, 'conditionalStylesCollection');
            $prop->setAccessible(true);
            $prop->setValue($sheet, []);
        } catch (\ReflectionException $e) {
            log_message('warning', 'Aturan pewarnaan template tidak dapat dihapus: ' . $e->getMessage());
        }
    }

    /**
     * Aturan kondisional dari template dipertahankan, tetapi rentangnya
     * dibatasi sampai baris $lastRow (line 68-77 tidak diberi warna).
     */
    private function restrictConditionalFormats(Worksheet $sheet, int $lastRow): void
    {
        $collection = $sheet->getConditionalStylesCollection();
        if (empty($collection)) {
            return;
        }

        $this->clearConditionalFormats($sheet);

        foreach ($collection as $range => $rules) {
            foreach (explode(' ', trim((string) $range)) as $part) {
                if (!preg_match('/^([A-Z]+)(\d+):([A-Z]+)(\d+)$/', $part, $m)) {
                    continue;
                }

                $startRow = (int) $m[2];
                $endRow   = min((int) $m[4], $lastRow);

                if ($startRow > $endRow) {
                    continue;
                }

                $sheet->setConditionalStyles($m[1] . $startRow . ':' . $m[3] . $endRow, $rules);
            }
        }
    }
}
