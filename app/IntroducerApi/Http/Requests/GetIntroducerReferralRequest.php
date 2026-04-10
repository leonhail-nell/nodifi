<?php

declare(strict_types=1);

namespace App\IntroducerApi\Http\Requests;

use App\Http\Requests\Api\Integrations\ClientGroupFormRequest;
use Illuminate\Support\Facades\Gate;

final class GetIntroducerReferralRequest extends ClientGroupFormRequest
{
    public function authorize(): bool
    {
        parent::authorize();

        Gate::forUser($this->referrer())
            ->authorize('view', $this->route('referral'));

        return true;
    }
}
