<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects;

use App\Models\Application\Reference;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\DataTransferObject;

final class PointOfContact extends DataTransferObject
{
    public ?string $name;

    public ?string $phone;

    public ?string $email;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'phone' => Str::of($parameters['phone'])->toPhoneNumber(true)->toString(),
        ]));
    }

    public static function fromReference(?Reference $reference): self
    {
        return new self([
            'name' => $reference->name ?? 'N/A',
            'phone' => $reference->phone ?? '0000000000',
            'email' => $reference->email ?? null,
        ]);
    }
}
