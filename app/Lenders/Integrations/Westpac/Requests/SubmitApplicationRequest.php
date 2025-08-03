<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Requests;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Westpac\DataTransferObjects\ApplicationType;
use App\Lenders\Integrations\Westpac\Responses\SendApplicationRequestResponse;
use App\Models\Application\LenderSubmission;
use App\User;
use RuntimeException;

/**
 * @method \App\Lenders\Integrations\Westpac\Responses\SendApplicationRequestResponse dto()
 */
class SubmitApplicationRequest extends WestpacSoapRequest
{
    protected ?string $response = SendApplicationRequestResponse::class;

    protected Credentials $brokerCredentials;

    public function __construct(
        LenderSubmission $submission,
        ?User $submitAs,
    ) {
        parent::__construct($submission);

        $application = $submission->application
            ?: throw new RuntimeException('Lender submission is not attached to an application.');

        $this->brokerCredentials = Credentials::forApplication($application);

        $this->credentials = Credentials::forApplicationAsUser($application, $submitAs);
    }

    public static function forSubmission(LenderSubmission $submission, ?User $submitAs): self
    {
        return new self(
            submission: $submission,
            submitAs: $submitAs,
        );
    }

    public function resolveEndpoint(): string
    {
        return '/ptr/partner/vendor/westpac/equipfinprodsrvcelgbltyassmnt/v1';
    }

    public function defaultData(): array
    {
        $isSubmittingOnBehalf = ($this->credentials->clientId ?? '') !== ($this->brokerCredentials->clientId ?? '');

        return [
            'ns:SendApplicationRequest' => [
                'ns:request' => [
                    'ns:ClientId' => $this->credentials->clientId ?? '',
                    'ns:ClientPassword' => $this->credentials->clientPassword ?? '',
                    'ns:UserId' => $this->brokerCredentials->userId ?? '',
                    ...($isSubmittingOnBehalf ? ['ns:ApplicationOwnerId' => $this->brokerCredentials->userId ?? ''] : []),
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
