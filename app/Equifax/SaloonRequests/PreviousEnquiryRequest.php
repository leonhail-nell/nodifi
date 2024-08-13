<?php

declare(strict_types=1);

namespace App\Equifax\SaloonRequests;

use App\Equifax\Data\PreviousEnquiry\PreviousEnquiryData;
use App\Equifax\Data\PreviousEnquiry\Responses\PreviousEnquiryResponse;
use App\Equifax\Exceptions\EquifaxClientException;
use Saloon\Contracts\Response as SaloonResponse;

class PreviousEnquiryRequest extends EquifaxSoapRequest
{
    public const NS_ENVELOPE = 'http://schemas.xmlsoap.org/soap/envelope/';

    public const NS_INTEGRATION = 'http://vedaxml.com/soap/header/v-header-v1-9.xsd';

    public const NS_PREV = 'http://vedaxml.com/vxml2/previous-enquiry-v1-0.xsd';

    public function __construct(
        public PreviousEnquiryData $request,
        bool $isInternalUser = false,
    ) {
        parent::__construct($isInternalUser);
    }

    public function resolveEndpoint(): string
    {
        return '/previous-enquiry-v1';
    }

    public function defaultData(): array
    {
        return $this->request->toArray();
    }

    public function soapAction(): string
    {
        return 'http://vedaxml.com/previousEnquiry/ServiceRequest';
    }

    public function soapTo(): string
    {
        return 'http://vedaxml.com/previousEnquiry/ServiceRequest';
    }

    public function headerAttributes(): array
    {
        return [
            'xmlns:soapenv' => static::NS_ENVELOPE,
            'xmlns:vh' => static::NS_INTEGRATION,
            'xmlns:prev' => static::NS_PREV,
        ];
    }

    public function hasRequestFailed(SaloonResponse $response): ?bool
    {
        try {
            PreviousEnquiryResponse::from($response->body());
        } catch (EquifaxClientException $e) {
            return true;
        }

        return false;
    }

    public function createDtoFromResponse(SaloonResponse $response): mixed
    {
        return PreviousEnquiryResponse::from($response->body());
    }
}
