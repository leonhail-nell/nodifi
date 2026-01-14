<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Requests\Applications;

use App\ExternalApi\Http\Requests\ClientTokenRequest;
use App\Models\Application\Lead;
use Illuminate\Container\Attributes\RouteParameter;

class ShowLeadRequest extends ClientTokenRequest
{
    public function authorize(
        #[RouteParameter('lead')] Lead $lead,
    ): bool {
        return $this->user()?->can('view', $lead) ?: false;
    }
}
