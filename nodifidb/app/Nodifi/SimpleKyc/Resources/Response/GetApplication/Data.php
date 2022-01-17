<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class Data extends DataTransferObject
{
    public string $country;

    public string $url;

    public string $url_guest;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Ubos[] */
    public array $ubos;

    public $nominee;

    public $unknown;

    public string $vectorial;

    public string $html_report;

    public string $pdf_report;

    public $cdds;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Flags[] */
    public array $flags;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\Parties[] */
    public array $parties;

    public $ultimate_ownership;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList[] */
    public array $service_list;

    public $id_verification_results;

    public Pc $pc;
}
