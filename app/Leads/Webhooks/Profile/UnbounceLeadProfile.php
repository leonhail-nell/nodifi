<?php

declare(strict_types=1);

namespace App\Leads\Webhooks\Profile;

use App\Enums\AuState;
use App\Models\Application\Group;
use App\Rules\MobilePhone;
use App\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Spatie\WebhookClient\WebhookProfile\WebhookProfile;

class UnbounceLeadProfile implements WebhookProfile
{
    /**
     * Determine if the webhook should be processed.
     *
     * @throws HttpResponseException
     */
    public function shouldProcess(Request $request): bool
    {
        $payload = $request->all();

        if ($request->has('data_json')) {
            // Converts the JSON data to an align with the request array structure
            // This is as the json expected has a nested array structure
            $payload = collect(json_decode($request->input('data_json') ?? [], true))
                ->map(fn ($i) => Arr::first($i))
                ->toArray();
        }

        Validator::make($payload, [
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
            'state' => [
                'required',
                Rule::enum(AuState::class),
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
            ],
        ])->validate();

        return true;
    }
}
