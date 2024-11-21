<?php

declare(strict_types=1);

namespace App\Leads\Webhooks;

use App\Enums\AuState;
use App\Leads\Actions\CreateLead;
use App\Leads\Data\AddressData;
use App\Leads\Data\LeadData;
use App\Leads\Data\PersonData;
use App\Leads\Data\PurchaseData;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;
use Spatie\WebhookClient\Jobs\ProcessWebhookJob;

class LeadWebhook extends ProcessWebhookJob
{
    public function handle(CreateLead $createLead): void
    {
        $data = $this->webhookCall->payload;

        if (array_key_exists('data_json', $data ?? [])) {
            $data = collect(json_decode($data['data_json'], true))
                ->map(fn ($i) => Arr::first($i))
                ->toArray();
        }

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
                postcode: $this->getPostcode($data ?? []),
            ),
            form: Form::fromWebhookName($this->webhookCall->name),
            groupId: (int) $data['group_id'],
            forBusinessUse: (bool) ($data['business_purposes'] ?? false),
            notes: $data['notes'] ?? '',
            ownerId: filled($data['user_id'] ?? null) ? (int) $data['user_id'] : null,
        ));
    }

    private function getPostcode(array $data): ?string
    {
        return match (true) {
            array_key_exists('postcode', $data) => $data['postcode'],
            array_key_exists('state', $data) => AuState::tryFrom($data['state'])?->toPostcode() ?: null,
            default => null,
        };
    }
}
