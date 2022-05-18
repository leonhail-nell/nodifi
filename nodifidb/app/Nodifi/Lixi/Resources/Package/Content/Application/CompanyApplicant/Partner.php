<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\PartnerType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Partner extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Partner;

    /** @var float|int|null */
    public $percentOwned;

    public ?PartnerType $partnerType;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'partnerType' => PartnerType::tryFrom(data_get($parameters, 'partnerType')),
        ]));
    }
}
