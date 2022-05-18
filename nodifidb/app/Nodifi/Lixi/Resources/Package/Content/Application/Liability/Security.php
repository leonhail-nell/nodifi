<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\SecurityPriority;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Types\SecurityAgreement;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Security extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Security;

    /** @var float|int|null */
    public $priorityAmount;

    public ?SecurityAgreement $securityAgreement;

    public ?SecurityPriority $priority;

    public ?YesNo $requiresOriginalMortgageDocument;

    public ?YesNo $signedDocumentsRequired;

    public ?string $mortgageNumber;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Security\MortgagorDetails[]|null */
    public ?array $mortgagorDetails;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'priority' => SecurityPriority::tryFrom(data_get($parameters, 'priority')),
            'requiresOriginalMortgageDocument' => YesNo::tryFrom(data_get($parameters, 'requiresOriginalMortgageDocument')),
            'signedDocumentsRequired' => YesNo::tryFrom(data_get($parameters, 'signedDocumentsRequired')),
        ]));
    }
}
