<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Requests;

use App\Crm\Deals\Enum\DealRole;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class CreateRelatedContactRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'individualId' => [
                'string',
                'required_without:organisationId',
                Rule::exists(Individual::class, 'id'),
            ],
            'organisationId' => [
                'string',
                'required_without:individualId',
                Rule::exists(Organisation::class, 'id'),
            ],
            'dealRoles' => [
                'present',
                'array',
            ],
            'dealRoles.*' => [
                new Enum(DealRole::class),
            ],
        ];
    }

    public function forIndividual(): bool
    {
        return $this->filled('individualId');
    }

    public function forOrganisation(): bool
    {
        return $this->filled('organisationId');
    }
}
