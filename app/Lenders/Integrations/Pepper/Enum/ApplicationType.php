<?php

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self fastTrack()
 * @method static self fullDoc()
 * @method static bool isFastTrack(int|string $value = null)
 * @method static bool isFullDoc(int|string $value = null)
 */
class ApplicationType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            //
        ];
    }

    public function nodifiEnum(): string
    {
        return '';
    }

    protected static function values(): array
    {
        return [
            'fastTrack' => 'FastTrack',
            'fullDoc' => 'FullDoc',
        ];
    }
}
