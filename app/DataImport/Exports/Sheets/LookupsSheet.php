<?php

declare(strict_types=1);

namespace App\DataImport\Exports\Sheets;

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ClosedReason;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\LoanType;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

final class LookupsSheet implements WithEvents, WithTitle
{
    /** @var array<string, list<string>> Static lookup lists without backing enums */
    public const array STATIC_LISTS = [
        'Gender' => ['Male', 'Female', 'Other'],
        'MaritalStatus' => ['Single', 'De Facto', 'Married', 'Separated', 'Divorced', 'Widowed', 'Other'],
        'YesNo' => ['Yes', 'No'],
        'OrganisationType' => ['Company', 'Partnership', 'Trust'],
        'TrustType' => ['Discretionary Trust', 'Unit Trust', 'Trust - Other'],
        'Role' => ['Applicant', 'Guarantor', 'Director', 'Beneficial Owner', 'Trustee', 'Partner', 'Non-Borrowing Spouse', 'Key Contact', 'Solicitor', 'Accountant'],
        'PurchaseType' => [
            'Motor Vehicle', 'Motorbike (Road Registered)', 'Motorhome', 'Caravan', 'Camper Trailer',
            'Boat (Moored)', 'Boat (Trailered)', 'Jetski', 'Marine Engine',
            'Heavy Vehicles', 'Prime Mover', 'Rigid Truck (4.5t)', 'Trailer Truck', 'Bus', 'Crane',
            'Agricultural Machinery', 'Yellow Goods', 'Industrial Plant',
            'Material Handling (Forklifts etc)', 'Medical Equipment',
            'Office Equipment (Copiers etc)', 'Computer Hardware', 'POS Systems',
            'Solar Equipment', 'Leisure Goods', 'Light Trailer', 'Horse Float',
            'Trail Bike (Unregistered)', 'Other Equipment', 'Other (Not Listed)',
        ],
        'Condition' => ['New', 'Used'],
        'State' => ['ACT', 'NSW', 'NT', 'QLD', 'SA', 'TAS', 'VIC', 'WA'],
    ];

    /** @var array<string, array<int, string>>|null */
    private static ?array $resolvedLists = null;

    /**
     * Get all lookup lists including enum-backed and DB-loaded ones.
     *
     * @return array<string, array<int, string>>
     */
    public static function allLists(): array
    {
        if (self::$resolvedLists !== null) {
            return self::$resolvedLists;
        }

        $enumValues = fn (array $cases): array => array_map(fn ($case): string => (string) $case->value, $cases);

        self::$resolvedLists = array_merge(self::STATIC_LISTS, [
            'ApplicationType' => $enumValues(ApplicationFormType::cases()),
            'ApplicationStatus' => array_map('strval', array_values(ApplicationStatus::toArray())),
            'ApplicationStage' => array_map('strval', array_values(ApplicationStage::toArray())),
            'LoanType' => array_map('strval', array_values(LoanType::toArray())),
            'ClosedReason' => $enumValues(ClosedReason::cases()),
            'IntroducerAgreementType' => $enumValues(IntroducerAgreementType::cases()),
            'IntroducerCategory' => $enumValues(IntroducerCategory::cases()),
            'Lender' => Lender::orderBy('name')->pluck('name')->map(fn ($name): string => (string) $name)->all(),
        ]);

        return self::$resolvedLists;
    }

    /**
     * Get the named range reference for a lookup list.
     */
    public static function range(string $listName): string
    {
        $keys = array_keys(self::allLists());
        $index = array_search($listName, $keys, strict: true);

        if ($index === false) {
            throw new \InvalidArgumentException("Unknown lookup list: {$listName}");
        }

        $column = Coordinate::stringFromColumnIndex($index + 1);
        $count = count(self::allLists()[$listName]);

        return "Lookups!\${$column}\$2:\${$column}\$".($count + 1);
    }

    public function title(): string
    {
        return 'Lookups';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();

                $column = 1;

                foreach (self::allLists() as $name => $values) {
                    $columnLetter = Coordinate::stringFromColumnIndex($column);
                    $sheet->setCellValue("{$columnLetter}1", $name);
                    $sheet->getStyle("{$columnLetter}1")->getFont()->setBold(true);

                    foreach ($values as $rowIndex => $value) {
                        $sheet->setCellValue($columnLetter.($rowIndex + 2), $value);
                    }

                    $column++;
                }

                $sheet->getSheetView()->setZoomScale(100);
                $sheet->setSheetState(Worksheet::SHEETSTATE_HIDDEN);
            },
        ];
    }
}
