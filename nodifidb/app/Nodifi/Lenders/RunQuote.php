<?php

namespace App\Nodifi\Lenders;

use App\Models\Application\Lender;
use App\Nodifi\Lenders\Requests\LenderQuoteRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

abstract class RunQuote extends BaseApi
{
    abstract protected function lender(): Lender;

    abstract protected function makeRequest(): LenderQuoteRequest;

    protected function runLender()
    {
        try {
            $request = $this->makeRequest();
        } catch (ValidationException $e) {
            Log::debug("{$this->lender()->name} unable to send", [
                'application' => $this->application->id,
                'error' => $e->validator->errors()->first(),
            ]);

            return false;
        }

        $response = $request->send();

        if ($response->failed()) {
            Log::debug("{$this->lender()->name} quote failed.", [
                'application' => $this->application->id,
                'error' => $response->json(),
                'status' => $response->status(),
            ]);

            return false;
        }

        if (! ($response->dto()->actualPayment ?? null)) {
            Log::debug("{$this->lender()->name} is not quotable.", [
                'application_id' => $this->application->id,
                'payload' => $request->getData(),
            ]);

            return false;
        }

        return $response->dto()->toArray();
    }

    protected function setRequest()
    {
    }

    protected function setPayload()
    {
    }
}
