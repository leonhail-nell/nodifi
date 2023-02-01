<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\User;

/**
 * @group Permissions
 * @group FAM
 * @group FAM-Resource
 */
final class AdminTest extends FamResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('admin');
    }

    /**
     * This exists only to be able to run create tests for this actor exclusively.
     *
     * @test
     *
     * @dataProvider famResourceProvider
     **/
    public function can_create_a_resource(string $resource, string $relationship)
    {
        parent::can_create_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run read tests for this actor exclusively.
     *
     * @test
     *
     * @dataProvider famResourceProvider
     */
    public function can_read_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model
    ) {
        parent::can_read_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run update tests for this actor exclusively.
     *
     * @test
     *
     * @dataProvider famResourceProvider
     */
    public function can_update_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model
    ) {
        parent::can_update_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run delete tests for this actor exclusively.
     *
     * @test
     *
     * @dataProvider famResourceProvider
     */
    public function can_delete_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model
    ) {
        parent::can_delete_a_resource(...func_get_args());
    }
}
