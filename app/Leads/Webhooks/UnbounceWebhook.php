<?php

declare(strict_types=1);

namespace App\Leads\Webhooks;

use App\Leads\Actions\CreateLead;
use App\Leads\Data\AddressData;
use App\Leads\Data\LeadData;
use App\Leads\Data\PersonData;
use App\Leads\Data\PurchaseData;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Money\Money;
use App\Rules\MobilePhone;
use App\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\WebhookClient\Jobs\ProcessWebhookJob;

class UnbounceWebhook extends ProcessWebhookJob
{
    public function handle(CreateLead $createLead): void
    {
        $data = collect(json_decode($this->webhookCall->payload['data_json'], true) ?? [])->map(fn ($i) => Arr::first($i))->toArray();

        $validator = Validator::make($data, [
            'first_name' => ['required'],
            'last_name' => ['required'],
            'email' => ['required', 'email'],
            'phone' => ['required', new MobilePhone()],
            'state' => ['required'],
            'amount' => ['required', 'numeric'],
            'group_id' => ['required', Rule::exists(Group::class, 'id')],
            'user_id' => [Rule::exists(User::class, 'id')],
            'notes' => ['string'],
            'business_purposes' => ['boolean'],
        ]);

        try {
            $data = $validator->validated();
        } catch (ValidationException $e) {
            Log::error('Failed to process Unbounce Lead -'.$e->getMessage(), ['payload' => $this->webhookCall->payload]);

            return;
        }

        $postcode = match ($data['state']) {
            'SA' => '5000',
            'WA' => '6000',
            'VIC' => '3000',
            'TAS' => '7000',
            'NSW' => '2000',
            'QLD' => '4000',
            'NT' => '0800',
            'ACT' => '2600',
            default => null
        };

        $createLead(new LeadData(
            person: new PersonData(
                firstName: $data['first_name'],
                lastName: $data['last_name'],
                mobile: $data['phone'],
                email: $data['email']
            ),
            purchase: new PurchaseData(
                amount: Money::make($data['amount']),
            ),
            address: new AddressData(
                postcode: $postcode,
            ),
            form: Form::unbounce(),
            groupId: (int) $data['group_id'],
            forBusinessUse: (bool) $data['business_purposes'],
            notes: $data['notes'] ?? '',
            ownerId: $data['user_id'] ?? null,
        ));
    }
}
