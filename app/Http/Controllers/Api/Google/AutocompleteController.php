<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Google;

use App\Google\Actions\GetAutocomplete;
use App\Google\Requests\AutocompleteRequest;

class AutocompleteController
{
    public function __invoke(
        AutocompleteRequest $request,
        GetAutocomplete $getAutocomplete,
    ) {
        return $getAutocomplete($request->input('addressFragment'));
    }
}
