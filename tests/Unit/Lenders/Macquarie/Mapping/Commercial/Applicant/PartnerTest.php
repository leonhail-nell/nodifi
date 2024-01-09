<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Partner;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the partner applicant', function () {
    expect(Partner::fromBusiness($this->application->primaryBusiness())->toArray())
        ->toMatchSnapshot();
});

it('must have individual partner', function () {
    $partner = Partner::fromBusiness($this->application->primaryBusiness())->toArray();
    expect($partner)->toHaveKey('individual_partner');
    expect($partner['individual_partner'])->not->toBeEmpty();
});

it('must have address', function () {
    $partner = Partner::fromBusiness($this->application->primaryBusiness())->toArray();
    expect($partner)->toHaveKey('address');
    expect($partner['address'])->not->toBeEmpty();
});
