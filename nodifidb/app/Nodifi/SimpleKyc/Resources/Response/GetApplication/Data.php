<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Concerns\NormaliseArray;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Data extends FlexibleDataTransferObject
{
    use NormaliseArray;

    public string $country;

    public string $url;

    public string $url_guest;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Ubos[] */
    public array $ubos;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Nominee[] */
    public array $nominee;

    public $unknown;

    public string $vectorial;

    public string $html_report;

    public string $pdf_report;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Cdds[] */
    public array $cdds;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Flags[] */
    public array $flags;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Parties[] */
    public array $parties;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\Person[] */
    public ?array $ultimate_ownership;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList[] */
    public array $service_list;

    public $id_verification_results;

    public Pc $pc;

    public function __construct(array $parameters)
    {
        $parameters['nominee'] = array_values($this->normaliseArray(data_get($parameters, 'nominee'), 'id'));

        parent::__construct($parameters);
    }
}
