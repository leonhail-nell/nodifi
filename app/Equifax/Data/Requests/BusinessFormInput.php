<?php

declare(strict_types=1);

namespace App\Equifax\Data\Requests;

use App\Equifax\BeneficialOwner\Requests\BeneficialOwnerFormRequest;
use App\Equifax\CompanyFileCurrent\Requests\CompanyFileCurrentFormRequest;
use App\Equifax\Enums\Product;
use App\Equifax\Requests\ApplicationBusinessReportRequest;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Str;

final readonly class BusinessFormInput implements Arrayable
{
    public function __construct(
        public string $abn,
        public string $acn,
        public string $organisationName,
        public Product $product,
    ) {}

    public static function fromApplicationBusinessReportRequest(ApplicationBusinessReportRequest $request): self
    {
        return new self(
            abn: $request->input('abn') ?: '',
            acn: $request->input('acn') ?: '',
            organisationName: Str::title($request->input('organisationName') ?: ''),
            product: $request->enum('product', Product::class) ?: Product::CompanyBeneficialOwnership,
        );
    }

    public static function fromBeneficialOwnerFormRequest(BeneficialOwnerFormRequest $request): self
    {
        return new self(
            abn: '',
            acn: $request->input('acn') ?: '',
            organisationName: '',
            product: Product::CompanyBeneficialOwnership,
        );
    }

    public static function fromCompanyFileCurrentFormRequest(CompanyFileCurrentFormRequest $request): self
    {
        return new self(
            abn: '',
            acn: $request->input('acn') ?: '',
            organisationName: '',
            product: Product::CompanyFileCurrent,
        );
    }

    public function toArray(): array
    {
        return [
            'acn' => $this->acn,
            'abn' => $this->abn,
            'organisationName' => $this->organisationName,
            'product' => $this->product->value,
        ];
    }
}
