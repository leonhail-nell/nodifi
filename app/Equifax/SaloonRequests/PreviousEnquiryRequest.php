<?php

declare(strict_types=1);

namespace App\Equifax\SaloonRequests;

use App\Equifax\Data\PreviousEnquiry\Responses\PreviousEnquiryResponse;
use Illuminate\Contracts\Support\Arrayable;
use Saloon\Http\Response as SaloonResponse;

class PreviousEnquiryRequest extends EquifaxSoapRequest
{
    public const NS_ENVELOPE = 'http://schemas.xmlsoap.org/soap/envelope/';

    public const NS_INTEGRATION = 'http://vedaxml.com/soap/header/v-header-v1-9.xsd';

    public const NS_PREV = 'http://vedaxml.com/vxml2/previous-enquiry-v1-0.xsd';

    public function __construct(
        public Arrayable $request,
        bool $isInternalUser = false,
    ) {
        parent::__construct($isInternalUser);
    }

    public function resolveEndpoint(): string
    {
        return '/sys2/previous-enquiry-v1';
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
        return filled($response->xmlReader()->element('faultstring')->first());
    }

    public function createDtoFromResponse(SaloonResponse $response): mixed
    {
        return PreviousEnquiryResponse::from($response->body());
    }
}
