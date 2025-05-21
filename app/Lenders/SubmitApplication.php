<?php

namespace App\Lenders;

use App\Enablement\Actions\CheckLenderSubmission;
use App\Enablement\Exceptions\LenderSubmissionValidationException;
use App\Features\NewSubmitViaApi;
use App\Lenders\Credentials\Credentials;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Encryption\Encrypter;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\User;
use Illuminate\Validation\ValidationException;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Throwable;

abstract class SubmitApplication extends BaseApi
{
    public function __construct(
        protected Application $application,
        ?string $lenderSlug = null,
        protected ?Encrypter $encrypter = null,
        protected ?User $authenticatedUser = null,
        protected ?LenderSubmission $lenderSubmission = null,
        protected ?CheckLenderSubmission $checkLenderSubmission = null,
    ) {
        parent::__construct(...func_get_args());

        $this->credentials = Credentials::forApplication($this->application);
        $this->connector = Credentials::getConnector();
    }

    abstract protected function lender(): ?Lender;

    abstract protected function makeRequest(): ?Request;

    abstract protected function responseId(Response $response): string;

    protected function runLender()
    {
        $this->lenderSubmission?->update([
            'connector_id' => $this->connector?->id,
        ]);

        if ($this->authenticatedUser?->features()->active(NewSubmitViaApi::class)) {
            try {
                $this->checkLenderSubmission?->__invoke($this->application);
            } catch (LenderSubmissionValidationException $e) {
                $this->failed('Unable to build application submission request.', [
                    'exception' => $e->getPrevious()?->getMessage() ?: '',
                ]);

                $this->lenderSubmission?->update([
                    'status' => LenderSubmissionStatus::lenderSubmissionFailed(),
                ]);

                throw $e;
            }
        }

        try {
            $request = $this->makeRequest();
        } catch (ValidationException $e) {
            $this->failed('Unable to validate application submission request.', [
                'errors' => $e->validator->errors()->messages(),
                'exception' => $e->getMessage(),
            ]);

            // Reset the application stage as we won't be submitting
            // this application with validation errors.
            $this->application->update([
                'stage' => ApplicationStage::active(),
            ]);

            throw $e;
        } catch (Throwable $e) {
            $this->failed('Unable to submit application to lender', [
                'exception' => $e->getMessage(),
            ]);

            $this->application->update([
                'stage' => ApplicationStage::active(),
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

        $this->lenderSubmission?->update([
            'status' => LenderSubmissionStatus::lenderSubmissionSuccessful(),
            'external_reference' => $this->responseId($response),
            'external_data' => $response->json(),
            'lender_quote_algorithm_slug' => $this->application->selectionLenderQuoteAlgorithm()?->slug,
        ]);

        $this->saveResponse($response->json(), $this->responseId($response));

        return true;
    }

    protected function runRequest(Request $request): ?Response
    {
        $response = $request->send();

        $this->saveLenderData('response', $response->body(), $request);

        if ($response->failed()) {
            $this->failed('Lender submission request failed', [
                'response' => rescue(fn () => $response->json(), fn () => $response->body(), report: false),
                'headers' => $response->headers(),
                'status' => $response->status(),
            ]);

            return null;
        }

        return $response;
    }

    protected function setRequest() {}

    protected function setPayload() {}

    protected function failed(string $reason, array $context = []): void
    {
        $this->endpoint = '';

        parent::failed($reason, $context);
    }
}
