<?php

namespace Tests\Fakes\Nodifi\Lenders;

use App\Models\Application\Application;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Credentials\Credentials;

class SubmitApplication extends BaseApi
{
    public bool $success;

    public ?string $url = 'https://localhost';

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
            return $this->failed('This test is not made to succeed.');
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
