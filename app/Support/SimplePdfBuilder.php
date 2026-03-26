<?php

namespace App\Support;

class SimplePdfBuilder
{
    /**
     * Build a styled trainees report PDF.
     *
     * @param  array<string, string>  $metadata
     * @param  list<array{0:string,1:string,2:string,3:string,4:string}>  $rows
     */
    public function buildTrainingTraineesReport(string $title, array $metadata, array $rows): string
    {
        $pages = array_chunk($rows, 15);
        $pages = $pages === [] ? [[]] : $pages;

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>',
        ];

        $kids = [];
        $nextObjectId = 5;

        foreach ($pages as $pageNumber => $pageRows) {
            $pageId = $nextObjectId++;
            $contentId = $nextObjectId++;
            $kids[] = sprintf('%d 0 R', $pageId);

            $contentStream = $this->buildPageContent(
                title: $title,
                metadata: $metadata,
                rows: $pageRows,
                pageNumber: $pageNumber + 1,
                totalPages: count($pages)
            );

            $objects[$pageId] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>',
                $contentId
            );
            $objects[$contentId] = sprintf(
                "<< /Length %d >>\nstream\n%s\nendstream",
                strlen($contentStream),
                $contentStream
            );
        }

        $objects[2] = sprintf(
            '<< /Type /Pages /Count %d /Kids [%s] >>',
            count($kids),
            implode(' ', $kids)
        );

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];

        foreach ($objects as $id => $object) {
            $offsets[$id] = strlen($pdf);
            $pdf .= sprintf("%d 0 obj\n%s\nendobj\n", $id, $object);
        }

        $xrefOffset = strlen($pdf);
        $pdf .= sprintf("xref\n0 %d\n", count($objects) + 1);
        $pdf .= "0000000000 65535 f \n";

        foreach (array_keys($objects) as $id) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
        }

        $pdf .= sprintf(
            "trailer\n<< /Size %d /Root 1 0 R >>\nstartxref\n%d\n%%%%EOF",
            count($objects) + 1,
            $xrefOffset
        );

        return $pdf;
    }

    /**
     * Build one page of styled PDF content.
     *
     * @param  array<string, string>  $metadata
     * @param  list<array{0:string,1:string,2:string,3:string,4:string}>  $rows
     */
    protected function buildPageContent(string $title, array $metadata, array $rows, int $pageNumber, int $totalPages): string
    {
        $content = [
            '1 w',
            '0.15 0.23 0.42 RG',
            '0.15 0.23 0.42 rg',
        ];

        $content[] = $this->filledRect(36, 525, 770, 34, '0.15 0.23 0.42');
        $content[] = $this->drawText(50, 538, $title, 'F2', 18, '1 1 1');
        $content[] = $this->drawText(705, 539, sprintf('Page %d of %d', $pageNumber, $totalPages), 'F1', 10, '1 1 1');

        if ($pageNumber === 1) {
            $content[] = $this->drawMetadataCards($metadata);
            $tableTop = 430;
        } else {
            $content[] = $this->drawText(38, 500, 'Training trainees list', 'F2', 11, '0.15 0.23 0.42');
            $tableTop = 470;
        }

        $content[] = $this->drawTable($rows, $tableTop);
        $content[] = $this->drawText(36, 24, 'Prepared for sharing by email', 'F1', 9, '0.4 0.45 0.52');

        return implode("\n", $content);
    }

    /**
     * @param  array<string, string>  $metadata
     */
    protected function drawMetadataCards(array $metadata): string
    {
        $positions = [
            [36, 468, 242, 44],
            [300, 468, 242, 44],
            [564, 468, 242, 44],
            [36, 412, 242, 44],
            [300, 412, 242, 44],
        ];

        $content = [];
        $index = 0;

        foreach ($metadata as $label => $value) {
            if (! isset($positions[$index])) {
                break;
            }

            [$x, $y, $width, $height] = $positions[$index];

            $content[] = $this->filledRect($x, $y, $width, $height, '0.95 0.97 0.99');
            $content[] = sprintf('0.82 0.86 0.92 RG %.2f %.2f %.2f %.2f re S', $x, $y, $width, $height);
            $content[] = $this->drawText($x + 12, $y + 28, $label, 'F2', 9, '0.30 0.38 0.52');
            $content[] = $this->drawText($x + 12, $y + 12, $this->truncate($value, 34), 'F1', 11, '0.12 0.12 0.12');
            $index++;
        }

        return implode("\n", $content);
    }

    /**
     * @param  list<array{0:string,1:string,2:string,3:string,4:string}>  $rows
     */
    protected function drawTable(array $rows, float $tableTop): string
    {
        $columns = [
            ['No.', 40],
            ['Name', 150],
            ['Email', 235],
            ['Phone', 110],
            ['Profession', 195],
        ];

        $tableX = 36;
        $rowHeight = 24;
        $headerHeight = 26;
        $content = [];

        $content[] = $this->filledRect($tableX, $tableTop, 730, $headerHeight, '0.15 0.23 0.42');
        $content[] = sprintf('0.15 0.23 0.42 RG %.2f %.2f %.2f %.2f re S', $tableX, $tableTop, 730, $headerHeight);

        $cursorX = $tableX;

        foreach ($columns as [$label, $width]) {
            $content[] = $this->drawText($cursorX + 8, $tableTop + 9, $label, 'F2', 10, '1 1 1');
            $content[] = sprintf('0.76 0.81 0.88 RG %.2f %.2f m %.2f %.2f l S', $cursorX + $width, $tableTop, $cursorX + $width, $tableTop + $headerHeight);
            $cursorX += $width;
        }

        if ($rows === []) {
            $content[] = $this->filledRect($tableX, $tableTop - $rowHeight, 730, $rowHeight, '1 1 1');
            $content[] = sprintf('0.82 0.86 0.92 RG %.2f %.2f %.2f %.2f re S', $tableX, $tableTop - $rowHeight, 730, $rowHeight);
            $content[] = $this->drawText($tableX + 8, $tableTop - 9, 'No trainees registered for this training.', 'F1', 10, '0.35 0.35 0.35');

            return implode("\n", $content);
        }

        foreach ($rows as $rowIndex => $row) {
            $rowY = $tableTop - $headerHeight - (($rowIndex + 1) * $rowHeight);
            $fill = $rowIndex % 2 === 0 ? '0.99 0.99 0.99' : '0.96 0.97 0.98';
            $content[] = $this->filledRect($tableX, $rowY, 730, $rowHeight, $fill);
            $content[] = sprintf('0.82 0.86 0.92 RG %.2f %.2f %.2f %.2f re S', $tableX, $rowY, 730, $rowHeight);

            $cursorX = $tableX;

            foreach ($columns as $columnIndex => [, $width]) {
                $content[] = sprintf('0.88 0.90 0.94 RG %.2f %.2f m %.2f %.2f l S', $cursorX + $width, $rowY, $cursorX + $width, $rowY + $rowHeight);
                $content[] = $this->drawText(
                    $cursorX + 8,
                    $rowY + 8,
                    $this->truncate($row[$columnIndex], $this->columnLimit($columnIndex)),
                    'F1',
                    10,
                    '0.12 0.12 0.12'
                );
                $cursorX += $width;
            }
        }

        return implode("\n", $content);
    }

    protected function filledRect(float $x, float $y, float $width, float $height, string $fillColor): string
    {
        return sprintf('%s rg %.2f %.2f %.2f %.2f re f', $fillColor, $x, $y, $width, $height);
    }

    protected function drawText(float $x, float $y, string $text, string $font, int $size, string $color): string
    {
        return sprintf(
            'BT /%s %d Tf %s rg 1 0 0 1 %.2f %.2f Tm (%s) Tj ET',
            $font,
            $size,
            $color,
            $x,
            $y,
            $this->escapeText($text)
        );
    }

    protected function escapeText(string $value): string
    {
        return str_replace(
            ['\\', '(', ')'],
            ['\\\\', '\(', '\)'],
            preg_replace('/[^\x20-\x7E]/', '?', $value) ?? $value
        );
    }

    protected function truncate(string $value, int $limit = 95): string
    {
        if (strlen($value) <= $limit) {
            return $value;
        }

        return substr($value, 0, $limit - 3).'...';
    }

    protected function columnLimit(int $columnIndex): int
    {
        return match ($columnIndex) {
            0 => 4,
            1 => 24,
            2 => 34,
            3 => 14,
            default => 24,
        };
    }
}
