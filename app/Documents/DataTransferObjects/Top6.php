<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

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
