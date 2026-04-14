<?php

declare(strict_types=1);

namespace App\DataImport\Exports\Sheets;

use App\DataImport\Exports\Sheets\Concerns\FormatsImportSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

final class IndividualsSheet implements WithEvents, WithHeadings, WithTitle
{
    use FormatsImportSheet;

    public function title(): string
    {
        return 'Individuals';
    }

    public function headings(): array
    {
        return [
            'external_reference',   // A
            'first_name',           // B
            'middle_name',          // C
            'last_name',            // D
            'preferred_name',       // E
            'email',                // F
            'phone',                // G
            'date_of_birth',        // H
            'gender',               // I
            'marital_status',       // J
            'is_sole_trader',       // K
            'abn',                  // L
            'business_name',        // M
            'street_address',       // N
            'city',                 // O
            'postcode',             // P
            'state',                // Q
            'mailing_street',       // R
            'mailing_city',         // S
            'mailing_state',        // T
            'mailing_postcode',     // U
            'mailing_country',      // V
            'is_introducer',        // W
            'marketing_tags',       // X
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $columnCount = count($this->headings());

                $this->applyHeaderStyles($sheet, $columnCount);
                $this->applyRequiredColumnHighlight($sheet, ['A', 'B', 'D']);

                $this->addDropdownValidation($sheet, 'I', LookupsSheet::range('Gender'));
                $this->addDropdownValidation($sheet, 'J', LookupsSheet::range('MaritalStatus'));
                $this->addDropdownValidation($sheet, 'K', LookupsSheet::range('YesNo'));
                $this->addDropdownValidation($sheet, 'Q', LookupsSheet::range('State'));
                $this->addDropdownValidation($sheet, 'T', LookupsSheet::range('State'));
                $this->addDropdownValidation($sheet, 'W', LookupsSheet::range('YesNo'));
                $this->addDateFormatting($sheet, 'H');

                $comment = $sheet->getComment('A1');
                $comment->getText()->createTextRun(
                    "Required. Your unique reference for this individual (e.g. your old system's contact ID). Used to link individuals to applications in the 'People & Businesses' sheet."
                );
            },
        ];
    }
}
