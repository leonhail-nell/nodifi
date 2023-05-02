<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

final class IdCard extends DataTransferObject
{
    public string $cardNumber;

    public CarbonInterface $expiry;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'expiry' => Date::parse($parameters['expiry']),
        ]));
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'expiry' => $this->expiry->format('Y-m-d'),
        ]);
    }
}
