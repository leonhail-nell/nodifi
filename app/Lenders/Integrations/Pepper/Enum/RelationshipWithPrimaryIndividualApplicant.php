<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\MaritalStatus;
use Spatie\Enum\Enum;

/**
 * @method static self deFacto()
 * @method static self spouse()
 * @method static bool isDefacto(int|string $value = null)
 * @method static bool isSpouse(int|string $value = null)
 */
class RelationshipWithPrimaryIndividualApplicant extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            MaritalStatus::deFacto()->value => self::deFacto(),
            MaritalStatus::married()->value => self::spouse(),
        ];
    }

    protected static function values(): array
    {
        return [
            'deFacto' => 'Defacto',
            'spouse' => 'Spouse',
        ];
    }

    public function nodifiEnum(): string
    {
        return MaritalStatus::class;
    }
}
