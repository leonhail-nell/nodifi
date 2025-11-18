<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Nodifi\Enum\Kinds;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePrimaryEntityRequest extends FormRequest
{
    public function rules()
    {
        return [
            ...Ruleset::business(),
            'entityType' => [
                new AcceptedEnum(Kinds\Business::class),
            ],
        ];
    }
}
