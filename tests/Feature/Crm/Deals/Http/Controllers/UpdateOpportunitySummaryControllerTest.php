<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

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

it('can update deal conditions with safe html', function () {
    $htmlContent = '<p>This is <strong>bold</strong> text with <br> line breaks and <script>alert("xss")</script> malicious content</p>';

    $application = Application::factory()
        ->withLoan()
        ->create([
            'settlement_docs_req' => null,
            'approval_condition' => null,
        ]);

    actingAs($this->broker)
        ->patchJson(route('api.v2.deals.opportunity-summary.update', [
            'application' => $application->guid,
        ]), [
            'approvalConditions' => $htmlContent,
            'settlementConditions' => $htmlContent,
            'approvalDate' => '2020-06-24T00:00:00.000Z',
        ])
        ->assertOk();

    expect($application->refresh())
        ->settlement_conditions->toBe('<p>This is <strong>bold</strong> text with <br> line breaks and malicious content</p>')
        ->approval_conditions->toBe('<p>This is <strong>bold</strong> text with <br> line breaks and malicious content</p>')
        ->approval_date->toDateString()->toBe('2020-06-24');
});
