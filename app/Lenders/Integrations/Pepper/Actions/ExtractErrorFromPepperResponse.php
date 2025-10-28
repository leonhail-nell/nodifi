<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Actions;

class ExtractErrorFromPepperResponse
{
    public function __invoke(string $responsePayload): string
    {
        $json = json_decode($responsePayload, true);

        return collect(data_get($json, 'response.reasonsForSubmissionFailure'))
            ->map->errorMessage
            ->add(data_get($json, 'response.errorMessage'))
            ->values()
            ->reverse()
            ->join("\n");
    }
}
