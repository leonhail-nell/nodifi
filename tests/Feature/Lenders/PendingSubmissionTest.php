<?php

namespace Tests\Feature\Lenders;

use App\Enums\LenderSlug;
use App\Lender\Submission\PendingSubmission;
use App\Lender\Submit;
use App\Lenders\Integrations\MoneyPlace\SubmitApplication as SubmitMoneyPlace;
use App\Lenders\Integrations\Morris\SubmitApplication as SubmitMorris;
use App\Lenders\Integrations\NowFinance\SubmitApplication as SubmitNowFinance;
use App\Lenders\Integrations\Pepper\Commercial\SubmitApplication as SubmitPepperCommercial;
use App\Lenders\Integrations\Pepper\Consumer\SubmitApplication as SubmitPepperConsumer;
use App\Lenders\Integrations\Plenti\SubmitApplication as SubmitPlenti;
use App\Lenders\Integrations\SocietyOne\SubmitApplicationFactory as SubmitSocietyOne;
use App\Lenders\Integrations\Wisr\SubmitApplication as SubmitWisr;
use App\Lenders\SubmitsApplications;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

class PendingSubmissionTest extends TenantedTestCase
{
    public static function submissionClassProvider(): iterable
    {
        //
        // Secured submission types
        //

        yield 'Morris - Secured' => [
            LenderSlug::Morris,
            'commercial',
            'secured',
            SubmitMorris::class,
        ];

        yield 'Pepper Commercial - Secured' => [
            LenderSlug::Pepper,
            'commercial',
            'secured',
            SubmitPepperCommercial::class,
        ];

        yield 'Pepper Consumer - Secured' => [
            LenderSlug::Pepper,
            'consumer',
            'secured',
            SubmitPepperConsumer::class,
        ];

        yield 'Plenti Consumer - Secured' => [
            LenderSlug::Plenti,
            'consumer',
            'secured',
            SubmitPlenti::class,
        ];

        yield 'Wisr Consumer - Secured' => [
            LenderSlug::Wisr,
            'consumer',
            'secured',
            SubmitWisr::class,
        ];

        //
        // Unsecured submission types
        //

        yield 'Now Finance Consumer - Unsecured' => [
            LenderSlug::NowFinance,
            'consumer',
            'unsecured',
            SubmitNowFinance::class,
        ];

        yield 'Plenti Consumer - Unsecured' => [
            LenderSlug::Plenti,
            'consumer',
            'unsecured',
            SubmitPlenti::class,
        ];

        yield 'Society One Consumer - Unsecured' => [
            LenderSlug::SocietyOne,
            'consumer',
            'unsecured',
            SubmitSocietyOne::class,
        ];

        yield 'Wisr Consumer - Unsecured' => [
            LenderSlug::Wisr,
            'consumer',
            'unsecured',
            SubmitWisr::class,
        ];

        yield 'MoneyPlace - Unsecured' => [
            LenderSlug::MoneyPlace,
            'consumer',
            'unsecured',
            SubmitMoneyPlace::class,
        ];
    }

    /**
     * @param  class-string<SubmitsApplications>  $loanType
     */
    #[DataProvider('submissionClassProvider')]
    #[Test]
    public function it_resolves_the_correct_submission_class(
        LenderSlug $lender,
        string $applicantType,
        string $loanType,
        string $submissionClass,
    ): void {
        $application = Application::factory()
            ->targetLender()
            ->has(Loan::factory([
                'actual_lender_id' => Lender::where('slug', $lender->value)->value('id'),
            ])->{$applicantType}()->{$loanType}())
            ->create();

        $this->assertSame(
            $submissionClass,
            (new PendingSubmission($application))->submissionClass
        );

        // This is really a wrapper to the underlying factory class, but good to test the access path
        $this->assertSame(
            $submissionClass,
            Submit::loan($application)->submissionClass
        );
    }
}
