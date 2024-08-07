<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\PartnerType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Partner extends LixiDataTransferObject
{
    use Sequenced;

    public ?PartnerType $partnerType;

    /** @var float|int|null */
    public $percentOwned;

    public ?string $x_Partner;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'partnerType' => PartnerType::tryFrom(data_get($parameters, 'partnerType')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Partner',
        ];
    }
}
