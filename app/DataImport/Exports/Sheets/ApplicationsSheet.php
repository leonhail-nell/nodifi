<?php

declare(strict_types=1);

namespace App\DataImport\Exports\Sheets;

use App\DataImport\Exports\Sheets\Concerns\FormatsImportSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

final class ApplicationsSheet implements WithEvents, WithHeadings, WithTitle
{
    use FormatsImportSheet;

    public function title(): string
    {
        return 'Applications';
    }

    public function headings(): array
    {
        return [
            'external_reference',                           // A
            'enquiry_reference',                            // B
            'name',                                         // C
            'description',                                  // D
            'type',                                         // E
            'status',                                       // F
            'stage',                                        // G
            'loan_type',                                    // H
            'loan_amount',                                  // I
            'loan_term',                                    // J
            'balloon_amount',                               // K
            'deposit',                                      // L
            'settlement_date',                              // M
            'lender',                                       // N
            'other_lender_name',                            // O
            'closed_date',                                  // P
            'closed_reason',                                // Q
            'owner_email',                                  // R
            'referrer_individual_external_reference',        // S
            'referrer_organisation_external_reference',      // T
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $columnCount = count($this->headings());

                $this->applyHeaderStyles($sheet, $columnCount);
                $this->applyRequiredColumnHighlight($sheet, ['A']);

                $this->addDropdownValidation($sheet, 'E', LookupsSheet::range('ApplicationType'));
                $this->addDropdownValidation($sheet, 'F', LookupsSheet::range('ApplicationStatus'));
                $this->addDropdownValidation($sheet, 'G', LookupsSheet::range('ApplicationStage'));
                $this->addDropdownValidation($sheet, 'H', LookupsSheet::range('LoanType'));
                $this->addDateFormatting($sheet, 'M');
                $this->addDateFormatting($sheet, 'P');
                $this->addDropdownValidation($sheet, 'Q', LookupsSheet::range('ClosedReason'));

                $comment = $sheet->getComment('A1');
                $comment->getText()->createTextRun(
                    "Required. Your unique reference for this application (e.g. your old system's deal ID). Used to link people, businesses, and purchases to this application."
                );

                $comment = $sheet->getComment('B1');
                $comment->getText()->createTextRun(
                    'Optional. The enquiry number from your previous system.'
                );

                // Format currency columns
                foreach (['I', 'K', 'L'] as $col) {
                    $sheet->getStyle("{$col}2:{$col}500")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0.00');
                }

                // Format term as integer
                $sheet->getStyle('J2:J500')
                    ->getNumberFormat()
                    ->setFormatCode('0');
            },
        ];
    }
}
