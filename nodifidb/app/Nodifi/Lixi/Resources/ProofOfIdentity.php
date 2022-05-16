<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\AuState;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\DocumentType;
use App\Nodifi\Lixi\Resources\ProofOfIdentity\MedicareCard;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ProofOfIdentity extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?AuState $australianStateOfIssue;

    public ?CountryCode $countryOfIssue;

    public ?string $documentNumber;

    public ?DocumentType $documentType;

    public ?MedicareCard $medicareCard;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'australianStateOfIssue' => AuState::tryFrom(data_get($parameters, 'australianStateOfIssue')),
            'countryOfIssue' => CountryCode::tryFrom(data_get($parameters, 'countryOfIssue')),
            'documentType' => DocumentType::tryFrom(data_get($parameters, 'documentType')),
        ]));
    }
}
