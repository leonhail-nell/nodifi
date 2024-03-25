<?php

declare(strict_types=1);

namespace App\Http\Controllers\Salesforce;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Spatie\Url\Url;

class SalesforceCanvasController extends Controller
{
    public function __construct(
        protected Request $request,
    ) {
    }

    public function __invoke(): RedirectResponse
    {
        $this->request->validate(['url' => 'required']);

        return redirect(
            Url::fromString($this->request->input('url'))
                ->withQueryParameter('embed', 'salesforce')
        );
    }
}
