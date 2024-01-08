<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages;

use App\Nodifi\Enum\Values\ApplicationType;
use Database\Seeders\Tests\CreateApplicationControllerTestSeeder;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class CreateApplicationControllerTest extends TenantedTestCase
{
    /** @var class-string[] */
    protected array $seeders = [
        CreateApplicationControllerTestSeeder::class,
    ];

    protected string $paginatedDataKey = 'applications';

    protected array $paginatedDataFields = [
        'id',
        'ownerUsername',
        'ownerFirstName',
        'ownerLastName',
        'ownerName',
        'name',
        'type',
        'referralType',
        'referralNumber',
        'activeLender',
        'edited',
        'status',
        'stage',
        'target',
        'createdAt',
        'updatedAt',
        'archivedAt',
        'submittedToAssisterAt',
        'submittedToLenderAt',
        'settledAt',
    ];

    public function setUp(): void
    {
        parent::setUp();
    }

    /**
     * @test
     */
    public function it_renders_create_application_page(): void
    {
        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.create'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/CreateApplicationPage')
            );
    }

    /**
     * @test
     */
    public function it_creates_application_with_permissions(): void
    {
        $user = $this->resolveActor('create.application.gam');

        $this->actingAs($user)
            ->from(route('inertia.applications.create'))
            ->followingRedirects()
            ->post(route('inertia.applications.create'), [
                'group_id' => '1',
                'owner_user_id' => $user->id,
                'template' => ApplicationType::consumerIndividual(),
            ])
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/CreateApplicationPage')
            );

        $this->assertCount(1, $user->applications);
    }

    /**
     * @test
     */
    public function it_returns_forbidden_when_creating_application_without_permissions(): void
    {
        $user = $this->resolveActor('create.application.user');

        $this->actingAs($user)
            ->from(route('inertia.applications.create'))
            ->followingRedirects()
            ->post(route('inertia.applications.create'), [
                'group_id' => '1',
                'owner_user_id' => $user->id,
                'template' => ApplicationType::consumerIndividual(),
            ])
            ->assertForbidden();

        $this->assertCount(0, $user->applications);
    }

    /**
     * @test
     */
    public function it_fails_to_create_application_with_permissions(): void
    {
        $user = $this->resolveActor('create.application.gam');

        $this->actingAs($user)
            ->from(route('inertia.applications.create'))
            ->followingRedirects()
            ->post(route('inertia.applications.create'), [
                'group_id' => '1',
                'owner_user_id' => $user->id,
                'template' => 'blah',
            ])
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/CreateApplicationPage')
                ->where('application', false)
            );

        $this->assertCount(0, $user->applications);
    }
}
