<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Actions\Applications\Templates\CreateBusinessApplication;
use App\Actions\Applications\Templates\CreateCommercialLendingApplication;
use App\Actions\Applications\Templates\CreateIndividualApplication;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\User;
use InvalidArgumentException;

final readonly class CreateApplication
{
    public function __construct(
        private CreateIndividualApplication $createIndividualApplication,
        private CreateBusinessApplication $createBusinessApplication,
        private CreateCommercialLendingApplication $createCommercialLendingApplication,
    ) {}

    public function __invoke(
        ApplicationFormType $applicationType,
        Group $group,
        User $user,
        ?ProductType $productType,
    ): Application {
        throw_if(
            $applicationType === ApplicationFormType::Business && $productType?->isForBusinessPurposes() === false,
            new InvalidArgumentException('Product type provided is invalid for Business applications.')
        );

        return match ($applicationType) {
            ApplicationFormType::Individual => $this->createIndividualApplication->__invoke(
                groupId: $group->id,
                ownerId: $user->id,
                productType: $productType ?? throw new InvalidArgumentException('Product type is required for Individual applications.')
            ),
            ApplicationFormType::Business => $this->createBusinessApplication->__invoke(
                groupId: $group->id,
                ownerId: $user->id,
                productType: $productType ?? throw new InvalidArgumentException('Product type is required for Business applications.')
            ),
            ApplicationFormType::Commercial => $this->createCommercialLendingApplication->__invoke(groupId: $group->id, ownerId: $user->id),
        };
    }
}
