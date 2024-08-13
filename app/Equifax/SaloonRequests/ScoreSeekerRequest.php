<?php

declare(strict_types=1);

namespace App\Equifax\SaloonRequests;

use App\Equifax\Data\ScoreSeeker\Responses\ScorecardData;
use App\Equifax\Data\ScoreSeeker\ScoreSeekerData;
use App\Equifax\Exceptions\EquifaxClientException;
use Saloon\Contracts\Response as SaloonResponse;

class ScoreSeekerRequest extends EquifaxSoapRequest
{
    public const NS_ENVELOPE = 'http://schemas.xmlsoap.org/soap/envelope/';

    public const NS_INTEGRATION = 'http://vedaxml.com/soap/header/v-header-v1-10.xsd';

    public const NS_SCOR = 'http://vedaxml.com/vxml2/score-seeker-v1-0.xsd';

    public function __construct(
        public ScoreSeekerData $request,
        bool $isInternalUser = false,
    ) {
        parent::__construct($isInternalUser);
    }

    public function resolveEndpoint(): string
    {
        return '/soap11/score-seeker-v1-0';
    }

    public function defaultData(): array
    {
        return $this->request->toArray();
    }

    public function soapAction(): string
    {
        return 'http://vedaxml.com/score-seeker/EnquiryRequest';
    }

    public function soapTo(): string
    {
        return 'https://vedaxml.corp.dmz/sys2/soap11/score-seeker-v1-0';
    }

    public function headerAttributes(): array
    {
        return [
            'xmlns:soapenv' => static::NS_ENVELOPE,
            'xmlns:vh' => static::NS_INTEGRATION,
            'xmlns:scor' => static::NS_SCOR,
        ];
    }

    public function hasRequestFailed(SaloonResponse $response): ?bool
    {
        try {
            ScorecardData::from($response->body());
        } catch (EquifaxClientException $e) {
            return true;
        }

        return false;
    }

    public function createDtoFromResponse(SaloonResponse $response): mixed
    {
        return ScorecardData::from($response->body());
    }
}
