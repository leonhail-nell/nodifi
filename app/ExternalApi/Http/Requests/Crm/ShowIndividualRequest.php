<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Requests\Crm;

use App\Enums\Crm;
use App\ExternalApi\Http\Requests\ClientTokenRequest;

class ShowIndividualRequest extends ClientTokenRequest
{
    public function authorize(): bool
    {
        // Authorization is handled by the IndividualFetcher implementation
        // Each fetcher knows how to authorize access for its CRM type
        return true;
    }

    /**
     * Get the "after" validation callables for the request.
     *
     * @return array<callable>
     */
    public function after(): array
    {
        return [
            function ($validator) {
                if (! in_array($this->group()->crm, [Crm::NewCRM, Crm::NodifiCRM], true)) {
                    $validator->errors()->add(
                        'group',
                        "Individual retrieval is not available on this endpoint for your group's CRM."
                    );
                }
            },
        ];
    }
}
