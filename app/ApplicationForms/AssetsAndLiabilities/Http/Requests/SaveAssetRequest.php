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
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

class SaveAssetRequest extends FormRequest
{
    use GetsAssignedParties;

    public function rules()
    {
        /** @var \App\Models\Application\Application $application */
        $application = $this->route('application');

        return [
            'liability' => [
                'nullable',
            ],
            'liability.kind' => [
                'required_with:liability',
                new AcceptedEnum(Kinds\Liability::class),
            ],
            ...Ruleset::asset(),
            ...Ruleset::liability(
                prefix: 'liability.',
                application: $application
            ),
            ...Ruleset::assignedTo(
                application: $application,
                kind: $this->input('assignedToKind')
            ),
        ];
    }

    public function saveAsset(
        SaveAsset $saveAsset,
        SaveAssetWithLiability $saveAssetWithLiability,
    ): Asset {
        /** @var \App\Models\Application\Application */
        $application = $this->route('application');

        /** @var \App\Models\Application\Asset */
        $asset = $this->route('asset');

        if ($this->filled('liability')) {
            return $saveAssetWithLiability(
                application: $application,
                asset: $asset,
                liability: Liability::firstWhere('id', $this->input('liability.id')),
                parties: $this->parties($this->input('assignedToKind'), $this->input('assignedTo')),
                assetData: UpdateAssetData::fromSaveAssetRequest($this),
                liabilityData: UpdateLiabilityData::fromSaveAssetRequest($this),
                expenseData: UpdateExpenseData::fromSaveAssetRequest($this),
            );
        }

        $financialObject = FinancialObject::from($asset = $saveAsset(
            application: $application,
            asset: $asset,
            parties: $this->parties($this->input('assignedToKind'), $this->input('assignedTo')),
            assetData: UpdateAssetData::fromSaveAssetRequest($this),
        ));

        $financialObject->liabilities->each->delete();
        $financialObject->expenses->each->delete();

        return $asset->refresh();
    }
}
