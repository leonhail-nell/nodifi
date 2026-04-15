<?php

declare(strict_types=1);

namespace App\Leads\Webhooks\Profile;

use App\Models\Application\Group;
use App\Rules\MobilePhone;
use App\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\WebhookClient\WebhookProfile\WebhookProfile;

class GravityLeadProfile implements WebhookProfile
{
    /**
     * Determine if the webhook should be processed.
     *
     * @throws HttpResponseException
     */
    public function shouldProcess(Request $request): bool
    {
        $request->validate([
            'first_name' => [
                'required',
                'string',
            ],
            'last_name' => [
                'required',
                'string',
            ],
            'email' => [
                'required',
                'email',
            ],
            'phone' => [
                'required',
                new MobilePhone(),
            ],
            'postcode' => [
                'nullable',
                'numeric',
                'digits:4',
            ],
            'amount' => [
                'required',
                'numeric',
            ],
            'group_id' => [
                'required',
                Rule::exists(Group::class, 'id'),
            ],
            'user_id' => [
                Rule::exists(User::class, 'id'),
            ],
            'notes' => [
                'string',
            ],
            'business_purposes' => [
                'boolean',
                'nullable',
            ],
        ]);

        return true;
    }
}
