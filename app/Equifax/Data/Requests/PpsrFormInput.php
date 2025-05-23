<?php

declare(strict_types=1);

namespace App\Equifax\Data\Requests;

use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Requests\PpsrFormRequest;
use Illuminate\Contracts\Support\Arrayable;

final readonly class PpsrFormInput implements Arrayable
{
    public function __construct(
        public string $searchTerm,
        public ?SerialNumberType $serialNumberType,
        public bool $validateVin,
        public ?CollateralClass $collateralClass,
        public SearchMethod $searchMethod,
    ) {}

    public static function fromPpsrFormRequest(PpsrFormRequest $request): self
    {
        return new self(
            searchTerm: $request->input('searchTerm'),
            serialNumberType: $request->enum('numberType', SerialNumberType::class),
            validateVin: $request->boolean('validateVIN'),
            collateralClass: $request->enum('collateralClass', CollateralClass::class),
            searchMethod: $request->enum('searchMethod', SearchMethod::class) ?: SearchMethod::SerialNumber,
        );
    }

    public function toArray(): array
    {
        return [
            'validateVIN' => $this->validateVin,
            'searchTerm' => $this->searchTerm,
            'numberType' => $this->serialNumberType?->value,
            'searchMethod' => $this->searchMethod->value,
            'collateralClass' => $this->collateralClass?->value,
        ];
    }
}
