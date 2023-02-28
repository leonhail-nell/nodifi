<?php

declare(strict_types=1);

namespace App\Nodifi\FillApplication;

use App\Nodifi\Enum\Values\ApplicationType;

class SimpleKyc extends FillApplicationStrategy
{
    protected function strategy(): void
    {
        $this
            ->validateCommercialCompany()
            ->retrieveData()
            ->logRequest()
            ->fillBusinessRole()
            ->fillPersonRoles();

        // Create credentials object.

        // Make SKYC request using credentials.

        // Log the SKYC request.

        // Use data to populate the application somehow lol.
    }

    protected function rules(): array
    {
        return [
            'abn' => [
                'required_without:acn',
                'abn',
            ],
            'acn' => [
                'required_without:abn',
                'acn',
            ],
        ];
    }

    private function validateCommercialCompany(): self
    {
        abort_unless(
            $this->application->applicationType() === ApplicationType::commercialCompany(),
            422,
            'Can only fill roles for commercial company applications.'
        );

        return $this;
    }

    private function retrieveData(): self
    {
        return $this;
    }

    private function logRequest(): self
    {
        return $this;
    }

    private function fillBusinessRole(): self
    {
        return $this;
    }

    private function fillPersonRoles(): self
    {
        return $this;
    }
}
