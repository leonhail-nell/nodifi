<?php

declare(strict_types=1);

namespace App\Equifax\Responses;

use Saloon\Http\Response;
use Vyuldashev\XmlToArray\XmlToArray;

class EquifaxResponse extends Response
{
    public function equifaxId(): ?string
    {
        return data_get(
            XmlToArray::convert($this->body())['soapenv:Envelope']['soapenv:Body'] ?? [],
            'vs:response.vs:product-header.vs:enquiry-id'
        );
    }

    public function body(): string
    {
        return preg_replace("/>[\\s\r\n]*</", '><', parent::body());
    }

    public function transactionReferenceId(): ?string
    {
        return data_get(
            XmlToArray::convert($this->body())['env:Envelope'] ?? [],
            'soap:Header.v:identity.v:transactionReference'
        );
    }
}
