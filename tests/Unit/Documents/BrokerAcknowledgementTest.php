<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\BrokerAcknowledgement;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(BrokerAcknowledgement::class, function () {
    it('formats data correctly', function () {
        Date::setTestNow('2025-03-05 00:00:00');

        $actor = $this->resolveActor('user');

        /** @var Application $application */
        $application = tap(Application::factory()->owned($actor)->create([
            'id' => '123456',
            'group_id' => Group::factory([
                'name' => 'Bobs Finance House Pty Ltd',
                'abn' => '22233445566',
            ])->create(),
        ]), function (Application $application) {
            $application->loan()->save(
                Loan::factory()->consumerIndividual()->westpac()->create()
            );

            $application->people()->saveMany([
                Person::factory()->applicant()->consumerIndividual()->applicant()->create(),
            ]);

            $application->purchases()->saveMany([
                Purchase::factory()->motorVehicle()->create(),
                Purchase::factory()->heavyVehicle()->create(),
            ]);

            return $application;
        });

        $doc = new BrokerAcknowledgement($application->primaryApplicant());

        expect($doc->data())
            ->title->toBe('123456 - Broker Acknowledgement - Jane Smith - 20250305000000')
            ->toLender->toBe('Westpac')
            ->applicantName->toBe('Jane Smith')
            ->descriptionOfGoods->toBe('2019 TESLA MODEL S TESLA MODEL S PERFORMANCE MY19 UPDATE 5D SEDAN NOT APPLICABLE 0000 ELEC 1 SP AUTOMATIC, 2021 TESLA MODEL Y LONG RANGE MY23 5D WAGON NOT APPLICABLE 0000 ELEC 1 SP AUTOMATIC')
            ->brokerName->toBe($application->loan_writer->name)
            ->brokerAbn->toBe('22233445566');
    });
});
