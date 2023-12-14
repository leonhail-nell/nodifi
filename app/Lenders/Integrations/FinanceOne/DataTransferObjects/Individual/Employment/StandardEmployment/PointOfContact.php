<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\StandardEmployment;

use App\Models\Application\Income;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\DataTransferObject;

final class PointOfContact extends DataTransferObject
{
    public string $name;

    public string $phone;

    public function __construct(array $parameters)
    {
        parent::__construct(tap(
            array_merge($parameters, [
                'phone' => Str::of($parameters['phone'] ?? null)->toAustralianPhoneNumber(disallowMobile: false)->toString(),
            ]),
            fn ($parameters) => Validator::validate($parameters, self::rules())
        ));
    }

    public static function fromIncome(Income $income): self
    {
        return new self([
            'name' => $income->employment_contact_person ?: 'N/A',
            'phone' => $income->employer_contact_phone,
        ]);
    }

    protected static function rules(): array
    {
        return [
            'name' => [
                'filled',
            ],
            'phone' => [
                'filled',
                'between:6, 12',
            ],
        ];
    }
}
