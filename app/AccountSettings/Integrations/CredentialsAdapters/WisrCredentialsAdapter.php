<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\CredentialsAdapters;

use App\AccountSettings\Integrations\Contracts\AdaptsCredentials;
use App\AccountSettings\Integrations\Data\Responses\FieldData;
use App\AccountSettings\Integrations\Enums\FieldType;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Wisr\Actions\GetPartners;
use App\Lenders\Integrations\Wisr\Credentials\Wisr;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

final readonly class WisrCredentialsAdapter implements AdaptsCredentials
{
    public function __construct(
        private GetPartners $getPartners,
    ) {}

    public function toFields(ConnectorType $connectorType, ?Connector $connector = null): array
    {
        return [
            new FieldData(
                type: FieldType::Email,
                label: 'Email',
                name: 'email',
                value: $connector->settings->accreditedEmail ?? '',
            ),
        ];
    }

    public function toCredentials(ConnectorType $connectorType, array $payload): Credentials
    {
        Validator::validate($payload, [
            'email' => [
                'required',
                'email',
            ],
        ]);

        $partners = $this->getPartners->__invoke($payload['email']);

        throw_unless(
            $partner = $partners->first(),
            ValidationException::withMessages([
                'credentials' => 'A Wisr partner is not associated with this email.',
            ])
        );

        return Wisr::make([
            'partner-id' => $partner->partnerId,
            'partner-company-id' => $partner->partnerCompanyId,
            'accredited-email' => $payload['email'] ?? '',
        ]);
    }
}
