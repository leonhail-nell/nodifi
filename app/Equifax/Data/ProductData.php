<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use App\Equifax\Enums\Product;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ProductData extends Data
{
    public function __construct(
        public Product $title,
        public string $description,
        public ?Money $price,
    ) {
    }

    public static function fromProduct(Product $product): self
    {
        return new self(
            title: $product,
            description: $product->description(),
            price: $product->price()
        );
    }
}
