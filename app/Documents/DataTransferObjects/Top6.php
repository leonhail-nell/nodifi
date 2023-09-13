<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

use App\Data\Groups\GroupSettingsData;
use Illuminate\Http\Response;

readonly class Top6
{
    public function __construct(
        public Lender $lender1,
        public Lender $lender2,
        public Lender $lender3,
        public Lender $lender4,
        public Lender $lender5,
        public Lender $lender6,
    ) {
    }

    public static function fromSettings(GroupSettingsData $settings): self
    {
        abort_unless(
            count($settings->lenders->topSix) === 6,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Top 6 lenders have not been set.',
        );

        return new static(
            ...array_map(fn ($lender) => new Lender($lender), $settings->lenders->topSix)
        );
    }

    public static function forAssister(): self
    {
        return new static(
            ...array_map(fn ($lender) => new Lender($lender), [
                'Moneyplace',
                'Pepper',
                'Plenti',
                'Liberty',
                'Capital',
                'Now Finance',
            ])
        );
    }
}
