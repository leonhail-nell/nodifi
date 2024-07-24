<?php

declare(strict_types=1);

namespace App\MyCRM\Data;

class TopLenderList
{
    public function __construct(
        public ?string $lenderName,
        public ?string $percentage,
    ) {}

    public static function fromTopLenderList(array $topLenderList)
    {
        return new self(
            lenderName: $topLenderList['lenderName'],
            percentage: $topLenderList['percentage']
        );
    }
}
