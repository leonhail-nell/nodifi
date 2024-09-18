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
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Spatie\WebhookClient\Jobs\ProcessWebhookJob;

class BrokerWebsiteGravityFormWebhook extends ProcessWebhookJob
{
    public function handle(CreateLead $createLead): void
    {
        $validator = Validator::make($data = $this->webhookCall->payload ?? [], [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'phone' => ['required', new MobilePhone()],
            'postcode' => 'required',
            'amount' => 'required|numeric',
            'group_id' => ['required', Rule::exists(Group::class, 'id'), 'numeric'],
            'user_id' => [Rule::exists(User::class, 'id'), 'numeric'],
            'business_purposes' => ['boolean'],
            'notes' => ['string'],
        ]);

        throw_if($validator->fails());

        $leadData = new LeadData(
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
                postcode: $data['postcode'],
            ),
            form: Form::brokerWebsite(),
            groupId: (int) $data['group_id'],
            forBusinessUse: $data['business_purposes'] ?? false,
            notes: $data['notes'] ?? '',
            ownerId: $data['user_id'] ?? null
        );

        $createLead($leadData);
    }
}
