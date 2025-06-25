<?php

declare(strict_types=1);

namespace App\Equifax\SaloonRequests;

use App\Equifax\Data\EquifaxApply\Responses\EquifaxApplyData as EquifaxApplyDataResponse;
use Illuminate\Contracts\Support\Arrayable;
use Saloon\Http\Response as SaloonResponse;

class EquifaxApplyRequest extends EquifaxSoapRequest
{
    public const NS_ENVELOPE = 'http://schemas.xmlsoap.org/soap/envelope/';

    public const NS_INTEGRATION = 'http://vedaxml.com/soap/header/v-header-v1-10.xsd';

    public const NS_APPLY = 'http://vedaxml.com/vxml2/vedascore-apply-v2-0.xsd';

    public function __construct(
        public Arrayable $requestBody,
        bool $isInternalUser = false,
    ) {
        parent::__construct($isInternalUser);
    }

    public function resolveEndpoint(): string
    {
        return '/sys2/soap11/vedascore-apply-v2-0';
    }

    public function defaultData(): array
    {
        return $this->requestBody->toArray();
    }

    public function soapAction(): string
    {
        return 'http://vedaxml.com/vedascore-apply/EnquiryRequest';
    }

    public function soapTo(): string
    {
        return 'https://vedaxml.corp.dmz/sys2/soap11/vedascore-apply-2-0';
    }

    public function headerAttributes(): array
    {
        return [
            'xmlns:soapenv' => static::NS_ENVELOPE,
            'xmlns:vh' => static::NS_INTEGRATION,
            'xmlns:ved' => static::NS_APPLY,
        ];
    }

    public function hasRequestFailed(SaloonResponse $response): ?bool
    {
        $xmlReader = $response->xmlReader();
        $xmlReader->removeNamespaces();

        return filled($xmlReader->element('faultstring')->first())
            || filled($xmlReader->element('file-ban-report')->first())
            || filled($xmlReader->element('errors')->first());
    }

    public function createDtoFromResponse(SaloonResponse $response): mixed
    {
        return EquifaxApplyDataResponse::from($response->body());
    }
}
