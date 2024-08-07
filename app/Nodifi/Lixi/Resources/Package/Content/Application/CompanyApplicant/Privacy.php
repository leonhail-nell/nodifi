<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Privacy extends LixiDataTransferObject
{
    public ?YesNo $allowCreditCheck;

    public ?YesNo $creditAuthoritySigned;

    public ?YesNo $privacyActConsentSigned;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'allowCreditCheck' => YesNo::tryFrom(data_get($parameters, 'allowCreditCheck')),
            'creditAuthoritySigned' => YesNo::tryFrom(data_get($parameters, 'creditAuthoritySigned')),
            'privacyActConsentSigned' => YesNo::tryFrom(data_get($parameters, 'privacyActConsentSigned')),
        ]));
    }
}
