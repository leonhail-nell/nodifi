<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Kyc\SimpleKyc;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;

enum ResponseCode: string
{
    case SKYC_200 = 'New application created successfully.';

    case SK_400_2 = 'CN, BN or Other are required.';

    case SK_400_3 = 'Invalid BN or CN.';

    case SK_400_4 = 'The application ID does not exist.';

    case SK_400_13 = 'The application ID field is required.';

    case SK_400_24 = 'The application ID must be at least 19 characters.';

    case SK_400_26 = 'The application status is incomplete.';

    public static function fromResponseCode(?string $value): ?static
    {
        return Arr::first(
            static::cases(),
            fn (ResponseCode $code) => $code->name === Str::of($value)->replace('-', '_')->toString()
        );
    }
}
