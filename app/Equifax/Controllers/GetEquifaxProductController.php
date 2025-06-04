<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Data\ProductData;
use App\Equifax\Enums\Product;
use Illuminate\Http\Request;

class GetEquifaxProductController
{
    public function __invoke(Request $request)
    {
        return ProductData::collection(
            collect(Product::cases())
                ->reject(fn (Product $product) => $product === Product::CompanyFileComprehensive)
                ->values()
        );
    }
}
