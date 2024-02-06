<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Employments\Employer;
use App\Lenders\Integrations\Pepper\Enum\Consumer\IndustryType;
use App\Models\Application\Income;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Pepper', 'Lenders-PepperConsumer');

it('prevents invalid industry', function () {
    $employer = Employer::fromModel(
        Income::factory()->currentPaygEmployment()->make([
            'abn' => '89105230019',
            'nature_of_business' => 'Financial aggregation services',
            'lender_pepper_industry' => 'blah',
        ])
    );

    expect($employer->industry)->toBeNull();
});

it('handles null industry without error', function () {
    $employer = Employer::fromModel(
        Income::factory()->currentPaygEmployment()->make([
            'abn' => '89105230019',
            'nature_of_business' => 'Financial aggregation services',
            'lender_pepper_industry' => null,
        ])
    );

    expect($employer->industry)->toBeNull();
});

it('correctly maps industry enum', function () {
    $employer = Employer::fromModel(
        Income::factory()->currentPaygEmployment()->make([
            'abn' => '89105230019',
            'nature_of_business' => 'Financial aggregation services',
            'lender_pepper_industry' => 'MINING',
        ])
    );

    expect($employer->industry)->toBe(IndustryType::Mining);
});
