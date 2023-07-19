<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Actions\ApplicationSubmission;

use App\Lenders\Integrations\Macquarie\Actions\ApplicationSubmission;
use App\Lenders\Integrations\Macquarie\Exceptions\AuthenticationException;
use App\Lenders\Integrations\Macquarie\Requests\AuthenticateRequest;
use Illuminate\Support\Facades\Log;

final class AuthenticateApplication extends ApplicationSubmission
{
    public function execute(): void
    {
        /** @var \App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Authenticate */
        $response = $this->traveler->sendRequest(
            AuthenticateRequest::make($this->traveler->getApplication())
        );

        if (($error = $this->traveler->getLastResponse())->failed()) {

            Log::error('Validation errors encountered when authenticating to Macquarie', [
                'message' => $error->json('message'),
                'errors' => $error->json('error'),
            ]);

            throw AuthenticationException::unableToAuthenticate($this->traveler->getLastResponse());
        }

        $this->traveler->setMacquarieAccessTokenId($response->access_token);
    }
}
