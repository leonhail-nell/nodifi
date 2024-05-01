<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Nodifi\Enum\Kinds\Business;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

class CreatePrimaryBorrowerRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            ...Ruleset::business(),
            'entityType' => [
                new AcceptedEnum(Business::class),
            ],
        ];
    }
}
