<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Resources;

use App\Enums\TrustType;
use App\ExternalApi\Enums\Business;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Salesforce\Data\AccountData;
use App\Values\AustralianPhoneNumber;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Organisation resource for External API.
 *
 * Represents an organisation in the CRM system, either from CRM or Salesforce.
 *
 * @mixin Organisation
 */
class OrganisationResource extends JsonResource
{
    /**
     * Create a resource from Salesforce Account data.
     * Used for NodifiCRM integrations.
     */
    public static function fromSalesforceAccount(AccountData $data): self
    {
        $organisation = Organisation::unguarded(fn () => Organisation::make([
            'id' => $data->id,
            'owning_broker_group_id' => (string) $data->brokerGroupId,
            'kind_id' => $data->entityType,
            'legal_name' => $data->name,
            'business_name' => $data->companyName,
            'abn' => $data->abn,
            'acn' => $data->acn,
            'phone' => $data->phone ? new AustralianPhoneNumber($data->phone) : null,
            'created_at' => null,
            'updated_at' => null,
        ]));

        // Set broker group relationship for Salesforce accounts
        if ($data->brokerGroupId) {
            $organisation->setRelation('owningBrokerGroup', Group::unguarded(fn () => Group::make([
                'id' => (string) $data->brokerGroupId,
                'name' => $data->brokerGroupName,
            ])));
        }

        return new self($organisation);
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
             * @example "12345"
             */
            'id' => $this->id,

            /**
             * The user that owns this organisation.
             */
            'owner' => OwnerResource::make($this->whenLoaded('owner')),

            /**
             * The broker group that owns this organisation.
             */
            'brokerGroup' => BrokerGroupResource::make($this->whenLoaded('owningBrokerGroup')),

            /**
             * The organisation's entity type.
             *
             * @var Business
             */
            'entityType' => $this->organisation_type->label,

            /**
             * The type of trust (if entityType is Trust).
             *
             * @var TrustType
             */
            'trustType' => $this->trust_type?->value,

            /**
             * Australian Business Number (ABN).
             *
             * @example "12345678901"
             */
            'abn' => $this->abn,

            /**
             * Australian Company Number (ACN).
             *
             * @example "123456789"
             */
            'acn' => $this->acn,

            /**
             * The organisation's legal name.
             *
             * @example "Example Pty Ltd"
             */
            'legalName' => $this->legal_name,

            /**
             * The organisation's trading or business name.
             *
             * @example "Example Business"
             */
            'businessName' => $this->business_name,

            /**
             * The organisation's display name (legal name or business name).
             *
             * @example "Example Pty Ltd"
             */
            'displayName' => $this->display_name,

            /**
             * The organisation's phone number in Australian format.
             *
             * @example "0412345678"
             */
            'phone' => $this->phone?->value(),

            /**
             * ISO 8601 timestamp when the record was created. Null for Salesforce accounts.
             *
             * @example "2024-01-15T10:30:00.000Z"
             *
             * @format date-time
             */
            'createdAt' => $this->created_at?->toISOString(),

            /**
             * ISO 8601 timestamp when the record was last updated. Null for Salesforce accounts.
             *
             * @example "2024-01-15T10:30:00.000Z"
             *
             * @format date-time
             */
            'updatedAt' => $this->updated_at?->toISOString(),
        ];
    }
}
