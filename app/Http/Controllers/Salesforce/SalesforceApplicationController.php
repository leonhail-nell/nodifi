<?php

declare(strict_types=1);

namespace App\Http\Controllers\Salesforce;

use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SalesforceApplicationController extends Controller
{
    protected Application $application;

    public function __construct(
        protected Request $request,
    ) {
    }

    public function __invoke(): RedirectResponse
    {
        $this->ensureApplicationExists();
        $this->ensureUserCanAccessApplication();

        return redirect()->route('inertia.applications.show', [
            'application' => $this->application,
            'embed' => 'salesforce',
        ]);

    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureApplicationExists(): void
    {
        $this->request->validate([
            'guid' => [
                'required',
                'uuid',
            ],
        ]);

        $application = Application::firstWhere('guid', $this->request->input('guid'));

        abort_if(is_null($application), Response::HTTP_NOT_FOUND);

        $this->application = $application;
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureUserCanAccessApplication(): void
    {
        $this->request->user()->can('update', $this->application);
    }
}
