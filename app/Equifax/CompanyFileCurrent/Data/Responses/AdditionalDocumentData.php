<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Data\Data;
use Illuminate\Support\Arr;

class AdditionalDocumentData extends Data
{
    public function __construct(
        public string $subFormCode,
        public string $description,
    ) {}

    public static function fromArray($array): self
    {
        return new self(
            subFormCode: Arr::get($array, 'ns7:sub-form-code', ''),
            description: Arr::get($array, 'ns7:additional-description', ''),
        );
    }
}
