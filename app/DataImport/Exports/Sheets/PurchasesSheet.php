<?php

declare(strict_types=1);

namespace App\DataImport\Exports\Sheets;

use App\DataImport\Exports\Sheets\Concerns\FormatsImportSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

final class PurchasesSheet implements WithEvents, WithHeadings, WithTitle
{
    use FormatsImportSheet;

    public function title(): string
    {
        return 'Purchases';
    }

    public function headings(): array
    {
        return [
            'application_external_reference',   // A
            'type',                             // B
            'description',                      // C
            'purchase_price',                   // D
            'cash_deposit',                     // E
            'trade_in_amount',                  // F
            'trade_in_description',             // G
            'condition',                        // H
            'year_of_manufacture',              // I
            'make',                             // J
            'model',                            // K
            'variant',                          // L
            'vin',                              // M
            'registration_number',              // N
            'registration_state',               // O
            'odometer',                         // P
            'vendor_name',                      // Q
            'vendor_phone',                     // R
            'vendor_email',                     // S
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $columnCount = count($this->headings());

                $this->applyHeaderStyles($sheet, $columnCount);
                $this->applyRequiredColumnHighlight($sheet, ['A', 'B']);

                $this->addDropdownValidation($sheet, 'B', LookupsSheet::range('PurchaseType'));
                $this->addDropdownValidation($sheet, 'H', LookupsSheet::range('Condition'));
                $this->addDropdownValidation($sheet, 'O', LookupsSheet::range('State'));

                $comment = $sheet->getComment('A1');
                $comment->getText()->createTextRun(
                    "Required. Must match an external_reference from the 'Applications' sheet."
                );

                // Format currency columns
                foreach (['D', 'E', 'F'] as $col) {
                    $sheet->getStyle("{$col}2:{$col}500")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0.00');
                }

                // Format year and odometer as integers
                $sheet->getStyle('I2:I500')->getNumberFormat()->setFormatCode('0');
                $sheet->getStyle('P2:P500')->getNumberFormat()->setFormatCode('#,##0');
            },
        ];
    }
}
