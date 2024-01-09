<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities\Passport;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('correctly maps passport country', function () {
    $passport = new Passport([
        'country' => 'Australia',
        'number' => 'AB123456',
    ]);

    expect($passport->toArray()['country'])->toBe('australia');
});

it('correctly maps multi word passport country', function () {
    $passport = new Passport([
        'country' => 'New Zealand',
        'number' => 'KI123456',
    ]);

    expect($passport->toArray()['country'])->toBe('new-zealand');
});
