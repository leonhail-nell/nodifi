<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Requests;

use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasPagination;
use App\OpenApi\Concerns\ResolvesOpenApiParameters;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class GetOwnedReferralHubAgreementsRequest extends FormRequest implements HasOpenApiSchema, HasPagination
{
    use Paginatable;
    use ResolvesOpenApiParameters;
}
