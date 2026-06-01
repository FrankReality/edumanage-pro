<?php
// app/core/SpreadsheetReader.php
// Reads .csv and .xlsx files without Composer.
// XLSX support uses PHP's built-in ZipArchive + SimpleXML.

class SpreadsheetReader
{
    /**
     * Read a CSV or XLSX file and return a 2-D array of rows.
     * Row 0 = headers. All values are strings.
     */
    public static function readFile(string $path): array
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        return match($ext) {
            'csv'  => self::readCsv($path),
            'xlsx' => self::readXlsx($path),
            default => throw new \RuntimeException("Unsupported format: .{$ext}. Use .csv or .xlsx"),
        };
    }

    // ── CSV ──────────────────────────────────────────────────────

    private static function readCsv(string $path): array
    {
        $rows = [];
        $fh   = fopen($path, 'r');
        if (!$fh) throw new \RuntimeException('Cannot open CSV file.');
        // Strip UTF-8 BOM if present
        $bom = fread($fh, 3);
        if ($bom !== "\xEF\xBB\xBF") rewind($fh);
        while (($row = fgetcsv($fh, 0, ',')) !== false) {
            if (array_filter($row, fn($v) => trim($v) !== '')) {
                $rows[] = array_map('trim', $row);
            }
        }
        fclose($fh);
        return $rows;
    }

    // ── XLSX ─────────────────────────────────────────────────────

    private static function readXlsx(string $path): array
    {
        if (!class_exists('ZipArchive')) {
            throw new \RuntimeException('ZipArchive PHP extension is required to read .xlsx files.');
        }

        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new \RuntimeException('Cannot open .xlsx file. File may be corrupted.');
        }

        // Load shared strings (string values stored centrally)
        $sharedStrings = [];
        $ssRaw = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssRaw) {
            $ss = simplexml_load_string($ssRaw);
            foreach ($ss->si as $si) {
                if (isset($si->t)) {
                    $sharedStrings[] = (string)$si->t;
                } else {
                    // Rich-text: concatenate <r><t> fragments
                    $txt = '';
                    foreach ($si->r as $r) $txt .= (string)$r->t;
                    $sharedStrings[] = $txt;
                }
            }
        }

        // Load first worksheet
        $sheetRaw = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if (!$sheetRaw) return [];

        $sheet = simplexml_load_string($sheetRaw);
        $rows  = [];

        foreach ($sheet->sheetData->row as $row) {
            $cells    = [];
            $maxCol   = 0;

            foreach ($row->c as $cell) {
                $ref   = (string)($cell['r'] ?? '');
                $col   = self::colLetters($ref);
                $idx   = self::colIndex($col);
                $maxCol = max($maxCol, $idx);

                $type  = (string)($cell['t'] ?? '');
                $raw   = isset($cell->v) ? (string)$cell->v : '';

                $value = match($type) {
                    's'     => $sharedStrings[(int)$raw] ?? '',  // shared string index
                    'b'     => $raw === '1' ? 'TRUE' : 'FALSE',   // boolean
                    'inlineStr' => isset($cell->is->t) ? (string)$cell->is->t : '',
                    default => $raw,
                };

                $cells[$idx] = $value;
            }

            // Build ordered row; fill gaps with empty string
            $rowArr = [];
            for ($i = 0; $i <= $maxCol; $i++) {
                $rowArr[] = $cells[$i] ?? '';
            }
            if (array_filter($rowArr, fn($v) => trim($v) !== '')) {
                $rows[] = $rowArr;
            }
        }

        return $rows;
    }

    /** Extract the column letters from a cell reference like "AB12" → "AB" */
    private static function colLetters(string $ref): string
    {
        preg_match('/^([A-Z]+)/i', $ref, $m);
        return strtoupper($m[1] ?? 'A');
    }

    /** Convert column letters to 0-based index: A→0, B→1, Z→25, AA→26 */
    private static function colIndex(string $col): int
    {
        $n = 0;
        foreach (str_split($col) as $ch) {
            $n = $n * 26 + (ord($ch) - 64);
        }
        return $n - 1;
    }
}
