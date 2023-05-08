<?php

namespace Tests\Feature\Permissions\Applications\Reference;

use App\User;

/**
 * @group Permissions
 * @group FAM
 * @group FAM-Reference
 */
class TenantAppManagerTest extends ReferenceResource
{
    public function actor(): User
    {
        return $this->resolveActor('tenant_app_manager');
    }

    /**
     * This exists only to be able to run create tests for this actor exclusively.
     *
     * @test
     *
     * @dataProvider famReferenceResourceProvider
     */
    public function cannot_create_a_reference_resource(string $resource): void
    {
        parent::cannot_create_a_reference_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run read tests for this actor exclusively.
     *
     * @test
     *
     * @dataProvider famReferenceResourceProvider
     */
    public function can_read_a_reference_resource(string $resource): void
    {
        parent::can_read_a_reference_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run update tests for this actor exclusively.
     *
     * @test
     *
     * @dataProvider famReferenceResourceProvider
     */
    public function cannot_update_a_reference_resource(string $resource): void
    {
        parent::cannot_update_a_reference_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run delete tests for this actor exclusively.
     *
     * @test
     *
     * @dataProvider famReferenceResourceProvider
     */
    public function cannot_delete_a_reference_resource(string $resource): void
    {
        parent::cannot_delete_a_reference_resource(...func_get_args());
    }
}
