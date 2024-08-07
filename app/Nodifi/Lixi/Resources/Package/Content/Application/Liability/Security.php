<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\SecurityPriority;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\SecurityAgreement;

class Security extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $mortgageNumber;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Security\MortgagorDetails[]|null */
    public ?array $mortgagorDetails;

    public ?SecurityPriority $priority;

    /** @var float|int|null */
    public $priorityAmount;

    public ?YesNo $requiresOriginalMortgageDocument;

    public ?SecurityAgreement $securityAgreement;

    public ?YesNo $signedDocumentsRequired;

    public ?string $x_Security;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'priority' => SecurityPriority::tryFrom(data_get($parameters, 'priority')),
            'requiresOriginalMortgageDocument' => YesNo::tryFrom(data_get($parameters, 'requiresOriginalMortgageDocument')),
            'signedDocumentsRequired' => YesNo::tryFrom(data_get($parameters, 'signedDocumentsRequired')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Security',
        ];
    }
}
