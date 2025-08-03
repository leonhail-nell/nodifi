<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac;

use App\Enablement\Actions\CheckLenderSubmission;
use App\Enums\LenderSlug;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Westpac\Requests\SubmitApplicationRequest;
use App\Lenders\SubmitApplication as BaseSubmitApplication;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Encryption\Encrypter;
use App\User;
use InvalidArgumentException;
use Saloon\Http\Request;
use Saloon\Http\Response;

class SubmitApplication extends BaseSubmitApplication
{
    public function __construct(
        protected Application $application,
        ?string $lenderSlug = null,
        protected ?Encrypter $encrypter = null,
        protected ?User $authenticatedUser = null,
        protected ?LenderSubmission $lenderSubmission = null,
        protected ?CheckLenderSubmission $checkLenderSubmission = null,
    ) {
        parent::__construct(
            application: $application,
            lenderSlug: $lenderSlug,
            encrypter: $encrypter,
            authenticatedUser: $authenticatedUser,
            lenderSubmission: $lenderSubmission,
            checkLenderSubmission: $checkLenderSubmission,
        );

        $this->credentials = Credentials::forApplicationAsUser(
            $application,
            $authenticatedUser,
        );

        $this->connector = Credentials::getConnector();
    }

    protected function lender(): ?Lender
    {
        return Lender::firstWhere('slug', LenderSlug::Westpac->value);
    }

    protected function makeRequest(): ?Request
    {
        return SubmitApplicationRequest::forSubmission(
            $this->lenderSubmission ?: throw new InvalidArgumentException('A lender submission record must be present to create a Westpac submission.'),
            $this->authenticatedUser,
        );
    }

    protected function responseId(Response $response): string
    {
        return $response->json('applicationId');
    }
}
