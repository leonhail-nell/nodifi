<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AuState;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\DocumentCategory;
use App\Nodifi\Lixi\Enum\DocumentType;
use App\Nodifi\Lixi\Enum\MmMonth;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProofOfIdentity\MedicareCard;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class ProofOfIdentity extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public const AUSTRALIAN_DRIVERS_LICENCE = 'Drivers Licence Australia';

    public const AUSTRALIAN_PASSPORT = 'Passport Australia';

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProofOfIdentity\Attachment[]|null */
    public ?array $attachment;

    public ?AuState $australianStateOfIssue;

    public ?string $cardNumber;

    public ?YesNo $certifiedCopy;

    public ?CountryCode $countryOfIssue;

    public ?CarbonInterface $dateDocumentVerified;

    public ?CarbonInterface $dateOfIssue;

    public ?YesNo $DOBVerified;

    public ?DocumentCategory $documentCategory;

    public ?string $documentNumber;

    public ?DocumentType $documentType;

    public ?CarbonInterface $expiryDate;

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

    public function toNodifi(): array
    {
        return collect()
            ->when($this->isAustralianDriversLicence(), fn (Collection $collection) => $collection->merge($this->australianDriversLicence()))
            ->when($this->isPassport(), fn (Collection $collection) => $collection->merge($this->passport()))
            ->when($this->isMedicare(), fn (Collection $collection) => $collection->merge($this->medicareCard()))
            ->toArray();
    }

    public function isAustralianDriversLicence(): bool
    {
        return $this->documentType->isAustralianDriversLicence()
            || ($this->documentType->isOther() && $this->otherDescription === static::AUSTRALIAN_DRIVERS_LICENCE);
    }

    public function isPassport(): bool
    {
        if ($this->documentType->isAustralianPassport()) {
            return true;
        }

        if ($this->documentType->isOther() && $this->otherDescription === static::AUSTRALIAN_PASSPORT) {
            return true;
        }

        return false;
    }

    public function isMedicare(): bool
    {
        return $this->documentType?->equals(DocumentType::medicareCard()) ?: false;
    }

    public function stateOfIssue(): ?AuState
    {
        if ($this->australianStateOfIssue) {
            return $this->australianStateOfIssue;
        }

        return AuState::tryFrom($this->placeOfIssue);
    }

    public function references(): array
    {
        return [
            'x_AddressOnDocument',
            'x_LocationDocumentVerified',
        ];
    }

    private function australianDriversLicence(): array
    {
        return [
            'drivers_licence_number' => $this->documentNumber,
            'drivers_licence_state' => $this->stateOfIssue()?->toNodifi() ?: $this->placeOfIssue ?: null,
            'drivers_licence_card_number' => null,
            'drivers_licence_expiry' => $this->expiryDate?->toDateString(),
        ];
    }

    private function passport(): array
    {
        return [
            'passport_number' => $this->documentNumber,
            'passport_expiry' => $this->expiryDate?->toDateString(),
            'passport_issue_date' => $this->dateOfIssue?->toDateString(),
            'passport_country_of_issue' => $this->countryOfIssue?->toNodifi(),
        ];
    }

    private function medicareCard(): array
    {
        return [
            'medicare_number' => trim(vsprintf('%s %s', [
                $this->documentNumber,
                $this->medicareCard?->individualReferenceNumber,
            ])),
            'medicare_expiry' => $this->expiryDate?->toDateString(),
        ];
    }
}
