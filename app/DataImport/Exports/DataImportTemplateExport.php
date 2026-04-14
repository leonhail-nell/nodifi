<?php

declare(strict_types=1);

namespace App\DataImport\Exports;

use App\DataImport\Exports\Sheets\ApplicationsSheet;
use App\DataImport\Exports\Sheets\BusinessesSheet;
use App\DataImport\Exports\Sheets\IndividualsSheet;
use App\DataImport\Exports\Sheets\LookupsSheet;
use App\DataImport\Exports\Sheets\OrganisationsSheet;
use App\DataImport\Exports\Sheets\PeopleSheet;
use App\DataImport\Exports\Sheets\PurchasesSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

final class DataImportTemplateExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new IndividualsSheet(),
            new OrganisationsSheet(),
            new ApplicationsSheet(),
            new PeopleSheet(),
            new BusinessesSheet(),
            new PurchasesSheet(),
            new LookupsSheet(),
        ];
    }
}
