<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Commercial;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\SubmitApplication;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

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
    public function it_correctly_maps_the_commercial_application(
        string $applicationType
    ): void {
        $calc = $this->application->calculation;
        $calc->application_type = $applicationType;
        $calc->save();

        $submitApplication = SubmitApplication::fromApplicationQuote($this->application, $this->quoteResponse())->toArray();

        $this->assertMatchesJsonSnapshot($submitApplication);
        $this->assertArrayHasKey('applicants', $submitApplication);
        $this->assertSame((string) Yesno::yes(), $submitApplication['privacy_disclosure']);
        $this->assertSame((string) YesNo::yes(), $submitApplication['decision_disclosure']);
    }

    public function applicationTypeProvider(): array
    {
        return [
            'Commercial_Company' => ['Commercial - Company'],
            'Commercial_Partnership' => ['Commercial - Partnership'],
            'Commercial_Trust_Individual_Trustee' => ['Commercial - Trust - Individual Trustee'],
            'Commercial_Trust_Company_Trustee' => ['Commercial - Trust - Company Trustee'],
        ];
    }
}
