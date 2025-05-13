<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Models\Application\Application;
use Illuminate\Validation\ValidationException;

final readonly class CheckSubmissionErrors
{
    public function __construct(
    ) {}

    public function __invoke(Application $application): void
    {
        $errors = [];
        $this->checkCredentials($application, $errors);

        throw_unless(
            empty($errors),
            ValidationException::withMessages($errors)
        );
    }

    private function checkCredentials(Application $application, array &$errors): void
    {
        try {
            Credentials::forApplication($application);
        } catch (CredentialsException $e) {
            $errors['credentials'] = [$e->getMessage()];
        }
    }
}
