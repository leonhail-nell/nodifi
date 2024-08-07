<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class MarketingCampaign extends LixiDataTransferObject
{
    public ?YesNo $campaignEligible;

    public ?string $campaignID;

    public ?string $campaignNotes;

    public ?YesNo $campaignResponse;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'campaignEligible' => YesNo::tryFrom(data_get($parameters, 'campaignEligible')),
            'campaignResponse' => YesNo::tryFrom(data_get($parameters, 'campaignResponse')),
        ]));
    }
}
