<?php

/**
 * ExcelExporter
 * Export data ke file .xls yang bisa dibuka native oleh Microsoft Excel / LibreOffice,
 * memakai format HTML table dengan header MIME Excel (tanpa dependency composer/PhpSpreadsheet).
 */
class ExcelExporter
{
    private string $title;
    private array $headers;
    private array $rows;

    public function __construct(string $title, array $headers, array $rows)
    {
        $this->title = $title;
        $this->headers = $headers;
        $this->rows = $rows;
    }

    public function output(string $filename = 'export.csv'): void
    {
        // Ganti ekstensi ke .csv jika masih memakai .xls
        if (substr($filename, -4) === '.xls') {
            $filename = substr($filename, 0, -4) . '.csv';
        }

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: public');
        header('Cache-Control: max-age=0');

        $out = fopen('php://output', 'w');
        
        // Write UTF-8 BOM for Excel compatibility
        fwrite($out, "\xEF\xBB\xBF");
        
        // Write Excel separator directive (sep=,) so Excel parses columns correctly regardless of regional settings
        fwrite($out, "sep=,\n");

        // Tulis Judul Laporan
        fputcsv($out, [$this->title]);
        fputcsv($out, ['Dicetak: ' . date('d-m-Y H:i')]);
        fputcsv($out, []); // Baris kosong

        // Tulis Headers
        fputcsv($out, $this->headers);

        // Tulis Rows Data
        foreach ($this->rows as $row) {
            fputcsv($out, $row);
        }

        fclose($out);
        exit;
    }
}
