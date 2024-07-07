<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Requests;

use App\ApplicationForms\AssetsAndLiabilities\LiabilityKindsMap;
use App\ApplicationForms\Rules\HasKinds;
use App\ApplicationForms\Rules\LiabilityWithoutAsset;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;

class AccessLiabilityRequest extends FormRequest
{
    protected function passedValidation()
    {
        Validator::validate($this->route()->parameters(), [
            'liability' => [
                'present',
                new LiabilityWithoutAsset,
                new HasKinds([
                    ...LiabilityKindsMap::otherLoans(),
                    ...LiabilityKindsMap::otherLiabilities(),
                ]),
            ],
        ]);
    }
}
