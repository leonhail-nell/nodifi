<?php

declare(strict_types=1);

namespace App\Equifax\Data\PreviousEnquiry\Responses;

use App\Data\Data;
use Vyuldashev\XmlToArray\XmlToArray;

class PreviousEnquiryResponse extends Data
{
    public function __construct(
        public PdfData $data,
    ) {
    }

    public static function fromString(string $xml): self
    {
        $result = XmlToArray::convert(
            preg_replace("/>[\\s\r\n]*</", '><', $xml)
        )['soapenv:Envelope']['soapenv:Body'] ?? [];

        return static::fromPreviousEnquiry($result);
    }

    public static function fromPreviousEnquiry(array $result): self
    {
        return new self(
            data: PdfData::fromArray($result)
        );
    }
}
