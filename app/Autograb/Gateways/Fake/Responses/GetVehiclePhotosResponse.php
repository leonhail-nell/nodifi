<?php

declare(strict_types=1);

namespace App\Autograb\Gateways\Fake\Responses;

class GetVehiclePhotosResponse extends AutograbResponse
{
    protected int $priority = 110;

    public function shouldHandle(): bool
    {
        return $this->isVehiclePhotosRequest();
    }

    public function data(): array
    {
        return [
            'images' => [
                [
                    'url' => 'https://images.autograb.com.au/vehicles/stock/example-high.jpg',
                    'type' => 'stock',
                    'match_confidence' => 'high',
                ],
                [
                    'url' => 'https://images.autograb.com.au/vehicles/generated/example.jpg',
                    'type' => 'generated',
                    'match_confidence' => 'medium',
                ],
            ],
            'success' => true,
        ];
    }
}
