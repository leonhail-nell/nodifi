<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data\Responses;

use App\Equifax\Data\EquifaxResponseData;
use App\Equifax\Enums\PpsrError;
use App\Equifax\Ppsr\Exceptions\PpsrException;
use App\Models\Application\EquifaxReport;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Vyuldashev\XmlToArray\XmlToArray;

#[TypeScript]
class FailedPpsrData extends EquifaxResponseData
{
    public function __construct(
        public PpsrError $title,
        public string $message,
        public int $code,
    ) {
    }

    public static function fromModel(EquifaxReport $equifax): self
    {
        if (blank($equifax->response)) {
            return new self(
                title: PpsrError::InvalidRequest,
                message: PpsrError::InvalidRequest->value,
                code: Response::HTTP_BAD_REQUEST
            );
        }

        $result = XmlToArray::convert($equifax->response)['env:Envelope']['env:Body'] ?? [];

        [$title, $message, $code] = match (true) {
            Arr::exists($result, 'env:Fault.Detail.ns11:VedaValidationFaultDetail') => [
                PpsrError::InvalidRequest,
                PpsrException::invalidRequest($result, Response::HTTP_BAD_REQUEST, $equifax->response)->getMessage(),
                Response::HTTP_BAD_REQUEST,
            ],
            default => [
                PpsrError::InvalidRequest,
                PpsrError::InvalidRequest->value,
                Response::HTTP_BAD_REQUEST,
            ]
        };

        return new self(
            title: $title,
            message: $message,
            code: $code
        );
    }
}
