<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CreditPapers\Data\Responses;

use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\BrokerContactDetailsUserData;
use App\Models\Application\CreditPaper;
use App\User;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('ApplicationForms');

describe(BrokerContactDetailsUserData::class, function () {
    it('computes values from a credit paper', function () {
        $this->seed(CommercialLendingSeeder::class);

        $paper = CreditPaper::first();
        $group = $paper->application->group;
        $group->users()->saveMany([
            User::factory()->create([
                'phone' => '0412345678',
            ]),
            User::factory()->create(),
        ]);
        $users = $paper->application->group->users;

        expect(BrokerContactDetailsUserData::from($paper->application->group->users->first()))
            ->toBeInstanceOf(BrokerContactDetailsUserData::class)
            ->id->toBe($users->first()->id)
            ->name->toBe($users->first()->name)
            ->phone->toBe('0412 345 678')
            ->email->toBe($users->first()->email);
    });
});
