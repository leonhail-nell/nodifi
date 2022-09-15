<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Credentials\Exceptions\CredentialsException;
use App\Nodifi\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class LenderFlowService extends Service
{
    protected $name = 'lender-flow';

    protected Application $application;

    protected function runService()
    {
        $this->validate();

        $this->application = Resources::getModel('applications')
            ->with('loan')
            ->firstWhere('guid', $this->data('application'));

        abort_unless(
            $this->application->accessible('read'),
            403,
            'Forbidden Access. You cannot submit this application. You do not own nor have access to this application.'
        );

        if (! $this->hasLenderCredentials()) {
            return;
        }

        $this->responseData = [
            'flow' => $this->resolveFlowGroup(),
        ];
    }

    private function validate()
    {
        Validator::make($this->data(), [
            'application' => [
                'required',
                Rule::exists('applications', 'guid'),
            ],
        ])->validate();
    }

    private function hasLenderCredentials(): bool
    {
        try {
            Credentials::forApplication($this->application);

            return true;
        } catch (CredentialsException $e) {
            $this->responseStatus = Response::HTTP_UNPROCESSABLE_ENTITY;
            $this->responseData = [
                'message' => $e->getMessage(),
            ];

            return false;
        }
    }

    private function resolveFlowGroup(): string
    {
        return with(getCurrentTenantSubDomain(), function (string $tenant) use ($config, $slug): ?string {
            return data_get($config, "flow_group.{$slug}.{$tenant}") ?: data_get($config, "flow_group.{$slug}.default");
        });
    }
}
