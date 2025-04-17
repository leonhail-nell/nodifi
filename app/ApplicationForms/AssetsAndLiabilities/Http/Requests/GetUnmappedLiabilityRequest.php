<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Requests;

use App\Nodifi\Enum\Kinds;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

final class GetUnmappedLiabilityRequest extends FormRequest
{
    public function rules()
    {
        return [
            'assetKind' => [
                'required',
                'string',
                new AcceptedEnum(Kinds\Asset::class),
            ],
        ];
    }
}
