<?php

declare(strict_types=1);

namespace App\Autograb\Gateways\Fake\Responses;

class UnhandledRequestResponse extends AutograbResponse
{
    protected int $priority = 500;

    protected int $status = 400;

    public function data(): array
    {
        return [
            'error' => true,
            'message' => 'No mock pattern found for this Autograb request.',
        ];
    }

    public function shouldHandle(): bool
    {
        return true;
    }
}
