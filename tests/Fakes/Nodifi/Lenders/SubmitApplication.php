<?php

namespace Tests\Fakes\Nodifi\Lenders;

use App\Lenders\BaseApi;
use App\Lenders\Credentials\Credentials;
use App\Models\Application\Application;

class SubmitApplication extends BaseApi
{
    public bool $success;

    public ?string $url = 'http://localhost';

    public string $endpoint = 'test-endpoint';

    public function __construct(Application $application, string $lenderSlug, bool $success = true)
    {
        parent::__construct($application, $lenderSlug);

        $this->success = $success;
    }

    protected function setApiUrl(): void
    {
        //
    }

    protected function runLender()
    {
        if (! $this->success) {
            $this->failed('This test is not made to succeed.');

            return;
        }

        $this->saveResponse([
            'test' => 'response',
        ], "reference-{$this->application->id}");

        $this->setRequest();

        $this->post($this->request, 'test-endpoint');
    }

    protected function setRequest()
    {
        $this->request = [
            'json' => Credentials::forApplication($this->application)->toArray(),
        ];
    }

    protected function setPayload()
    {
    }
}
