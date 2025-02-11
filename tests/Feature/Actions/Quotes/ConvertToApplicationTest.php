<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Quotes;

use App\Actions\Quotes\ConvertToApplication;
use App\Models\Application\Application;
use App\Models\Application\QuoteSetting;
use App\User;
use Config;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Snapshots\MatchesSnapshots;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TenantedTestCase;

#[Group('Quotes')]
class ConvertToApplicationTest extends TenantedTestCase
{
    use MatchesSnapshots;

    private ConvertToApplication $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->action = $this->app->make(ConvertToApplication::class);

        $user = $this->resolveActor('admin');
        $user->defaultGroup()->associate($user->groups->first())->save();
    }

    #[Test]
    public function it_converts_an_application_from_a_quote(): void
    {
        $this->assertConvertedApplicationFields(
            $this->action->__invoke(
                QuoteSetting::factory()->withQuote()->forJetski()->create(),
                'Macquarie',
            )
        );
    }

    #[Test]
    public function it_converts_a_commercial_application_from_a_quote(): void
    {
        $this->assertConvertedApplicationFields(
            $this->action->__invoke(
                QuoteSetting::factory()->withQuote()->forJetski()->commercialAsset()->create(),
                'First Mac',
            )
        );
    }

    #[Test]
    public function it_fails_when_a_quote_from_the_selected_lender_is_not_available(): void
    {
        $this->expectException(HttpException::class);

        $this->action->__invoke(
            QuoteSetting::factory()->withQuote()->forJetski()->create(),
            'Free Money inc.',
        );
    }

    #[Test]
    public function it_adds_the_request_user_to_the_application(): void
    {
        $user = User::factory()->create();

        $user->userSetting->update([
            'attach_to_users_on_applications_created' => 1,
        ]);

        $this->action = $this->app->make(ConvertToApplication::class, [
            'request' => Request::create('')->setUserResolver(fn () => $user),
        ]);

        $application = $this->action->__invoke(
            QuoteSetting::factory()->withQuote()->forJetski()->create(),
            'First Mac',
        );

        $this->assertEquals(1, $application->users->count());
        $this->assertTrue($application->users->first()->is($user));
    }

    public function it_adds_the_request_user_to_the_application_when_provisioned_via_nodifi(): void
    {
        Config::set('features.provision_users_via_nodifi.enabled', true);

        $user = User::factory()->create();

        $user->userSetting->update([
            'introducer_support' => true,
        ]);

        $this->action = $this->app->make(ConvertToApplication::class, [
            'request' => Request::create('')->setUserResolver(fn () => $user),
        ]);

        $application = $this->action->__invoke(
            QuoteSetting::factory()->withQuote()->forJetski()->create(),
            'First Mac',
        );

        $this->assertEquals(1, $application->users->count());
        $this->assertTrue($application->users->first()->is($user));
    }

    private function assertConvertedApplicationFields(Application $application): void
    {
        $this->assertEquals(0, $application->users->count());

        $this->assertMatchesSnapshot($application->only([
            'owner_user_id',
            'group_id',
        ]));

        $this->assertMatchesSnapshot($application->loan->only([
            'kind_id',
            'loan_type',
            'lead_purpose',
            'finance_for_business_purposes',
            'lead_loan_amount',
            'requested_required_loan_amount',
            'requested_term_months',
            'sale_type',
            'quoted_lender_selected',
            'quoted_term_months',
            'quoted_monthly_payments',
            'quoted_naf',
            'quoted_balloon',
            'quoted_base_rate',
            'quoted_customer_rate',
            'quoted_bank_fees',
            'quoted_broker_fee',
        ]));

        $this->assertMatchesSnapshot($application->people->first()->only([
            'kind_id',
            'comprehensive_credit_score',
            'credit_status',
            'previous_bankrupt',
            'date_of_birth',
        ]));

        $this->assertMatchesSnapshot($application->occupancies->first()->only([
            'residential_situation',
            'start_date',
        ]));

        $this->assertMatchesSnapshot($application->incomes->first()->only([
            'kind_id',
            'income_situation',
            'employment_job_status',
            'start_date',
        ]));
    }
}
