<?php

namespace App\Lenders;

use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Validation\ValidationException;
use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Throwable;

abstract class SubmitApplication extends BaseApi
{
    abstract protected function lender(): ?Lender;

    abstract protected function makeRequest(): ?SaloonRequest;

    abstract protected function responseId(SaloonResponse $response): string;

    protected function runLender()
    {
        try {

            $request = $this->makeRequest();

        } catch (ValidationException $e) {
            $this->failed('Unable to build application submission request.', [
                'error' => $e->validator->errors()->messages(),
            ]);

            // Reset the application stage as we won't be submitting
            // this application with validation errors.
            $this->application->update([
                'stage' => ApplicationStage::active(),
            ]);

            throw $e;
        } catch (Throwable $e) {
            $this->failed("Unable to submit application to lender: {$e->getMessage()}");

            $this->application->update([
                'status' => ApplicationStatus::draft(),
                'stage' => ApplicationStage::submissionToTargetFailed(),
            ]);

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
            $this->failed('Lender submission request failed', [
                'response' => $response->json() ?: $response->body(),
                'headers' => $response->headers(),
                'status' => $response->status(),
            ]);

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

    protected function failed(string $reason, array $context = []): void
    {
        $this->endpoint = '';

        parent::failed($reason, $context);
    }
}
