<?php

declare(strict_types=1);

namespace App\Http\Controllers\Salesforce;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SalesforceToolController extends Controller
{
    private string $toolRoute;

    public function __construct(
        protected Request $request,
    ) {
    }

    public function __invoke(): RedirectResponse
    {
        $this->ensureValidTool();

        return redirect($this->toolRoute);
    }

    private function ensureValidTool(): void
    {
        $this->request->validate([
            'tool' => [
                'required',
                Rule::in(['quote', 'glass', 'brokerhub']),
            ],
        ]);

        $this->toolRoute = match ($this->request->input('tool')) {
            'quote' => route('inertia.quotes', ['path' => '/create', 'embed' => 'salesforce']),
            'glass' => route('inertia.glass-guide'),
            'brokerhub' => route('inertia.broker-hub', ['path' => '/', 'embed' => 'salesforce'])
        };
    }

}
