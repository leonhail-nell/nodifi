<?php

namespace App\Nodifi\Lenders;

use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\ApplicationStage;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Http\SaloonResponse;

abstract class SubmitApplication extends BaseApi
{
    abstract protected function lender(): Lender;

    abstract protected function makeRequest(): ?SaloonRequest;

    abstract protected function responseId(SaloonResponse $response): string;

    protected function runLender()
    {
        try {
            $request = $this->makeRequest();
        } catch (ValidationException $e) {
            Log::error("{$this->lender()->name} unable to build application submission request", [
                'application' => $this->application->id,
                'error' => $e->validator->errors()->messages(),
            ]);

            // Reset the application stage as we won't be submitting
            // this application with validation errors.
            $this->application->update([
                'stage' => ApplicationStage::active(),
            ]);

            // Rethrow this exception for the route to handle.
            throw $e;
        }

        if (is_null($request)) {
            return false;
        }

        $response = $this->runRequest($request);

        if (is_null($response)) {
            return false;
        }

        $this->saveResponse($response->json(), $this->responseId($response));

        return true;
    }

    protected function runRequest(SaloonRequest $request): ?SaloonResponse
    {
        $response = $request->send();

        if ($response->failed()) {
            Log::error('Application submission request failed.', [
                'lender' => $this->lender()->slug,
                'application' => $this->application->id,
                'error' => $response->json(),
                'status' => $response->status(),
            ]);

            $this->failed("{$this->lender()->name} application submission failed.");

            return null;
        }

        return $response;
    }

    protected function setRequest()
    {
    }

    protected function setPayload()
    {
    }

    protected function failed(string $reason, Exception $exception = null): void
    {
        $this->endpoint = '';
        parent::failed($reason, $exception);
    }
}
