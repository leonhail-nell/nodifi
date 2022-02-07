<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Attributes;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Person extends FlexibleDataTransferObject
{
    use ParsesDates;

    /** @var int[] */
    public array $ids;

    public string $entity;

    public string $name;

    public string $path;

    public int $dbid;

    public string $displayName;

    public string $companyName;

    public string $firstName;

    public string $lastName;

    public string $middleName;

    public string $countryCode;

    public string $country;

    /** @var string[] */
    public array $roles;

    public ?Address $address;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\Address[] */
    public array $addressList;

    public float $BO;

    public float $NBO;

    public ?string $BOID;

    public ?string $BOPS;

    public ?string $POA;

    public ?CarbonInterface $POADate;

    public bool $UBO;

    public bool $isUBO;

    public ?string $manualUBO;

    /** @var string[] */
    public array $uboRoleList;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\EntityRole[] */
    public ?array $manualRoleList;

    public ?CarbonInterface $dob;

    public string $source;

    public string $gender;

    public string $driverLicense;

    public string $passport;

    public string $medicare;

    public string $birthCertificate;

    public Attributes $attributes;

    public bool $BeneficiallyHeld;

    public string $hash;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\EntityRole[] */
    public $entity_roles;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ShareStructure[] */
    public array $shareStructure;

    public int $id;

    public int $ubo_id;

    public float $TOTAL;

    public function __construct(array $parameters)
    {
        $parameters['POADate'] = $this->parseDate(data_get($parameters, 'POADate'));
        $parameters['dob'] = $this->parseDate(data_get($parameters, 'dob'));
        $parameters['BO'] = (float) data_get($parameters, 'BO');
        $parameters['NBO'] = (float) data_get($parameters, 'NBO');
        $parameters['TOTAL'] = (float) data_get($parameters, 'TOTAL');

        parent::__construct($parameters);
    }
}
