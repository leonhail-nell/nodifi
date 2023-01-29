<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Mail\SendMail;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Facades\Mail;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class EmailServiceTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_email_a_user()
    {
        /** @var \App\User */
        $user = FactoryHelpers::factory('users')->create();

        $this
            ->withResourceType('users')
            ->doUpdate([
                'type' => 'users',
                'id' => (string) $user->getKey(),
            ], [
                'run-email' => ['template' => 'welcome'],
            ])
            ->assertOk()
            ->assertJsonSchema('schemas/services/email.json');

        Mail::assertSent(SendMail::class);
    }
}
