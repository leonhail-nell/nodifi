<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Enum\Polar;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Privacy extends FlexibleDataTransferObject
{
    public ?Polar $allowCreditCheck;

    public ?Polar $creditAuthoritySigned;

    public ?Polar $privacyActConsentSigned;

    public ?Polar $shareCreditContractWithGuarantors;

    public ?Polar $allowApplicationStatusUpdates;

    public ?Polar $allowCreditBureauIdentityCheck;

    public ?Polar $allowElectronicIdentityCheck;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'allowCreditCheck' => Polar::tryFrom(data_get($parameters, 'allowCreditCheck')),
            'creditAuthoritySigned' => Polar::tryFrom(data_get($parameters, 'creditAuthoritySigned')),
            'privacyActConsentSigned' => Polar::tryFrom(data_get($parameters, 'privacyActConsentSigned')),
            'shareCreditContractWithGuarantors' => Polar::tryFrom(data_get($parameters, 'shareCreditContractWithGuarantors')),
            'allowApplicationStatusUpdates' => Polar::tryFrom(data_get($parameters, 'allowApplicationStatusUpdates')),
            'allowCreditBureauIdentityCheck' => Polar::tryFrom(data_get($parameters, 'allowCreditBureauIdentityCheck')),
            'allowElectronicIdentityCheck' => Polar::tryFrom(data_get($parameters, 'allowElectronicIdentityCheck')),
        ]));
    }
}
