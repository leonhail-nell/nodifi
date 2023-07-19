<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Consumer;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\SubmitApplication;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class SubmitApplicationTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider applicationTypeProvider
     */
    public function it_correctly_maps_the_submit_application(
        string $applicationType
    ): void {
        $calc = $this->application->calculation;
        $calc->application_type = $applicationType;
        $calc->save();

        $submitApplication = SubmitApplication::fromApplicationQuote($this->application, $this->quoteResponse())->toArray();

        $this->assertMatchesJsonSnapshot($submitApplication);
        $this->assertArrayHasKey('applicants', $submitApplication);
        $this->assertArrayHasKey('quotation', $submitApplication);
        $this->assertArrayHasKey('financial_statement_application', $submitApplication);
    }

    public function applicationTypeProvider(): array
    {
        return [
            'Consumer_Individual' => ['Consumer - Individual'],
            'Consumer_Individual_NBS' => ['Consumer - Individual - Non Borrowing Spouse'],
            'Consumer_Joint' => ['Consumer - Joint'],
        ];
    }
}
