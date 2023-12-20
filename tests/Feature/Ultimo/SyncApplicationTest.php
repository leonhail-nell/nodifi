<?php

namespace Tests\Feature\Ultimo;

use App\Enums\Crm;
use App\Jobs\Ultimo\SyncApplicationToUltimo;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Ultimo\Opportunity;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Support\Facades\Bus;
use Tests\TenantedTestCase;

class SyncApplicationTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @group SalesforceUltimo
     **/
    public function it_syncs_application_information_to_an_opportunity()
    {
        $lender = Lender::firstWhere('slug', 'anz');

        $application = Application::factory()->consumerIndividual()->create([
            'id' => 129,
            'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
        ]);

        $application->loan->forceFill([
            'actual_broker_commission_inc_gst' => 5673.23,
            'actual_lender_id' => $lender->id,
        ])->save();

        $application->refresh();
        $application->loan->refresh();

        SyncApplicationToUltimo::dispatchSync($application);

        $opportunity = Opportunity::firstWhere('NodifiApplicationExternalID__c', (string) $application->id);

        $this->assertEquals($application->loan->actual_naf, $opportunity->NetAmountFinanced__c);
        $this->assertEquals('ANZ', $opportunity->Lender__c);
        $this->assertEquals(5673.23, $opportunity->Amount);
    }

    /**
     * @test
     *
     * @dataProvider crmDataProvider
     */
    public function it_only_syncs_to_ultimo_crm(Crm $crm, bool $sync)
    {
        Bus::fake();

        $lender = Lender::firstWhere('slug', 'anz');

        $application = Application::factory()->consumerIndividual()->create([
            'id' => 129,
            'guid' => '2F2F8F09-8564-4A76-852C-420036EA8627',
        ]);

        $application->loan->forceFill([
            'actual_broker_commission_inc_gst' => 5673.23,
            'actual_lender_id' => $lender->id,
        ])->save();

        $application->group->crm = $crm;
        $application->group->save();

        $application->update(['status' => ApplicationStatus::approved()]);

        $sync ? Bus::assertDispatched(SyncApplicationToUltimo::class) : Bus::assertNotDispatched(SyncApplicationToUltimo::class);

    }

    public function crmDataProvider(): iterable
    {
        yield [
            'crm' => Crm::MyCRM,
            'sync' => false,
        ];

        yield [
            'crm' => Crm::Ultimo,
            'sync' => true,
        ];

    }
}
