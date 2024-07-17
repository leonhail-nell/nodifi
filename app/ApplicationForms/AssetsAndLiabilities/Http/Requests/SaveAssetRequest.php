<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Requests;

use App\ApplicationForms\AssetsAndLiabilities\Actions\SaveAsset;
use App\ApplicationForms\AssetsAndLiabilities\Actions\SaveAssetWithLiability;
use App\ApplicationForms\Data\Models\UpdateAssetData;
use App\ApplicationForms\Data\Models\UpdateExpenseData;
use App\ApplicationForms\Data\Models\UpdateLiabilityData;
use App\ApplicationForms\Rules\Ruleset;
use App\Models\Application\Asset;
use App\Models\Application\Person;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveAssetRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            ...Ruleset::asset(),
            ...Ruleset::liability('liability.'),
            'liability' => [
                'nullable',
            ],
            'assignedTo' => [
                'required',
                'array',
                'min:1',
                'max:2',
            ],
            'assignedTo.*' => [
                'string',
                Rule::exists(Person::class, 'id')->where('application_id', $this->route('application')?->id),
            ],
        ];
    }

    public function saveAsset(
        SaveAsset $saveAsset,
        SaveAssetWithLiability $saveAssetWithLiability,
    ): Asset {
        if ($this->filled('liability')) {
            return $saveAssetWithLiability(
                application: $this->route('application'),
                asset: $this->route('asset'),
                people: Person::find($this->input('assignedTo', [])),
                assetData: UpdateAssetData::fromSaveAssetRequest($this),
                liabilityData: UpdateLiabilityData::fromSaveAssetRequest($this),
                expenseData: UpdateExpenseData::fromSaveAssetRequest($this),
            );
        }

        return $saveAsset(
            application: $this->route('application'),
            asset: $this->route('asset'),
            people: Person::find($this->input('assignedTo', [])),
            assetData: UpdateAssetData::fromSaveAssetRequest($this),
        );
    }
}
