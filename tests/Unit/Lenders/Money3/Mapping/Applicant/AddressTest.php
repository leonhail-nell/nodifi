<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address;
use App\Nodifi\Enum\Values\State;
use Tests\Unit\Lenders\Money3\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('correctly maps applicant address', function () {
    expect(
        Address::fromModel($this->application->primaryApplicant()->occupancies->first->isCurrent())->toArray(),
    )->toMatchSnapshot();
});

it('removes address if state outside australia', function () {
    $occupancy = $this->application->primaryApplicant()->occupancies->first->isPrevious();
    $occupancy->address->update([
        'state' => (string) State::outsideAustralia(),
    ]);

    $this->assertNotEquals((string) State::outsideAustralia(), data_get(
        Address::fromPerson($this->application->primaryApplicant()), '0.state'
    ));
});
