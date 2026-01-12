<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Actions\DeleteOrphanEntity;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class DeleteOrphanController
{
    public function __invoke(
        Application $application,
        string $id,
        DeleteOrphanEntity $deleteOrphanEntity,
    ) {
        $entity = $this->resolveEntity($application, $id);

        $deleteOrphanEntity($entity);

        return response()->noContent();
    }

    private function resolveEntity(Application $application, string $id): Person|Business
    {
        $entity = $application->people()->find($id)
            ?? $application->businesses()->find($id);

        if (is_null($entity)) {
            throw new NotFoundHttpException("Entity `{$id}` not found on this application.");
        }

        return $entity;
    }
}
