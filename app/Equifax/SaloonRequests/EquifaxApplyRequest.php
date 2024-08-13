<?php

declare(strict_types=1);

namespace App\Equifax\SaloonRequests;

use App\Equifax\Data\EquifaxApply\EquifaxApplyData;
use App\Equifax\Data\EquifaxApply\Responses\EquifaxApplyData as EquifaxApplyDataResponse;
use App\Equifax\Exceptions\EquifaxClientException;
use Saloon\Contracts\Response as SaloonResponse;

class EquifaxApplyRequest extends EquifaxSoapRequest
{
    public const NS_ENVELOPE = 'http://schemas.xmlsoap.org/soap/envelope/';

    public const NS_INTEGRATION = 'http://vedaxml.com/soap/header/v-header-v1-10.xsd';

    public const NS_APPLY = 'http://vedaxml.com/vxml2/vedascore-apply-v2-0.xsd';

    public function __construct(
        public EquifaxApplyData $request,
        bool $isInternalUser = false,
    ) {
        parent::__construct($isInternalUser);
    }

    public function resolveEndpoint(): string
    {
        return '/soap11/vedascore-apply-v2-0';
    }

    public function defaultData(): array
    {
        return $this->request->toArray();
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
        try {
            EquifaxApplyDataResponse::from($response->body());
        } catch (EquifaxClientException $e) {
            return true;
        }

        return false;
    }

    public function createDtoFromResponse(SaloonResponse $response): mixed
    {
        return EquifaxApplyDataResponse::from($response->body());
    }
}
