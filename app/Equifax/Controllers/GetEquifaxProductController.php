<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Enums\ApiGroup;
use App\Equifax\Data\ProductData;
use App\Equifax\Enums\Product;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;

class GetEquifaxProductController
{
    #[Operation('List of Equifax Products')]
    #[Tag(ApiGroup::Equifax->value)]
    #[Response(ProductData::class, status: HttpResponse::HTTP_OK)]
    public function __invoke(Request $request)
    {
        return ProductData::collection(
            collect(Product::cases())
        );
    }
}
