<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Cdds extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $color;

    public string $full_legal_name;

    public string $display_name;

    public ?CarbonInterface $dob;

    public int $depth;

    public string $customer_record_type_company;

    public string $role;

    public string $ownership;

    public string $address;

    public string $rm;

    public string $entity_type;

    public string $anzsic;

    public string $id_verified;

    public string $screening;

    public string $address_verified;

    public string $firstName;

    public string $middleName;

    public string $lastName;

    public string $address1;

    public string $address2;

    public string $address3;

    public string $address4;

    public string $address5;

    public function __construct(array $parameters)
    {
        $parameters['dob'] = $this->parseDate(data_get($parameters, 'dob'));

        parent::__construct($parameters);
    }
}
