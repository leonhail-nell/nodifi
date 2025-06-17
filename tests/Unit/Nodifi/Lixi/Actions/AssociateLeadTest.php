<?php

namespace Tests\Unit\Nodifi\Lixi\Actions;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Lixi\Actions\AssociateLead;
use App\Nodifi\Lixi\Enum\ApplicantType;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use App\Nodifi\Lixi\Resources\Package;
use App\Nodifi\Lixi\Resources\Package\Content;
use App\Nodifi\Lixi\Resources\Package\Content\Application as LixiApplication;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Introducer;
use App\Nodifi\Lixi\Resources\Package\Publisher;
use App\NodifiCRM\Jobs\PushApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\PushLeadToNodifiCrm;
use App\User;
use Illuminate\Support\Facades\Bus;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

class AssociateLeadTest extends TenantedTestCase
{
    use InvokesActions;

    public function test_loan_options_packages_are_pushed_as_applications()
    {
        $this->withoutDefer();

        Bus::fake();

        $group = Group::factory()->nodifiCrm()->create();
        $application = Application::factory()->create(['group_id' => $group->id]);

        User::factory()->active()->create([
            'email' => 'test@example.com',
        ]);

        $package = new Package([
            'publisher' => new Publisher(['name' => 'LoanOptions']),
            'content' => new Content([
                'application' => new LixiApplication([
                    'personApplicant' => [
                        new PersonApplicant([
                            '@ApplicantType' => ApplicantType::borrower(),
                            'PersonName' => [
                                '@FirstName' => 'Testing',
                                '@Surname' => 'Person',
                            ],
                            'Contact' => [
                                'Mobile' => [
                                    '@Number' => '0498765432',
                                ],
                                'EmailAddress' => [
                                    [
                                        '@Email' => 'testing.person@nodifi.test',
                                    ],
                                ],
                            ],
                        ]),
                    ],
                    'salesChannel' => new SalesChannel([
                        'introducer' => new Introducer(['introducerID' => 'test@example.com']),
                    ]),
                    'loanDetails' => [],
                    'detailedComment' => [],
                ]),
            ]),
        ]);

        $traveler = new LixiTraveler();
        $traveler->setApplication($application);
        $traveler->setLixiPackage(new LixiPackage(['Package' => $package->toArray()]));

        $this->invokeAction(AssociateLead::class, $traveler);

        Bus::assertNotDispatched(PushApplicationToNodifiCrm::class);
        Bus::assertDispatched(PushLeadToNodifiCrm::class);
    }

    public function test_non_loan_options_packages_are_pushed_as_leads()
    {
        $this->withoutDefer();

        Bus::fake();

        $group = Group::factory()->nodifiCrm()->create();
        $application = Application::factory()->create(['group_id' => $group->id]);

        User::factory()->active()->create([
            'email' => 'test@example.com',
        ]);

        $package = new Package([
            'publisher' => new Publisher(['name' => 'OtherPublisher']),
            'content' => new Content([
                'application' => new LixiApplication([
                    'personApplicant' => [
                        new PersonApplicant([
                            '@ApplicantType' => ApplicantType::borrower(),
                            'PersonName' => [
                                '@FirstName' => 'Testing',
                                '@Surname' => 'Person',
                            ],
                            'Contact' => [
                                'Mobile' => [
                                    '@Number' => '0498765432',
                                ],
                                'EmailAddress' => [
                                    [
                                        '@Email' => 'testing.person@nodifi.test',
                                    ],
                                ],
                            ],
                        ]),
                    ],
                    'salesChannel' => new SalesChannel([
                        'introducer' => new Introducer(['introducerID' => 'test@example.com']),
                    ]),
                    'loanDetails' => [],
                    'detailedComment' => [],
                ]),
            ]),
        ]);

        $traveler = new LixiTraveler();
        $traveler->setApplication($application);
        $traveler->setLixiPackage(new LixiPackage(['Package' => $package->toArray()]));

        $this->invokeAction(AssociateLead::class, $traveler);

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
