<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Requests;

use App\Lenders\Integrations\Westpac\DataTransferObjects\ApplicationType;
use App\Lenders\Integrations\Westpac\Responses\SendApplicationRequestResponse;

/**
 * @method \App\Lenders\Integrations\Westpac\Responses\SendApplicationRequestResponse dto()
 */
class SubmitApplicationRequest extends WestpacSoapRequest
{
    protected ?string $response = SendApplicationRequestResponse::class;

    public function resolveEndpoint(): string
    {
        return '/ptr/partner/vendor/westpac/equipfinprodsrvcelgbltyassmnt/v1';
    }

    public function defaultData(): array
    {
        return [
            'ns:SendApplicationRequest' => [
                'ns:request' => [
                    'ns:ClientId' => $this->credentials->clientId,
                    'ns:ClientPassword' => $this->credentials->clientPassword,
                    'ns:UserId' => $this->credentials->userId,
                    'ns:ApplicationXml' => ApplicationType::fromApplication($this->application)->toXml(),
                    'ns:Source' => 'NOD',
                ],
            ],
        ];
    }

    public function soapAction(): string
    {
        return 'http://ef.infinitive.com.au/pub/integrationservice/2012/06/IntegrationService/SendApplicationRequest';
    }
}
