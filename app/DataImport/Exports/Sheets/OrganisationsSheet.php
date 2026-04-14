<?php

declare(strict_types=1);

namespace App\DataImport\Exports\Sheets;

use App\DataImport\Exports\Sheets\Concerns\FormatsImportSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

final class OrganisationsSheet implements WithEvents, WithHeadings, WithTitle
{
    use FormatsImportSheet;

    public function title(): string
    {
        return 'Organisations';
    }

    public function headings(): array
    {
        return [
            'external_reference',       // A
            'type',                     // B
            'legal_name',               // C
            'business_name',            // D
            'abn',                      // E
            'acn',                      // F
            'phone',                    // G
            'website',                  // H
            'trust_type',               // I
            'email',                    // J
            'abn_registration_date',    // K
            'gst_registration_date',    // L
            'introducer_agreement_type',    // M
            'introducer_category',          // N
            'introducer_other_category',    // O
            'introducer_primary_email',     // P
            'introducer_secondary_email',   // Q
            'introducer_bank_account_name', // R
            'introducer_bank_account_bsb',  // S
            'introducer_bank_account_number', // T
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

                $this->addDropdownValidation($sheet, 'B', LookupsSheet::range('OrganisationType'));
                $this->addDropdownValidation($sheet, 'I', LookupsSheet::range('TrustType'));
                $this->addDateFormatting($sheet, 'K');
                $this->addDateFormatting($sheet, 'L');
                $this->addDropdownValidation($sheet, 'M', LookupsSheet::range('IntroducerAgreementType'));
                $this->addDropdownValidation($sheet, 'N', LookupsSheet::range('IntroducerCategory'));

                $comment = $sheet->getComment('A1');
                $comment->getText()->createTextRun(
                    "Required. Your unique reference for this organisation (e.g. your old system's entity ID). Used to link organisations to applications in the 'People & Businesses' sheet."
                );

                $comment = $sheet->getComment('I1'); // trust_type still column I
                $comment->getText()->createTextRun(
                    'Only required when type is Trust.'
                );
            },
        ];
    }
}
