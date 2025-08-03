<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Applications;

use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Rules\UserAccessible;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class CreateApplicationRequest extends FormRequest
{
    public function __construct(private UserAccessible $userAccessible) {}

    public function rules(): array
    {
        return [
            'assignTo' => [
                'required',
                'string',
                Rule::exists(User::class, 'id'),
                $this->userAccessible,
            ],
            'applicationType' => [
                'required',
                Rule::enum(ApplicationFormType::class),
            ],
            'isForBusiness' => [
                'required_if:applicationType,individual',
                'exclude_if:applicationType,commercial,business',
                'boolean',
            ],
            'productType' => [
                'nullable',
                'required_if:applicationType,individual,business',
                'exclude_if:applicationType,commercial',
                Rule::enum(ProductType::class),
                Rule::in(ProductType::validFor(
                    applicationFormType: $type = $this->enum('applicationType', ApplicationFormType::class),
                    isForBusinessUse: $type === ApplicationFormType::Business || $this->boolean('isForBusiness')
                )),
            ],
        ];
    }
}
