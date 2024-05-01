<?php

declare(strict_types=1);

namespace App\ApplicationForms\Businesses\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBusinessRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return Ruleset::business();
    }
}
