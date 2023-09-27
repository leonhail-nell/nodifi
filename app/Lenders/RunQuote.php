<?php

namespace App\Lenders;

use App\Lenders\Requests\LenderQuoteRequest;
use App\Models\Application\Lender;
use Illuminate\Validation\ValidationException;

abstract class RunQuote extends BaseApi
{
    abstract protected function lender(): ?Lender;

    abstract protected function makeRequest(): LenderQuoteRequest;

    protected function runLender()
    {
        try {
            $request = $this->makeRequest();
        } catch (ValidationException $e) {
            $this->failed('Unable to prepare quote request to send.', [
                'error' => $e->validator->errors()->messages(),
            ]);

            return false;
        }

        $response = $request->send();

        if ($response->failed()) {
            $this->failed('Quote request failed.', [
                'response' => $response->json() ?: $response->body(),
                'headers' => $response->headers(),
                'status' => $response->status(),
            ]);

            return false;
        }

        if (! ($response->dto()->actualPayment ?? null)) {
            $this->payload = $request->body()->get();

            $this->failed('Application is not quotable.');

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

    protected function failed(string $reason, array $context = []): void
    {
    }
}
