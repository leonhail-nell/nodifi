<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\DirectDebitBankAccount;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class DirectDebitBankAccountTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_direct_debit_bank_account_object(): void
    {
        $application = Application::factory()->create();
        $loan = $application->loan()->save(
            Loan::factory()->make([
                'bank_account_name' => 'FactoryBank',
                'bank_account_number' => '263692563',
                'bank_bsb_number' => '085436',
            ])
        );

        $this->assertMatchesJsonSnapshot(
            DirectDebitBankAccount::fromModel($loan)->toArray()
        );
    }

    /**
     * @test
     *
     * @dataProvider accountNameValueProvider
     */
    public function it_cleans_bank_account_name_to_acceptable_characters(
        string $accoutName,
        string $expected
    ): void {
        $application = Application::factory()->create();
        $loan = $application->loan()->save(
            Loan::factory()->make([
                'bank_account_name' => $accoutName,
                'bank_account_number' => '263692563',
                'bank_bsb_number' => '085436',
            ])
        );

        $this->assertSame($expected, DirectDebitBankAccount::fromModel($loan)->toArray()['accountName']);
    }

    public function accountNameValueProvider(): iterable
    {
        return [
            'Invalid String' => ['Factory & Bank -+343 Test name', 'Factory  Bank - Test name'],
            'Valid String Only' => ['Factory Name', 'Factory Name'],
            'Invalid String Only' => ['*&%^$#+++_', ''],
        ];
    }
}
