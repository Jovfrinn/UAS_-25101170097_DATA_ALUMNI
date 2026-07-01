<?php

/**
 * SimplePDF
 * Generator PDF minimalis murni PHP (tanpa library eksternal / composer).
 * Cukup untuk kebutuhan laporan tabel data alumni (multi-halaman, font Helvetica core).
 */
class SimplePDF
{
    private array $pages = [];       // isi content stream per halaman
    private string $content = '';
    private float $pageWidth = 595.28;  // A4 portrait pt
    private float $pageHeight = 841.89;
    private float $y;
    private float $marginLeft = 40;
    private float $marginRight = 40;
    private string $title;
    private string $subtitle = '';

    public function __construct(string $title = '')
    {
        $this->title = $title;
        $this->y = $this->pageHeight - 50;
    }

    private function text(float $x, float $y, string $text, float $size = 10, bool $bold = false): void
    {
        $font = $bold ? '/F2' : '/F1';
        $text = $this->escape($text);
        $this->content .= "BT {$font} {$size} Tf {$x} {$y} Td ({$text}) Tj ET\n";
    }

    private function line(float $x1, float $y1, float $x2, float $y2): void
    {
        $this->content .= "{$x1} {$y1} m {$x2} {$y2} l S\n";
    }

    private function escape(string $s): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $s);
    }

    private function printHeader(): void
    {
        $this->text($this->marginLeft, $this->y, $this->title, 14, true);
        $this->y -= 18;
        if ($this->subtitle) {
            $this->text($this->marginLeft, $this->y, $this->subtitle, 9, false);
            $this->y -= 14;
        }
        $this->text($this->marginLeft, $this->y, 'Dicetak: ' . date('d-m-Y H:i'), 8, false);
        $this->y -= 10;
        $this->line($this->marginLeft, $this->y, $this->pageWidth - $this->marginRight, $this->y);
        $this->y -= 18;
    }

    private function newPage(): void
    {
        $this->pages[] = $this->content;
        $this->content = '';
        $this->y = $this->pageHeight - 50;
    }

    /**
     * @param array $headers ['NIM','Nama',...]
     * @param array $widths  lebar kolom pt
     * @param array $rows    array baris (array asosiatif urut sesuai headers)
     */
    public function table(string $subtitle, array $headers, array $widths, array $rows): void
    {
        $this->subtitle = $subtitle;
        $this->printHeader();

        $rowHeight = 16;
        $printTableHeader = function () use ($headers, $widths, $rowHeight) {
            $x = $this->marginLeft;
            foreach ($headers as $i => $h) {
                $this->text($x + 2, $this->y - 11, $h, 8, true);
                $x += $widths[$i];
            }
            $this->y -= $rowHeight;
            $this->line($this->marginLeft, $this->y + 4, array_sum($widths) + $this->marginLeft, $this->y + 4);
        };

        $printTableHeader();

        foreach ($rows as $row) {
            if ($this->y < 60) {
                $this->newPage();
                $this->printHeader();
                $printTableHeader();
            }
            $x = $this->marginLeft;
            $i = 0;
            foreach ($row as $cell) {
                $maxChars = (int) ($widths[$i] / 4.5);
                $cellText = mb_strimwidth((string) $cell, 0, $maxChars, '..');
                $this->text($x + 2, $this->y - 11, $cellText, 8, false);
                $x += $widths[$i];
                $i++;
            }
            $this->y -= $rowHeight;
        }

        $this->newPage(); // simpan halaman terakhir
    }

    public function output(string $filename = 'report.pdf'): void
    {
        $objects = [];          // objects[1] = "1 0 obj body", dst. index mulai dari 1
        $addObject = function (string $body) use (&$objects): int {
            $id = count($objects) + 1;
            $objects[$id] = $body;
            return $id;
        };

        $catalogId = $addObject(''); // placeholder, diisi belakangan
        $pagesId   = $addObject('');

        $fontF1Id = $addObject('<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>');
        $fontF2Id = $addObject('<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>');

        $pageIds = [];
        foreach ($this->pages as $pageContent) {
            $contentId = $addObject(''); // isi belakangan (butuh Length)
            $stream = $pageContent;
            $len = strlen($stream);
            $objects[$contentId] = "<< /Length {$len} >>\nstream\n{$stream}endstream";

            $pageId = $addObject(
                "<< /Type /Page /Parent {$pagesId} 0 R /MediaBox [0 0 {$this->pageWidth} {$this->pageHeight}] "
                . "/Resources << /Font << /F1 {$fontF1Id} 0 R /F2 {$fontF2Id} 0 R >> >> /Contents {$contentId} 0 R >>"
            );
            $pageIds[] = $pageId;
        }

        $kidsRefs = implode(' ', array_map(fn($id) => "{$id} 0 R", $pageIds));
        $objects[$pagesId] = "<< /Type /Pages /Kids [{$kidsRefs}] /Count " . count($pageIds) . " >>";
        $objects[$catalogId] = "<< /Type /Catalog /Pages {$pagesId} 0 R >>";

        // Build final PDF bytes
        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];
        for ($id = 1; $id <= count($objects); $id++) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$objects[$id]}\nendobj\n";
        }
        $xrefStart = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        for ($id = 1; $id < $count; $id++) {
            $pdf .= str_pad((string) $offsets[$id], 10, '0', STR_PAD_LEFT) . " 00000 n \n";
        }
        $pdf .= "trailer\n<< /Size {$count} /Root {$catalogId} 0 R >>\nstartxref\n{$xrefStart}\n%%EOF";

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdf));
        echo $pdf;
        exit;
    }
}
