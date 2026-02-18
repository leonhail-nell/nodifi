<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Requests;

use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

final class BulkEditIndividualsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'individuals' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'individuals.*' => [
                'required',
                'string',
                Rule::exists(Individual::class, 'id')
                    ->where('owning_broker_group_id', $this->authenticatedUser()->defaultGroupOrFail()->id),
            ],
            'addMarketingTags' => [
                'nullable',
                'array',
            ],
            'addMarketingTags.*' => [
                'required',
                Rule::exists(MarketingTag::class, 'id')
                    ->where('owning_broker_group_id', $this->authenticatedUser()->defaultGroupOrFail()->id),
            ],
            'removeMarketingTags' => [
                'nullable',
                'array',
            ],
            'removeMarketingTags.*' => [
                'required',
                Rule::exists(MarketingTag::class, 'id')
                    ->where('owning_broker_group_id', $this->authenticatedUser()->defaultGroupOrFail()->id),
            ],
        ];
    }

    public function individuals(): Collection
    {
        return Individual::whereIn('id', $this->collect('individuals'))->get();
    }

    public function marketingTagsToAdd(): Collection
    {
        return MarketingTag::whereIn('id', $this->collect('addMarketingTags'))->pluck('name');
    }

    public function marketingTagsToRemove(): Collection
    {
        return MarketingTag::whereIn('id', $this->collect('removeMarketingTags'))->get();
    }
}
