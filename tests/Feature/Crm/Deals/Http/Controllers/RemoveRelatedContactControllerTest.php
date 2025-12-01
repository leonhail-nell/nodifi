<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Crm\RelatedContact;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    actingAs($this->broker);
});

it('fails to remove the related contact when the related individual is not owned by the brokers group', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup()
        ->create();

    $relatedContact = RelatedContact::create([
        'application_id' => $application->id,
        'individual_id' => $individual->id,
    ]);

    deleteJson(
        uri: route('api.v2.deals.related-contacts.destroy', [
            'application' => $application->guid,
            'relatedContact' => $relatedContact->id,
        ])
    )
        ->assertForbidden()
        ->assertJsonPath('message', 'You do not have access to the individual or business to delete the related contact.');
});

it('fails to remove the related contact when the related organisation is not owned by the brokers group', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    $relatedContact = RelatedContact::create([
        'application_id' => $application->id,
        'organisation_id' => $organisation->id,
    ]);

    deleteJson(
        uri: route('api.v2.deals.related-contacts.destroy', [
            'application' => $application->guid,
            'relatedContact' => $relatedContact->id,
        ])
    )
        ->assertForbidden()
        ->assertJsonPath('message', 'You do not have access to the individual or business to delete the related contact.');
});

it('fails to remove the related contact when the related application is not owned by the brokers group', function () {
    $application = Application::factory()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    $relatedContact = RelatedContact::create([
        'application_id' => $application->id,
        'individual_id' => $individual->id,
    ]);

    deleteJson(
        uri: route('api.v2.deals.related-contacts.destroy', [
            'application' => $application->guid,
            'relatedContact' => $relatedContact->id,
        ])
    )
        ->assertForbidden()
        ->assertJsonPath('message', 'You do not have access to the application to delete the related contact.');
});

it('can delete a related contact', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create();

    $relatedContact = RelatedContact::create([
        'application_id' => $application->id,
        'individual_id' => $individual->id,
    ]);

    deleteJson(
        uri: route('api.v2.deals.related-contacts.destroy', [
            'application' => $application->guid,
            'relatedContact' => $relatedContact->id,
        ])
    )->assertNoContent();

    expect($relatedContact->refresh()->trashed())->toBeTrue();
});
