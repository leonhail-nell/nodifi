<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use App\Nodifi\SimpleKyc\Resources\Response\Address;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Pc extends FlexibleDataTransferObject
{
    use ParsesDates;

    public int $dbid;

    public int $depth;

    public string $type;

    public string $subType;

    public string $name;

    public string $displayName;

    public string $hash;

    public string $path;

    public ?string $addressHash;

    public ?string $parent;

    public string $shareparcelQualified;

    public string $shareparcel;

    public ?string $shares;

    public ?Address $address;

    /** @var string[] */
    public array $role;

    /** @var string[] */
    public array $roles;

    public int $TotalShares;

    public string $lastName;

    public string $firstName;

    public string $middleName;

    public string $companyName;

    public string $entity;

    public string $countryCode;

    public ?string $statusCode;

    public ?string $statusDescription;

    public string $companyNumber;

    public string $companyBusinessNumber;

    public ?string $percentage;

    public array $shareStructure;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\CapitalStructure[] */
    public array $capitalStructure;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\CapitalStructure[] */
    public array $allocatedCapitalStructure;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Flags[] */
    public array $flags;

    public int $BO;

    public bool $isUBO;

    public ?bool $isPUBO;

    public bool $isPNS;

    public bool $activePNS;

    public ?string $pnsSubject;

    public bool $isPNSTriggered;

    public array $pnsTriggers;

    public bool $pnsIsSolved;

    public ?bool $isUS;

    public ?string $usSubject;

    public bool $isUSSolved;

    public ?string $manualUBO;

    /** @var string[] */
    public array $manualRoleList;

    public string $BOID;

    public string $BOPS;

    public string $POA;

    /** @var string[] */
    public array $uboRole;

    /** @var string[] */
    public array $uboRoleList;

    public bool $isRoot;

    public bool $joint;

    public bool $isTrust;

    public ?CarbonInterface $incorporationDate;

    public bool $display;

    public int $colorCode;

    public bool $pulled;

    public int $pullStatus;

    public ?bool $beneficiallyHeld;

    public ?string $entityClass;

    public ?CarbonInterface $inceptionDate;

    public ?string $inceptionLocation;

    public ?CarbonInterface $appointedDate;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\Address[] */
    public array $addressList;

    public Attributes $attributes;

    public ?string $SMFComplyingStatus;

    public ?string $manualParty;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Source[] */
    public array $source;

    public string $isManual;

    public function __construct(array $parameters)
    {
        $parameters['TotalShares'] = (int) data_get($parameters, 'TotalShares');
        $parameters['incorporationDate'] = $this->parseDate(data_get($parameters, 'incorporationDate'));
        $parameters['inceptionDate'] = $this->parseDate(data_get($parameters, 'inceptionDate'));
        $parameters['appointedDate'] = $this->parseDate(data_get($parameters, 'appointedDate'));

        parent::__construct($parameters);
    }
}
