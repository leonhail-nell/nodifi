<?php

declare(strict_types=1);

namespace App\DataImport\Exports\Sheets;

use App\DataImport\Exports\Sheets\Concerns\FormatsImportSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

final class BusinessesSheet implements WithEvents, WithHeadings, WithTitle
{
    use FormatsImportSheet;

    public function title(): string
    {
        return 'Businesses';
    }

    public function headings(): array
    {
        return [
            // Linkage
            'application_external_reference',   // A
            'organisation_external_reference',   // B
            'role',                              // C
            'parent_external_reference',         // D

            // Organisation fields (inline — used when organisation_external_reference is blank)
            'type',                              // E
            'legal_name',                        // F
            'business_name',                     // G
            'abn',                               // H
            'acn',                               // I
            'phone',                             // J
            'website',                           // K
            'trust_type',                        // L
            'abn_registration_date',             // M
            'gst_registration_date',             // N

            // Extra linkage fields
            'nature_of_business',                // O
            'owner_email',                       // P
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
                $this->addDropdownValidation($sheet, 'E', LookupsSheet::range('OrganisationType'));
                $this->addDropdownValidation($sheet, 'L', LookupsSheet::range('TrustType'));
                $this->addDateFormatting($sheet, 'M');
                $this->addDateFormatting($sheet, 'N');

                $comment = $sheet->getComment('A1');
                $comment->getText()->createTextRun(
                    "Required. Must match an external_reference from the 'Applications' sheet."
                );

                $comment = $sheet->getComment('B1');
                $comment->getText()->createTextRun(
                    "Optional. If provided, must match an external_reference from the 'Organisations' sheet. If blank, provide inline organisation fields (type, legal_name, etc.) and an Organisation will be created automatically."
                );
            },
        ];
    }
}
