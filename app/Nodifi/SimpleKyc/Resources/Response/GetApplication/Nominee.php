<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use App\Nodifi\SimpleKyc\Resources\Response\Address;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Nominee extends FlexibleDataTransferObject
{
    use ParsesDates;

    /** @var int[] */
    public array $ids;

    public string $entity;

    public string $name;

    public string $displayName;

    public string $path;

    public string $hash;

    public int $dbid;

    public Address $address;

    public float $BO;

    public $BOID;

    public $BOPS;

    public $POA;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Flags[] */
    public array $flags;

    public bool $isPNS;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\Address[] */
    public array $addressList;

    public ?CarbonInterface $dob;

    public bool $isBenHeld;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ShareStructure[] */
    public array $shareStructure;

    /** @var string[] */
    public array $pnsTriggers;

    public string $source;

    public string $gender;

    public string $pnsSubject;

    public bool $requireDC;

    public bool $isSolved;

    public $manualUBO;

    public $roles;

    public $uboRoleList;

    public $manualRoleList;

    public int $ubo_id;

    public function __construct(array $parameters)
    {
        $parameters['dob'] = $this->parseDate(data_get($parameters, 'dob'));
        $parameters['BO'] = (float) data_get($parameters, 'BO');

        parent::__construct($parameters);
    }
}
