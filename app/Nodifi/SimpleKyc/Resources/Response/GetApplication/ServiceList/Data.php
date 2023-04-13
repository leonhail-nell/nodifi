<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Concerns\NormaliseArray;
use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use App\Nodifi\SimpleKyc\Resources\Response\ASICEntityClass;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ContactDetails;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Data extends FlexibleDataTransferObject
{
    use NormaliseArray, ParsesDates;

    public ?ABRPayloadSearchResults $ABRPayloadSearchResults;

    public ?string $Version;

    public ?Header $Header;

    public ?Identifier $identifier;

    public ?string $name;

    public ?ASICEntityClass $type;

    public ?ASICEntityClass $class;

    public ?ASICEntityClass $subClass;

    public ?Status $status;

    public ?string $incorporationState;

    public ?PreviousStateTerritory $previousStateTerritory;

    public ?CarbonInterface $dateRegistered;

    public ?CarbonInterface $dateReview;

    public ?string $jurisdiction;

    /** @var null|\App\Nodifi\SimpleKyc\Resources\Response\Address[] */
    public ?array $address;

    /** @var null|\App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\FormerName[] */
    public ?array $formerName;

    /** @var null|\App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\RecentDocument[] */
    public ?array $recentDocument;

    public ?AbrEntity $abrEntity;

    public ?CompanyBasicDetails $CompanyBasicDetails;

    public ?CompanyExtendedDetails $CompanyExtendedDetails;

    public ?SummaryInformation $SummaryInformation;

    public ?ContactDetails $ContactDetails;

    public ?CourtActionsSummary $CourtActionsSummary;

    public $PublicFilings;

    public $RegisteredCharges;

    public $Directors;

    public $DirectorChanges;

    public $DirectorAppointments;

    public ?GeneralEnquiries $GeneralEnquiries;

    public ?DocumentsReceived $DocumentsReceived;

    public $Banks;

    public $MediaEvents;

    public ?ASICBasicOrganisationDetails $ASICBasicOrganisationDetails;

    public ?ASICOrganisationDetails $ASICOrganisationDetails;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\ASICAddress[] */
    public ?array $ASICOrganisationAddresses;

    public ?ASICOfficerRoleDetails $ASICOfficerRoleDetails;

    public ?ASICShares $ASICShares;

    public $ProductAvailability;

    public $ASICNameSearch;

    public function __construct(array $parameters)
    {
        /// This object contains a property named `@attributes` which we can't cast to a PHP property.
        unset($parameters['Messages']);

        $parameters['name'] = data_get($parameters, 'name.name');
        $parameters['dateRegistered'] = $this->parseDate(data_get($parameters, 'dateRegistered'));
        $parameters['dateReview'] = $this->parseDate(data_get($parameters, 'dateReview'));
        $parameters['ASICOrganisationAddresses'] = $this->normaliseArray(
            data_get($parameters, 'ASICOrganisationAddresses.ASICOrganisationAddress', []),
            'AddressType'
        );

        parent::__construct($parameters);
    }
}
