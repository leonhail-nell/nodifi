<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Google;

use App\Google\Actions\GetAutocomplete;
use App\Google\Data\SimpleAddress;
use App\Google\Requests\AutocompleteRequest;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class AutocompleteController
{
    #[Operation('Get Autocomplete')]
    #[Tag('Address Search')]
    #[Request(AutocompleteRequest::class)]
    #[Response(SimpleAddress::class, isCollection: true)]
    public function __invoke(
        AutocompleteRequest $request,
        GetAutocomplete $getAutocomplete,
    ) {
        return $getAutocomplete($request->input('addressFragment'));
    }
}
