<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\User;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[Group('Permissions')]
#[Group('FAM')]
#[Group('FAM-Resource')]
final class GroupAppManagerTest extends GroupApp
{
    public function actor(): User
    {
        return $this->resolveActor('group_app_manager');
    }

    /**
     * This exists only to be able to run create tests for this actor exclusively.
     *
     *
     **/
    #[DataProvider('famResourceProvider')]
    #[Test]
    public function can_create_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        parent::can_create_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run read tests for this actor exclusively.
     */
    #[DataProvider('famResourceProvider')]
    #[Test]
    public function can_read_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        parent::can_read_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run update tests for this actor exclusively.
     */
    #[DataProvider('famResourceProvider')]
    #[Test]
    public function can_update_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        parent::can_update_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run delete tests for this actor exclusively.
     */
    #[DataProvider('famResourceProvider')]
    #[Test]
    public function can_delete_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        parent::can_delete_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run delete tests for this actor exclusively.
     */
    #[DataProvider('famResourceProvider')]
    #[Test]
    public function cannot_read_resources_in_a_group_they_are_not_in(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        parent::cannot_read_resources_in_a_group_they_are_not_in(...func_get_args());
    }

    /**
     * This exists only to be able to run create tests for this actor exclusively.
     */
    #[DataProvider('famResourceProvider')]
    #[Test]
    public function cannot_create_resources_in_a_group_they_are_not_in(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        parent::cannot_create_resources_in_a_group_they_are_not_in(...func_get_args());
    }

    /**
     * This exists only to be able to run update tests for this actor exclusively.
     */
    #[DataProvider('famResourceProvider')]
    #[Test]
    public function cannot_update_resources_in_a_group_they_are_not_in(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        parent::cannot_update_resources_in_a_group_they_are_not_in(...func_get_args());
    }

    /**
     * This exists only to be able to run delete tests for this actor exclusively.
     */
    #[DataProvider('famResourceProvider')]
    #[Test]
    public function cannot_delete_resources_in_a_group_they_are_not_in(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        parent::cannot_delete_resources_in_a_group_they_are_not_in(...func_get_args());
    }
}
