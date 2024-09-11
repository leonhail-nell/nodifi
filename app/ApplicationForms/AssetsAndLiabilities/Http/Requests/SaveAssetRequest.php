<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Requests;

use App\ApplicationForms\AssetsAndLiabilities\Actions\SaveAsset;
use App\ApplicationForms\AssetsAndLiabilities\Actions\SaveAssetWithLiability;
use App\ApplicationForms\AssetsAndLiabilities\Concerns\GetsAssignedParties;
use App\ApplicationForms\Data\Models\UpdateAssetData;
use App\ApplicationForms\Data\Models\UpdateExpenseData;
use App\ApplicationForms\Data\Models\UpdateLiabilityData;
use App\ApplicationForms\Rules\Ruleset;
use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

class SaveAssetRequest extends FormRequest implements HasOpenApiSchema
{
    use GetsAssignedParties;
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'liability' => [
                'nullable',
            ],
            'liability.kind' => [
                'required_with:liability',
                new AcceptedEnum(Kinds\Liability::class),
            ],
            ...Ruleset::asset(),
            ...Ruleset::liability('liability.'),
            ...Ruleset::assignedTo(
                application: $this->route('application'),
                kind: $this->input('assignedToKind')
            ),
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
                parties: $this->parties($this->input('assignedToKind'), $this->input('assignedTo')),
                assetData: UpdateAssetData::fromSaveAssetRequest($this),
                liabilityData: UpdateLiabilityData::fromSaveAssetRequest($this),
                expenseData: UpdateExpenseData::fromSaveAssetRequest($this),
            );
        }

        return $saveAsset(
            application: $this->route('application'),
            asset: $this->route('asset'),
            parties: $this->parties($this->input('assignedToKind'), $this->input('assignedTo')),
            assetData: UpdateAssetData::fromSaveAssetRequest($this),
        );
    }
}
