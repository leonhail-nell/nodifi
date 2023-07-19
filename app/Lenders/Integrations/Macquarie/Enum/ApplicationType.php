<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\ApplicationType as NodifiApplicationType;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self soleAppl()
 * @method static self soleApplSpouse()
 * @method static self coBorrowerSpouse()
 * @method static self u()
 * @method static self individualPayg()
 * @method static self individualSoleTrader()
 * @method static bool isSoleappl(int|string $value = null)
 * @method static bool isSoleapplSpouse(int|string $value = null)
 * @method static bool isCoBorrowerSpouse(int|string $value = null)
 * @method static bool isU(int|string $value = null)
 * @method static bool isIndividualPayg(int|string $value = null)
 * @method static bool isIndividualsoletrader(int|string $value = null)
 */
class ApplicationType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiApplicationType::consumerIndividual()->value => static::soleAppl()->value,
            NodifiApplicationType::consumerIndividualNonBorrowingSpouse()->value => static::soleApplSpouse()->value,
            NodifiApplicationType::consumerJoint()->value => static::coBorrowerSpouse()->value,
            NodifiApplicationType::commercialSoleTrader()->value => static::individualSoleTrader()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiApplicationType::class;
    }

    protected static function values(): array
    {
        return [
            'soleAppl' => 'SOLE_APPL',
            'soleApplSpouse' => 'SOLE_APPL_SPOUSE',
            'coBorrowerSpouse' => 'CO_BORROWER_SPOUSE',
            'u' => 'u',
            'individualPayg' => 'INDIVIDUAL PAYG',
            'individualSoleTrader' => 'INDIVIDUAL_SOLE_TRADER',
        ];
    }
}
