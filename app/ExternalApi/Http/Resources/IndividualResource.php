<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Resources;

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Salesforce\Data\ContactData;
use App\Values\AustralianPhoneNumber;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Individual contact resource for External API.
 *
 * Represents a person in the CRM system, either from CRM or Salesforce.
 *
 * @mixin \App\Models\Crm\Individual
 */
class IndividualResource extends JsonResource
{
    public static function fromSalesforceContact(ContactData $data): self
    {
        $individual = Individual::unguarded(fn () => Individual::make([
            'id' => $data->id,
            'owning_user_id' => (string) $data->ownerId,
            'owning_broker_group_id' => (string) $data->brokerGroupId,
            'first_name' => $data->firstName,
            'middle_name' => $data->middleName,
            'preferred_name' => null,
            'last_name' => $data->lastName,
            'display_name' => $data->displayName(),
            'phone' => $data->mobilePhone ? new AustralianPhoneNumber($data->mobilePhone) : null,
            'email' => $data->email,
            'is_sole_trader' => false,
            'created_at' => null,
            'updated_at' => null,
        ]));

        // Set broker group relationship for Salesforce contacts
        if ($data->brokerGroupId) {
            $individual->setRelation('owningBrokerGroup', Group::unguarded(fn () => Group::make([
                'id' => (string) $data->brokerGroupId,
                'name' => $data->brokerGroupName,
            ])));
        }

        return new self($individual);
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            /**
             * The unique identifier. Numeric for CRM, 18-character string for Salesforce.
             *
             * @example 12345
             */
            'id' => $this->id,

            /**
             * The user that owns this individual.
             */
            'owner' => OwnerResource::make($this->whenLoaded('owner')),

            /**
             * The broker group that owns this individual.
             */
            'brokerGroup' => BrokerGroupResource::make($this->whenLoaded('owningBrokerGroup')),

            /**
             * The individual's first (given) name.
             *
             * @example "John"
             */
            'firstName' => $this->first_name,

            /**
             * The individual's middle name.
             *
             * @example "William"
             */
            'middleName' => $this->middle_name,

            /**
             * The individual's preferred name or nickname.
             *
             * @example "Johnny"
             */
            'preferredName' => $this->preferred_name,

            /**
             * The individual's last (family) name.
             *
             * @example "Smith"
             */
            'lastName' => $this->last_name,

            /**
             * The individual's full display name.
             *
             * @example "John William Smith"
             */
            'displayName' => $this->display_name,

            /**
             * The individual's phone number in Australian format.
             *
             * @example "0412345678"
             */
            'phone' => $this->phone?->value(),

            /**
             * The individual's email address.
             *
             * @example "john.smith@example.com"
             */
            'email' => $this->email,

            /**
             * Whether the individual is registered as a sole trader business.
             *
             * @example false
             */
            'isSoleTrader' => $this->is_sole_trader,

            /**
             * ISO 8601 timestamp when the record was created. Null for Salesforce contacts.
             *
             * @example "2024-01-15T10:30:00.000Z"
             *
             * @format date-time
             */
            'createdAt' => $this->created_at?->toISOString(),

            /**
             * ISO 8601 timestamp when the record was last updated. Null for Salesforce contacts.
             *
             * @example "2024-01-15T10:30:00.000Z"
             *
             * @format date-time
             */
            'updatedAt' => $this->updated_at?->toISOString(),
        ];
    }
}
