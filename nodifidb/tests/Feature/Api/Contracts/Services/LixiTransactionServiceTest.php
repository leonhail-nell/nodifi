<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\User;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class LixiTransactionServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    /** @test */
    public function it_can_run_lixi_transaction_with_schema_assertion()
    {
        /** @var \App\User $actor */
        Passport::actingAs($actor = $this->resolveActor('admin'));
        $actor->userSetting->update(['attach_to_users_on_applications_created' => 1]);

        /** @var \App\User $user */
        $user = factory(User::class)->state('active')->create();
        $user->groups()->attach($actor->groups->first()->getKey());

        /** @var \App\User $owner */
        $owner = factory(User::class)->state('active')->create([
            'email' => 'chris.sims@nodifi.test',
        ]);
        $owner->groups()->attach($actor->groups->first()->getKey());
        $actor->load('groups');

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'groups' => [
                    'id' => $user->groups->first()->getKey(),
                ],
                'users' => [
                    'id' => $user->getKey(),
                ],
            ])
            ->assertCreated()
            ->assertJsonSchema('schemas/services/lixi-transaction.json');
    }
}
