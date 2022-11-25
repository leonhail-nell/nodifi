<?php

namespace Tests\Feature\Services\LixiTransaction;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Income;
use App\User;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Services
 */
class IncomeTest extends TenantedTestCase
{
    /**
     * @test
     * @dataProvider applicationIncomeProvider
     */
    public function it_handles_applicant_income(string $package, string $kind, string $resource, int $count)
    {
        /** @var \App\User $actor */
        $actor = tap($this->resolveActor('admin'), function (User $actor) {
            Passport::actingAs($actor);

            $actor->load('groups');
        });

        FactoryHelpers::factory('users')->state('active')->create([
            'email' => 'chris.sims@nodifi.test',
        ])->groups()->attach($actor->groups->first());

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture("lixi/package/{$package}"),
                'groups' => [
                    'id' => $actor->groups->first()->getKey(),
                ],
                'users' => [
                    'id' => $actor->getKey(),
                ],
            ])
            ->assertCreated();

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')
            ->with('incomes', "{$resource}.incomes")
            ->firstWhere('guid', $response->json('application.guid'));

        // Ensure the income is attached to the application
        $this->assertSame($count, $application->incomes->where('kind_id', $kind)->count());

        // Ensure the income is attached to the resource
        $this->assertSame($count, $application->{$resource}->filter(function ($resource) use ($kind) {
            return $resource->incomes->contains('kind_id', $kind);
        })->count());
    }

    /** @test */
    public function it_handles_real_estate_income()
    {
        /** @var \App\User $actor */
        $actor = tap($this->resolveActor('admin'), function (User $actor) {
            Passport::actingAs($actor);

            $actor->load('groups');
        });

        FactoryHelpers::factory('users')->state('active')->create([
            'email' => 'chris.sims@nodifi.test',
        ])->groups()->attach($actor->groups->first());

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'groups' => [
                    'id' => $actor->groups->first()->getKey(),
                ],
                'users' => [
                    'id' => $actor->getKey(),
                ],
            ])
            ->assertCreated();

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')
            ->with('people.incomes')
            ->firstWhere('guid', $response->json('application.guid'));

        // Ensure the income is attached to the person
        $this->assertSame(1, $application->people->filter(function ($person) {
            return $person->incomes->contains('kind_id', '12-21');
        })->count());
    }

    /** @test */
    public function it_handles_payg_employer_details()
    {
        /** @var \App\User $actor */
        $actor = tap($this->resolveActor('admin'), function (User $actor) {
            Passport::actingAs($actor);

            $actor->load('groups');
        });

        FactoryHelpers::factory('users')->state('active')->create([
            'email' => 'chris.sims@nodifi.test',
        ])->groups()->attach($actor->groups->first());

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521440'),
                'groups' => [
                    'id' => $actor->groups->first()->getKey(),
                ],
                'users' => [
                    'id' => $actor->getKey(),
                ],
            ])
            ->assertCreated();

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')
            ->with('people.incomes')
            ->firstWhere('guid', $response->json('application.guid'));

        $this->assertTrue($application->people->pluck('incomes')->flatten(1)->contains(function (Income $income) {
            return $income->employment_contact_phone === '0400000111'
                && $income->employer_name === 'Nodifi Pty Ltd'
                && $income->employment_contact_person === 'Nodifi Pty Ltd Mutton';
        }));
    }

    public function applicationIncomeProvider(): iterable
    {
        yield 'PAYG' => ['mycrm-2521440', '12-28', 'people', 1];
        yield 'Self employed' => ['mycrm-2521440', '12-29', 'people', 1];
        yield 'Not employed' => ['mycrm-2521457-not-employed', '12-2', 'people', 1];
        yield 'Company' => ['mycrm-2521439-company-applicant', '12-30', 'businesses', 1];
        yield 'Real estate asset' => ['mycrm-2521439-company-applicant', '12-21', 'assets', 1];
    }
}
