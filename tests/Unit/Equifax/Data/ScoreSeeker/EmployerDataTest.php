<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\EmployerData;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps employer data correctly', function () {
    expect(EmployerData::from(new FakeScoreSeekerRequest))
        ->toArray()->toMatchSnapshot()

        ->employerName->toBe('DATA FISH PTY LTD');
});
