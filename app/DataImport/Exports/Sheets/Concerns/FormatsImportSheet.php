<?php

declare(strict_types=1);

namespace App\DataImport\Exports\Sheets\Concerns;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

trait FormatsImportSheet
{
    protected function applyHeaderStyles(Worksheet $sheet, int $columnCount): void
    {
        $lastColumn = Coordinate::stringFromColumnIndex($columnCount);
        $headerRange = "A1:{$lastColumn}1";

        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2B5797'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '1A3A6B'],
                ],
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(30);

        for ($i = 1; $i <= $columnCount; $i++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
        }
    }

    protected function applyRequiredColumnHighlight(Worksheet $sheet, array $requiredColumns): void
    {
        foreach ($requiredColumns as $column) {
            $sheet->getStyle("{$column}1")->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'C0392B'],
                ],
            ]);
        }
    }

    protected function addDropdownValidation(
        Worksheet $sheet,
        string $column,
        string $lookupsRange,
        int $startRow = 2,
        int $endRow = 500,
    ): void {
        $this->applyRangeValidation($sheet, $column, $lookupsRange, $startRow, $endRow);
    }

    protected function addInlineDropdownValidation(
        Worksheet $sheet,
        string $column,
        array $options,
        int $startRow = 2,
        int $endRow = 500,
    ): void {
        $this->applyRangeValidation($sheet, $column, '"'.implode(',', $options).'"', $startRow, $endRow);
    }

    protected function addDateFormatting(Worksheet $sheet, string $column, int $startRow = 2, int $endRow = 500): void
    {
        $sheet->getStyle("{$column}{$startRow}:{$column}{$endRow}")
            ->getNumberFormat()
            ->setFormatCode('YYYY-MM-DD');
    }

    private function applyRangeValidation(
        Worksheet $sheet,
        string $column,
        string $formula,
        int $startRow,
        int $endRow,
    ): void {
        $range = "{$column}{$startRow}:{$column}{$endRow}";

        $validation = new DataValidation();
        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true);
        $validation->setShowDropDown(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Invalid value');
        $validation->setError('Please select a value from the dropdown list.');
        $validation->setFormula1($formula);
        $sheet->setDataValidation($range, $validation);
    }
}
