<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\RequestResource;
use App\Http\Helpers\JsonApi\Resources;

class AppStatusValidator extends Validator
{
    // - NOT USED
    public function validate($record, $rule): bool
    {
        return false;
    }

    public function validateRequest(RequestResource $resource, $rule): void
    {
        if ($resource->requestMethod() == 'create') {
            $appid = collect($resource->relationships('application'))->first()[1];
            $app = Resources::getClass('applications')::find($appid);
        } else {
            $app = $resource->record()->application ?? null;
        }

        if (is_null($app)) {
            $this->passed = false;

            $this->message = $this->makeMessage($this->passed, "Can't proceed. Application not found.");

            return;
        }

        $status = ucfirst($rule->data['status']);

        $this->{"is$status"}($resource, $app);
    }

    // TODO
    private function isCompleted($resource, $app)
    {
        $this->passed = true;

        $this->message = $this->makeMessage($this->passed, "Can't proceed. Application Flow isn't completed.");
    }

    private function isSubmitted($resource, $app)
    {
        $this->passed = $app->assisterSubmissions->where('active', 1)->exists();

        $this->message = $this->makeMessage($this->passed, "Can't proceed. Application isn't submitted.");
    }

    private function isConfirmed($resource, $app)
    {
        $this->isSubmitted($resource, $app);

        $sub = $app->assisterSubmissions->where('active', 1)->first();

        if (! $this->passed) {
            return;
        }

        if (
        is_null( data_get($sub->external_data, 'sf-lead') ) &&
        is_null( data_get($sub->external_data, 'sf-opportunity') ) &&
        is_null( data_get($sub->external_data, 'sf-scenario') )
        ) {
            $this->passed = false;
        } else {
            $this->passed = true;
        }

        $this->message = $this->makeMessage($this->passed, "Can't proceed. Application submission isn't confirmed.");
    }
}
