<?php

declare(strict_types=1);

namespace App\DataImport\Exports\Sheets;

use App\DataImport\Exports\Sheets\Concerns\FormatsImportSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

final class PeopleSheet implements WithEvents, WithHeadings, WithTitle
{
    use FormatsImportSheet;

    public function title(): string
    {
        return 'People';
    }

    public function headings(): array
    {
        return [
            // Linkage
            'application_external_reference',   // A
            'individual_external_reference',     // B
            'role',                              // C
            'parent_external_reference',         // D

            // Individual fields (inline — used when individual_external_reference is blank)
            'first_name',                        // E
            'middle_name',                       // F
            'last_name',                         // G
            'preferred_name',                    // H
            'email',                             // I
            'phone',                             // J
            'date_of_birth',                     // K
            'gender',                            // L
            'marital_status',                    // M
            'is_sole_trader',                    // N
            'abn',                               // O
            'business_name',                     // P
            'street_address',                    // Q
            'city',                              // R
            'postcode',                          // S
            'state',                             // T
            'marketing_tags',                    // U

            // Extra linkage fields
            'citizenship',                       // V
            'drivers_licence_number',            // W
            'drivers_licence_state',             // X
            'owner_email',                       // Y
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $columnCount = count($this->headings());

                $this->applyHeaderStyles($sheet, $columnCount);
                $this->applyRequiredColumnHighlight($sheet, ['A', 'C']);

                $this->addDropdownValidation($sheet, 'C', LookupsSheet::range('Role'));
                $this->addDropdownValidation($sheet, 'L', LookupsSheet::range('Gender'));
                $this->addDropdownValidation($sheet, 'M', LookupsSheet::range('MaritalStatus'));
                $this->addDropdownValidation($sheet, 'N', LookupsSheet::range('YesNo'));
                $this->addDropdownValidation($sheet, 'T', LookupsSheet::range('State'));
                $this->addDropdownValidation($sheet, 'X', LookupsSheet::range('State'));
                $this->addDateFormatting($sheet, 'K');

                $comment = $sheet->getComment('A1');
                $comment->getText()->createTextRun(
                    "Required. Must match an external_reference from the 'Applications' sheet."
                );

                $comment = $sheet->getComment('B1');
                $comment->getText()->createTextRun(
                    "Optional. If provided, must match an external_reference from the 'Individuals' sheet. If blank, provide inline individual fields (first_name, last_name, etc.) and an Individual will be created automatically."
                );
            },
        ];
    }
}
