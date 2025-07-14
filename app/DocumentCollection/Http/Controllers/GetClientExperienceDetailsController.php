<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Controllers;

use App\DocumentCollection\Data\Responses\ClientExperienceDetailsData;
use App\Models\Application\DocumentCollectionRequest;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class GetClientExperienceDetailsController
{
    public function __invoke(string $hashId)
    {
        $documentCollectionRequest = DocumentCollectionRequest::query()
            ->whereHashedId($hashId)
            ->firstOrFail();

        throw_if(
            $documentCollectionRequest->is_void,
            new NotFoundHttpException(),
        );

        return ClientExperienceDetailsData::fromApplication(
            $documentCollectionRequest->application ?: throw new RuntimeException('Failed to load application.')
        );
    }
}
