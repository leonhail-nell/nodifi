<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Requests\Applications;

use App\ExternalApi\Http\Requests\ClientTokenRequest;
use App\Models\Application\Application;
use Illuminate\Container\Attributes\RouteParameter;

class ShowApplicationRequest extends ClientTokenRequest
{
    public function authorize(
        #[RouteParameter('application')] Application $application,
    ): bool {
        return $this->user()?->can('view', $application) ?: false;
    }
}
