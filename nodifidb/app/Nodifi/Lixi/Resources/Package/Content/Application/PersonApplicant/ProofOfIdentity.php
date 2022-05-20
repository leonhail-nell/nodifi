<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AuState;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\DocumentCategory;
use App\Nodifi\Lixi\Enum\DocumentType;
use App\Nodifi\Lixi\Enum\MmMonth;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProofOfIdentity\MedicareCard;
use DateTimeImmutable;

class ProofOfIdentity extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?AuState $australianStateOfIssue;

    public ?string $cardNumber;

    public ?YesNo $certifiedCopy;

    public ?CountryCode $countryOfIssue;

    public ?DateTimeImmutable $dateDocumentVerified;

    public ?DateTimeImmutable $dateOfIssue;

    public ?YesNo $DOBVerified;

    public ?DocumentCategory $documentCategory;

    public ?string $documentNumber;

    public ?DocumentType $documentType;

    public ?DateTimeImmutable $expiryDate;

    public ?MmMonth $expiryMonth;

    public ?string $expiryYear;

    public ?YesNo $isPreviousNameIdentification;

    public ?string $issuingOrganisation;

    public ?MedicareCard $medicareCard;

    public ?string $middleNameOnDocument;

    public ?string $nameOnDocument;

    public ?YesNo $nameVerified;

    public ?YesNo $original;

    public ?string $otherDescription;

    public ?YesNo $photographVerified;

    public ?string $placeOfIssue;

    public ?YesNo $residentialAddressVerified;

    public ?YesNo $signatureVerified;

    public ?string $x_AddressOnDocument;

    public ?string $x_LocationDocumentVerified;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'DOBVerified' => YesNo::tryFrom(data_get($parameters, 'DOBVerified')),
            'australianStateOfIssue' => AuState::tryFrom(data_get($parameters, 'australianStateOfIssue')),
            'certifiedCopy' => YesNo::tryFrom(data_get($parameters, 'certifiedCopy')),
            'countryOfIssue' => CountryCode::tryFrom(data_get($parameters, 'countryOfIssue')),
            'dateDocumentVerified' => $this->parseDate(data_get($parameters, 'dateDocumentVerified')),
            'dateOfIssue' => $this->parseDate(data_get($parameters, 'dateOfIssue')),
            'documentCategory' => DocumentCategory::tryFrom(data_get($parameters, 'documentCategory')),
            'documentType' => DocumentType::tryFrom(data_get($parameters, 'documentType')),
            'expiryDate' => $this->parseDate(data_get($parameters, 'expiryDate')),
            'expiryMonth' => MmMonth::tryFrom(data_get($parameters, 'expiryMonth')),
            'isPreviousNameIdentification' => YesNo::tryFrom(data_get($parameters, 'isPreviousNameIdentification')),
            'nameVerified' => YesNo::tryFrom(data_get($parameters, 'nameVerified')),
            'original' => YesNo::tryFrom(data_get($parameters, 'original')),
            'photographVerified' => YesNo::tryFrom(data_get($parameters, 'photographVerified')),
            'residentialAddressVerified' => YesNo::tryFrom(data_get($parameters, 'residentialAddressVerified')),
            'signatureVerified' => YesNo::tryFrom(data_get($parameters, 'signatureVerified')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_AddressOnDocument',
            'x_LocationDocumentVerified',
        ];
    }
}
