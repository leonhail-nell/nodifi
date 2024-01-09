<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Widget;

use App\Enums\Widget\Target;
use App\Enums\YesNo;
use App\Events\Application\Invited;
use App\Http\Controllers\SalesforceDataController;
use App\Mail\SendMail;
use App\Models\Application\Application;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Kinds\Person;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\LeadPurpose;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Facades\SmsSender;
use App\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\MocksSnowflakes;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;

/**
 * @group Widget
 */
class SubmitControllerTest extends WidgetController
{
    use MocksSnowflakes;

    protected string $routeName = 'widget.submit';

    private User $user;

    private QuoteSetting $quote;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = $this->resolveActor('group_app_manager');

        $this->quote = QuoteSetting::factory()->forJetski()->withQuote()->create([
            'id' => 1234,
            'user_id' => $this->user->id,
        ]);

        static::$params = [
            'quote_id' => $this->quote->id,
            'selected_lender_name' => 'Macquarie',
            'first_name' => 'Basil',
            'last_name' => 'Fawlty',
            'mobile_number' => '0400000000',
            'email' => 'foo@bar.com',
        ];

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));
        Mail::fake();
        SmsSender::fake();
        Event::fake([TriggeredService::class, Invited::class]);
    }

    /**
     * @test
     */
    public function it_submits_an_application(): void
    {
        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$this->resolveSecret(
                tenant()->id,
                $this->user->groups->first()->id,
                $this->user->id
            ),
        ])->assertOk();

        with(Application::with([
            'loan',
            'leads',
            'people',
            'occupancies',
            'incomes',
        ])->first(), function (Application $application) {
            // Application fields.
            $this->assertEquals($this->user->id, $application->owner_user_id);
            $this->assertEquals($this->user->groups->first()->id, $application->group_id);
            $this->assertEquals(ApplicationStage::applicationReview()->value, $application->stage);
            $this->assertEquals(ApplicationStatus::review()->value, $application->status);
            $this->assertEquals(ApplicationTarget::assister()->value, $application->target);

            // Loan fields.
            $loan = $application->loan;
            $this->assertEquals(Loan::individual()->value, $loan->kind_id);
            $this->assertEquals(LoanType::assetFinance()->value, $loan->loan_type);
            $this->assertEquals(LeadPurpose::boatLoan()->value, $loan->lead_purpose);
            $this->assertEquals(YesNo::No->value, $loan->finance_for_business_purposes);
            $this->assertEquals(24, $loan->requested_term_months);
            $this->assertEquals(SaleType::dealer()->value, $loan->sale_type);
            $this->assertEquals('Macquarie', $loan->quoted_lender_selected);
            $this->assertEquals(72, $loan->quoted_term_months);
            $this->assertEquals(520.99, $loan->quoted_monthly_payments);
            $this->assertEquals(30250, $loan->quoted_naf);
            $this->assertEquals(0, $loan->quoted_balloon);
            $this->assertEquals(7, $loan->quoted_base_rate);
            $this->assertEquals(7, $loan->quoted_customer_rate);
            $this->assertEquals(250, $loan->quoted_bank_fees);
            $this->assertEquals(0, $loan->quoted_broker_fee);

            // Lead fields.
            $lead = $application->leads->first();
            $this->assertEquals(1, $application->leads->count());
            $this->assertEquals(ApplicationType::consumerIndividual(), $lead->application_type);
            $this->assertEquals(LoanType::assetFinance(), $lead->loan_type);
            $this->assertEquals(Form::nodifiCx(), $lead->form);
            $this->assertEquals(YesNo::No->value, $lead->finance_for_business_purposes);
            $this->assertEquals(1, $lead->expanded);
            $this->assertEquals('Basil', $lead->person_1_first_name);
            $this->assertEquals('Fawlty', $lead->person_1_last_name);
            $this->assertEquals('foo@bar.com', $lead->person_1_email);
            $this->assertEquals('0400000000', $lead->person_1_mobile);

            // Person fields.
            $person = $application->people->first();
            $this->assertEquals(1, $application->people->count());
            $this->assertEquals(Person::individual()->value, $person->kind_id);
            $this->assertEquals(700, $person->comprehensive_credit_score);
            $this->assertEquals(CreditStatus::noInfringements()->value, $person->credit_status);
            $this->assertEquals(YesNo::No->value, $person->previous_bankrupt);
            $this->assertEquals('Basil', $person->first_name);
            $this->assertEquals('Fawlty', $person->last_name);
            $this->assertEquals('foo@bar.com', $person->email);

            // Occupancy fields.
            $occupancy = $application->occupancies->first();
            $this->assertEquals(1, $application->occupancies->count());
            $this->assertEquals(ResidentialSituation::mortgageOwnerOccupied()->value, $occupancy->residential_situation);
            $this->assertEquals('2023-04-20', $occupancy->start_date->format('Y-m-d'));

            // Income fields.
            $income = $application->incomes->first();
            $this->assertEquals(1, $application->incomes->count());
            $this->assertEquals(EmploymentJobStatus::fullTime()->value, $income->employment_job_status);
            $this->assertEquals(IncomeSituation::current()->value, $income->income_situation);
            $this->assertEquals('2022-04-01', $income->start_date->format('Y-m-d'));

            // Part tree structure.
            $personPart = $person->parentParts->first();
            $this->assertEquals(1, $person->parentParts->count());
            $this->assertEquals($loan->childParts->first()->id, $personPart->id);
            $this->assertEquals(Part::applicant()->value, $personPart->kind_id);

            $submission = $application->assisterSubmissions->first();
            $this->assertEquals(1, $application->assisterSubmissions->count());
            $this->assertEquals(sprintf('fake-sf-Lead-id-%s', $application->id), $submission->external_reference);
            $this->assertEquals(1, $submission->active);
            $this->assertEquals(1, $submission->assister_id);
        });

        Mail::assertNothingSent();
        SmsSender::assertNothingSent();
    }

    /**
     * @test
     */
    public function it_disallows_when_user_is_not_authorised_to_read_quote(): void
    {
        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$this->resolveSecret(
                tenant()->id,
                $this->resolveActor('user')->groups->first()->id,
                $this->resolveActor('user')->id
            ),
        ])->assertForbidden();
    }

    /**
     * @test
     *
     * @dataProvider itHandlesAnInvalidRequestDataProvider
     */
    public function it_handles_an_invalid_request($params, $errorFields): void
    {
        $this->postJson($this->route, $params, [
            'Authorization' => 'Bearer '.$this->resolveSecret(
                tenant()->id,
                $this->user->groups->first()->id,
                $this->user->id
            ),
        ])
            ->assertBadRequest()
            ->tap(fn ($response) => $this->assertEqualsCanonicalizing($errorFields, $response->json()['fields']));
    }

    /**
     * @test
     */
    public function it_invites_applicant_if_target_is_invite(): void
    {
        $group = $this->user->groups->first();
        $group->settings->widget->target = Target::Invite;
        $group->save();

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$this->resolveSecret(
                tenant()->id,
                $this->user->groups->first()->id,
                $this->user->id
            ),
        ])->assertOk();

        Event::assertDispatched(Invited::class,
            fn (Invited $e) => $e->application->is(Application::first())
                && $e->user->is(User::firstWhere('email', 'foo@bar.com'))
        );
        Mail::assertSent(SendMail::class);
        SmsSender::assertNothingSent();
    }

    /**
     * @test
     */
    public function it_saves_as_draft_if_target_is_draft(): void
    {
        $group = $this->user->groups->first();
        $group->settings->widget->target = Target::Draft;
        $group->save();

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$this->resolveSecret(
                tenant()->id,
                $this->user->groups->first()->id,
                $this->user->id
            ),
        ])->assertOk();

        Event::assertNotDispatched(Invited::class);
        Mail::assertSent(function (SendMail $mail) {
            return $mail->data->template === 'emails/templates/users/applicant/new-nodifi-cx-lead';
        });
        SmsSender::assertNothingSent();
    }

    public static function itHandlesAnInvalidRequestDataProvider(): iterable
    {
        yield 'Missing Quote' => [
            [
                'quote_id' => 1233,
                'selected_lender_name' => 'Macquarie',
                'first_name' => 'Bruce',
                'last_name' => 'Banner',
                'mobile_number' => '0412345678',
                'email' => 'bruce@marvel.com',
            ],
            [
                'quote_id',
            ],
        ];

        yield 'Missing Quote Field' => [
            [
                'selected_lender_name' => 'Macquarie',
                'first_name' => 'Bruce',
                'last_name' => 'Banner',
                'mobile_number' => '0412345678',
                'email' => 'bruce@marvel.com',
            ],
            [
                'quote_id',
            ],
        ];

        yield 'Empty Lender Name' => [
            [
                'quote_id' => '1234',
                'selected_lender_name' => '',
                'first_name' => 'Bruce Banner',
                'last_name' => 'Banner',
                'mobile_number' => '0412345678',
                'email' => 'bruce@marvel.com',
            ],
            [
                'selected_lender_name',
            ],
        ];

        yield 'Missing Lender Name' => [
            [
                'quote_id' => '1234',
                'first_name' => 'Brauce',
                'last_name' => 'Banner',
                'mobile_number' => '0412345678',
                'email' => 'bruce@marvel.com',
            ],
            [
                'selected_lender_name',
            ],
        ];

        yield 'Empty First Name' => [
            [
                'quote_id' => '1234',
                'selected_lender_name' => 'Macquarie',
                'first_name' => '',
                'last_name' => 'Banner',
                'mobile_number' => '0412345678',
                'email' => 'bruce@marvel.com',
            ],
            [
                'first_name',
            ],
        ];

        yield 'Missing First Name' => [
            [
                'quote_id' => '1234',
                'selected_lender_name' => 'Macquarie',
                'last_name' => 'Banner',
                'mobile_number' => '0412345678',
                'email' => 'bruce@marvel.com',
            ],
            [
                'first_name',
            ],
        ];

        yield 'Empty Last Name' => [
            [
                'quote_id' => '1234',
                'selected_lender_name' => 'Macquarie',
                'first_name' => 'Bruce',
                'last_name' => '',
                'mobile_number' => '0412345678',
                'email' => 'bruce@marvel.com',
            ],
            [
                'last_name',
            ],
        ];

        yield 'Missing Last Name' => [
            [
                'quote_id' => '1234',
                'selected_lender_name' => 'Macquarie',
                'first_name' => 'Bruce',
                'mobile_number' => '0412345678',
                'email' => 'bruce@marvel.com',
            ],
            [
                'last_name',
            ],
        ];

        yield 'Missing Mobile' => [
            [
                'quote_id' => '1234',
                'selected_lender_name' => 'Macquarie',
                'first_name' => 'Bruce',
                'last_name' => 'Banner',
                'email' => 'bruce@marvel.com',
            ],
            [
                'mobile_number',
            ],
        ];

        yield 'Empty Mobile' => [
            [
                'quote_id' => '1234',
                'selected_lender_name' => 'Macquarie',
                'first_name' => 'Bruce',
                'last_name' => 'Banner',
                'mobile_number' => '',
                'email' => 'bruce@marvel.com',
            ],
            [
                'mobile_number',
            ],
        ];

        yield 'Invalid Mobile' => [
            [
                'quote_id' => '1234',
                'selected_lender_name' => 'Macquarie',
                'first_name' => 'Bruce',
                'last_name' => 'Banner',
                'mobile_number' => 'weeeeeee',
                'email' => 'bruce@marvel.com',
            ],
            [
                'mobile_number',
            ],
        ];

        yield 'Empty Email' => [
            [
                'quote_id' => '1234',
                'selected_lender_name' => 'Macquarie',
                'first_name' => 'Bruce',
                'last_name' => 'Banner',
                'mobile_number' => '0412345678',
                'email' => '',
            ],
            [
                'email',
            ],
        ];

        yield 'Missing Email' => [
            [
                'quote_id' => '1234',
                'selected_lender_name' => 'Macquarie',
                'first_name' => 'Bruce',
                'last_name' => 'Banner',
                'mobile_number' => '0412345678',
            ],
            [
                'email',
            ],
        ];

        yield 'Invalid Email' => [
            [
                'quote_id' => '1234',
                'selected_lender_name' => 'Macquarie',
                'first_name' => 'Bruce',
                'last_name' => 'Banner',
                'mobile_number' => '0412345678',
                'email' => 'yewwwaaaahhh',
            ],
            [
                'email',
            ],
        ];
    }
}
