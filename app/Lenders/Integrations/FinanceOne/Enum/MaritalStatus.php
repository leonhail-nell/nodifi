<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\MaritalStatus as NodifiMaritalStatus;
use Spatie\Enum\Enum;

/**
 * @method static self married()
 * @method static self marriedWithDependentSpouse()
 * @method static self deFacto()
 * @method static self deFactoWithDependentSpouse()
 * @method static self single()
 * @method static self divorced()
 * @method static self widowed()
 * @method static bool isMarried(int|string $value = null)
 * @method static bool isMarriedWithDependentSpouse(int|string $value = null)
 * @method static bool isDeFacto(int|string $value = null)
 * @method static bool isDeFactoWithDependentSpouse(int|string $value = null)
 * @method static bool isSingle(int|string $value = null)
 * @method static bool isDivorced(int|string $value = null)
 * @method static bool isWidowed(int|string $value = null)
 */
class MaritalStatus extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiMaritalStatus::married()->value => static::married()->value,
            NodifiMaritalStatus::deFacto()->value => static::deFacto()->value,
            NodifiMaritalStatus::single()->value => static::single()->value,
            NodifiMaritalStatus::divorced()->value => static::divorced()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiMaritalStatus::class;
    }

    protected static function values(): array
    {
        return [
            'deFacto' => 'de_facto',
            'marriedWithDependentSpouse' => 'married_with_dependent_spouse',
            'deFactoWithDependentSpouse' => 'de_facto_with_dependent_spouse',
        ];
    }
}
