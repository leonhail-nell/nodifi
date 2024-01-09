<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\Broker;
use App\User;
use Tests\Unit\Lenders\Money3\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('correctly maps a broker', function () {
    expect(
        Broker::fromUser(new User([
            'first_name' => 'Testing',
            'last_name' => 'Admin',
        ]))
            ->withBrokerId(123456)
            ->withCompanyId(789123)
            ->toArray()
    )->toMatchSnapshot();
});

it('correctly sets broker id', function () {
    $broker = Broker::fromUser(new User([
        'first_name' => 'Testing',
        'last_name' => 'Admin',
    ]))
        ->withBrokerId(123456)
        ->toArray();

    expect($broker['id'])->toBe(123456);
});

it('correctly sets company id', function () {
    $broker = Broker::fromUser(new User([
        'first_name' => 'Testing',
        'last_name' => 'Admin',
    ]))
        ->withCompanyId(789123)->toArray();

    expect($broker['companyId'])->toBe(789123);
});

it('correctly sets company name', function () {
    $broker = Broker::fromUser(new User([
        'first_name' => 'Testing',
        'last_name' => 'Admin',
    ]))
        ->withCompanyName('Test Company Name')->toArray();

    expect($broker['company'])->toBe('Test Company Name');
});

it('correctly overwrite broker name', function () {
    $broker = Broker::fromUser(new User([
        'first_name' => 'Testing',
        'last_name' => 'Admin',
    ]))
        ->withBrokerName('Onitsuka', 'Tiger')->toArray();

    expect($broker['firstName'])->toBe('Onitsuka');
    expect($broker['lastName'])->toBe('Tiger');
});

it('gets credit officer details when broker name is null', function () {
    $this->application->forceFill([
        'credit_officer_user_id' => 7,
        'target' => 'Assister',
    ])->save();

    $user = tap($this->application->creditOfficer()->first())->update([
        'first_name' => 'Credit',
        'last_name' => 'Officer',
    ]);
    $broker = Broker::fromUser($user)->withBrokerName(null, null)->toArray();

    expect($broker['firstName'])->toBe('Credit');
    expect($broker['lastName'])->toBe('Officer');
});
