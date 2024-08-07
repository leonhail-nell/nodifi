<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Privacy extends LixiDataTransferObject
{
    use ParsesDates;

    public ?YesNo $allowApplicationStatusUpdates;

    public ?YesNo $allowCreditBureauIdentityCheck;

    public ?YesNo $allowCreditCheck;

    public ?YesNo $allowDirectMarketing;

    public ?YesNo $allowElectronicIdentityCheck;

    public ?YesNo $allowTelemarketing;

    public ?YesNo $allowThirdPartyDisclosure;

    public ?YesNo $creditAuthoritySigned;

    public ?CarbonInterface $dateSigned;

    public ?YesNo $freezeOnCreditReport;

    public ?YesNo $privacyActConsentSigned;

    public ?YesNo $shareCreditContractWithGuarantors;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'allowApplicationStatusUpdates' => YesNo::tryFrom(data_get($parameters, 'allowApplicationStatusUpdates')),
            'allowCreditBureauIdentityCheck' => YesNo::tryFrom(data_get($parameters, 'allowCreditBureauIdentityCheck')),
            'allowCreditCheck' => YesNo::tryFrom(data_get($parameters, 'allowCreditCheck')),
            'allowDirectMarketing' => YesNo::tryFrom(data_get($parameters, 'allowDirectMarketing')),
            'allowElectronicIdentityCheck' => YesNo::tryFrom(data_get($parameters, 'allowElectronicIdentityCheck')),
            'allowTelemarketing' => YesNo::tryFrom(data_get($parameters, 'allowTelemarketing')),
            'allowThirdPartyDisclosure' => YesNo::tryFrom(data_get($parameters, 'allowThirdPartyDisclosure')),
            'creditAuthoritySigned' => YesNo::tryFrom(data_get($parameters, 'creditAuthoritySigned')),
            'dateSigned' => $this->parseDate(data_get($parameters, 'dateSigned')),
            'freezeOnCreditReport' => YesNo::tryFrom(data_get($parameters, 'freezeOnCreditReport')),
            'privacyActConsentSigned' => YesNo::tryFrom(data_get($parameters, 'privacyActConsentSigned')),
            'shareCreditContractWithGuarantors' => YesNo::tryFrom(data_get($parameters, 'shareCreditContractWithGuarantors')),
        ]));
    }
}
