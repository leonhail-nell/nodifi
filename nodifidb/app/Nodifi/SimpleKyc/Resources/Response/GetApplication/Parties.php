<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use App\Nodifi\SimpleKyc\Resources\Response\Address;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Parties extends FlexibleDataTransferObject
{
    use ParsesDates;

    /** @var int[] */
    public array $ids;

    public string $name;

    public string $companyName;

    public string $otherName;

    public string $path;

    public string $hash;

    public int $dbid;

    public string $countryCode;

    public string $country;

    public float $BO;

    public ?CarbonInterface $incorporationDate;

    public ?string $manualUBO;

    /** @var string[] */
    public array $roles;

    /** @var string[] */
    public array $uboRoleList;

    /** @var string[] */
    public array $manualRoleList;

    public ?Address $address;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\Address[] */
    public array $addressList;

    public string $entity_type;

    public ?string $subtype;

    public Attributes $attributes;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\EntityRole[] */
    public ?array $entity_roles;

    public int $depth;

    public ?int $id;

    public int $ubo_id;

    public function __construct(array $parameters)
    {
        $parameters['BO'] = (float) data_get($parameters, 'BO');
        $parameters['incorporationDate'] = $this->parseDate(data_get($parameters, 'incorporationDate'));

        parent::__construct($parameters);
    }
}
