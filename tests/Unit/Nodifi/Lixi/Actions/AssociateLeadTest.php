<?php

namespace Tests\Unit\Nodifi\Lixi\Actions;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Lixi\Actions\AssociateLead;
use App\Nodifi\Lixi\Resources\Package;
use App\Nodifi\Lixi\Resources\Package\Content;
use App\Nodifi\Lixi\Resources\Package\Content\Application as LixiApplication;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Introducer;
use App\Nodifi\Lixi\Resources\Package\Publisher;
use App\Nodifi\Lixi\Traveler;
use App\NodifiCRM\Jobs\PushApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\PushLeadToNodifiCrm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class AssociateLeadTest extends TestCase
{
    use RefreshDatabase;

    public function test_loan_options_packages_are_pushed_as_applications()
    {
        Bus::fake();

        $group = Group::factory()->create(['uses_nodifi_crm' => true]);
        $application = Application::factory()->create(['group_id' => $group->id]);

        $package = new Package([
            'publisher' => new Publisher(['name' => 'LoanOptions']),
            'content' => new Content([
                'application' => new LixiApplication([
                    'salesChannel' => new SalesChannel([
                        'introducer' => new Introducer(['introducerID' => 'test@example.com']),
                    ]),
                    'loanDetails' => [],
                    'detailedComment' => [],
                ]),
            ]),
        ]);

        $traveler = new Traveler($package, $application);

        $action = new AssociateLead($traveler, new Request());
        $action->execute();

        Bus::assertDispatched(PushApplicationToNodifiCrm::class);
        Bus::assertNotDispatched(PushLeadToNodifiCrm::class);
    }

    public function test_non_loan_options_packages_are_pushed_as_leads()
    {
        Bus::fake();

        $group = Group::factory()->create(['uses_nodifi_crm' => true]);
        $application = Application::factory()->create(['group_id' => $group->id]);

        $package = new Package([
            'publisher' => new Publisher(['name' => 'OtherPublisher']),
            'content' => new Content([
                'application' => new LixiApplication([
                    'salesChannel' => new SalesChannel([
                        'introducer' => new Introducer(['introducerID' => 'test@example.com']),
                    ]),
                    'loanDetails' => [],
                    'detailedComment' => [],
                ]),
            ]),
        ]);

        $traveler = new Traveler($package, $application);

        $action = new AssociateLead($traveler, new Request());
        $action->execute();

        Bus::assertNotDispatched(PushApplicationToNodifiCrm::class);
        Bus::assertDispatched(PushLeadToNodifiCrm::class);
    }

    private function createPersonApplicant(): PersonApplicant
    {
        return new PersonApplicant([
            'firstName' => 'John',
            'lastName' => 'Doe',
            'email' => 'john@example.com',
            'mobile' => '0412345678',
        ]);
    }
}
