<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data;

use App\Nodifi\Abr\Casts\AbrDateCast;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;

class Registration extends Data
{
    public ?string $status;

    #[WithCast(AbrDateCast::class)]
    public CarbonInterface $effectiveFrom;

    #[WithCast(AbrDateCast::class)]
    public ?CarbonInterface $effectiveTo;
}
