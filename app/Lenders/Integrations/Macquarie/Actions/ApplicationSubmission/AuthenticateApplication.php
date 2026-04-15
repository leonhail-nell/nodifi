<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Actions\ApplicationSubmission;

use App\Lenders\Integrations\Macquarie\Actions\ApplicationSubmission;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Authenticate;
use App\Lenders\Integrations\Macquarie\Exceptions\AuthenticationException;
use App\Lenders\Integrations\Macquarie\Requests\AuthenticateRequest;
use Illuminate\Support\Facades\Log;

final class AuthenticateApplication extends ApplicationSubmission
{
    public function execute(): void
    {
        /** @var Authenticate */
        $response = $this->traveler->sendRequest(AuthenticateRequest::make());

        $error = $this->traveler->getLastResponse();

        if (is_null($error) || $error->failed()) {
            Log::error('Validation errors encountered when authenticating to Macquarie', [
                'message' => $error?->json('message'),
                'errors' => $error?->json('error'),
            ]);

            throw AuthenticationException::unableToAuthenticate($error);
        }

        $this->traveler->setMacquarieAccessTokenId($response->access_token);
    }
}
