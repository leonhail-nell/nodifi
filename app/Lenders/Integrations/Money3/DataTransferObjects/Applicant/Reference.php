<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects\Applicant;

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Reference\SimpleAddress;
use App\Lenders\Integrations\Money3\DataTransferObjects\DataTransferObject;
use App\Models\Application\Reference as ApplicationReference;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

final class Reference extends DataTransferObject
{
    public ?SimpleAddress $address;

    public ?Stringable $homePhone;

    public ?Stringable $mobile;

    public string $name;

    public string $relationship;

    public ?Stringable $workPhone;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'homePhone' => Str::of($parameters['homePhone'] ?? null)->toAustralianPhoneNumber(),
            'mobile' => Str::of($parameters['mobile'])->toMobileNumber(),
            'workPhone' => Str::of($parameters['workPhone'] ?? null)?->toAustralianPhoneNumber(),
        ]));
    }

    public static function fromModel(ApplicationReference $reference): self
    {
        return new self([
            'name' => $reference->name,
            'relationship' => $reference->relationship,
            'mobile' => $reference->phone,
            'address' => SimpleAddress::fromModel($reference->address),
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'address',
        ]);
    }
}
