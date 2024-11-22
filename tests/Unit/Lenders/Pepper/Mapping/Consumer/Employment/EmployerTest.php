<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Employments\Employer;
use App\Lenders\Integrations\Pepper\Enum\Consumer\IndustryType;
use App\Models\Application\Address;
use App\Models\Application\Income;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Pepper', 'Lenders-PepperConsumer');

it('prevents invalid industry', function () {
    $employer = Employer::fromModel(
        Income::factory()->currentPaygEmployment()
            ->for(Address::factory()->business()->create())
            ->make([
                'abn' => '89105230019',
                'nature_of_business' => 'Financial aggregation services',
                'lender_pepper_industry' => 'blah',
            ])
    );

    expect($employer->industry)->toBeNull();
});

it('handles null industry without error', function () {
    $employer = Employer::fromModel(
        Income::factory()->currentPaygEmployment()
            ->for(Address::factory()->business()->create())
            ->make([
                'abn' => '89105230019',
                'nature_of_business' => 'Financial aggregation services',
                'lender_pepper_industry' => null,
            ])
    );

    expect($employer->industry)->toBeNull();
});

it('correctly maps industry enum', function () {
    $employer = Employer::fromModel(
        Income::factory()->currentPaygEmployment()
            ->for(Address::factory()->business()->create())
            ->make([
                'abn' => '89105230019',
                'nature_of_business' => 'Financial aggregation services',
                'lender_pepper_industry' => 'MINING',
            ])
    );

    expect($employer->industry)->toBe(IndustryType::Mining);
});

it('maps current income address', function () {
    $employer = Employer::fromModel(
        Income::factory()->currentPaygEmployment()
            ->for(Address::factory()->business()->create())
            ->make()
    )->toArray();

    expect($employer['address'])
        ->addressLine1->toBe('262 Marion Road')
        ->countryCode->toBe('AUS')
        ->format->toBe('Non Standard')
        ->postcode->toBe('5037')
        ->state->toBe('SA')
        ->suburb->toBe('Netley');
});

it('doesnt maps previous employer address', function () {
    $employer = Employer::fromModel(
        Income::factory()->previous()->make()
    );

    expect($employer->address)->toBeNull();
});
