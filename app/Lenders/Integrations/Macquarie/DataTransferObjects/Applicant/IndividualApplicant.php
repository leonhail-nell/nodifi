<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\Enum\AuResidencyStatus;
use App\Lenders\Integrations\Macquarie\Enum\LicenceType;
use App\Lenders\Integrations\Macquarie\Enum\ResidentialStatus;
use App\Lenders\Integrations\Macquarie\Enum\State;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Spatie\DataTransferObject\DataTransferObject;

abstract class IndividualApplicant extends DataTransferObject
{
    public string $title;

    public string $firstName;

    public ?string $middleName;

    public ?string $otherName;

    public string $surname;

    public CarbonInterface $dateOfBirth;

    public string $email;

    public string $licenceNumber;

    public LicenceType $licenceType;

    public string $licenceCardNumber;

    public State $licenceState;

    public Stringable $mobile;

    // public Stringable $telephone;

    public ?Stringable $workPhone;

    public ResidentialStatus $residentialStatus;

    public ?string $landlordName;

    public ?Stringable $landlordPhone;

    public AuResidencyStatus $auResidencyStatus;

    public YesNo $guarantorFlag;

    public FinancialStatement $financialStatement;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'dateOfBirth' => Date::parse($parameters['dateOfBirth']),
            'landlordPhone' => Str::of($parameters['landlordPhone'])->toMobileNumber(),
            'mobile' => Str::of($parameters['mobile'])->toMobileNumber(),
            'auResidencyStatus' => AuResidencyStatus::from($parameters['auResidencyStatus']),
            // 'telephone' => Str::of($parameters['telephone'])->toAustralianPhoneNumber(),
            'workPhone' => Str::of($parameters['workPhone'])->toAustralianPhoneNumber(),
            'licenceState' => State::from($parameters['licenceState']),
            'guarantorFlag' => YesNo::from($parameters['guarantorFlag']),
        ]));
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_merge(array_of_strings(parent::toArray(), except: [
            'dateOfBirth',
            'licenceNumber',
            'licenceCardNumber',
            'landlordPhone',
        ]), [
            'dateOfBirth' => $this->dateOfBirth->format('d/m/Y'),
        ]), 'snake');
    }
}
