<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Address;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Spatie\DataTransferObject\DataTransferObject;

abstract class Business extends DataTransferObject
{
    public string $abn;

    public string $businessNum;

    public string $industry;

    public ?YesNo $isPostalRba;

    public ?string $fullName;

    public Stringable $telephone;

    public Address $address;

    public ?int $yearsEstablised;

    public string $name;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'telephone' => Str::of($parameters['telephone'] ?? null)->toAustralianPhoneNumber(),
        ]));
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_of_strings(parent::toArray(), except: [
            'telephone',
            'yearsEstablised',
        ]), 'snake');
    }
}
