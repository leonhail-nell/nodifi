<?php

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\SubmitApplication;
use App\Lenders\Integrations\Pepper\Enum\ApplicationType;
use App\Lenders\Integrations\Pepper\Enum\SupplierType;
use App\Nodifi\Enum\Values\SaleType;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Pepper
 * @group Lenders-Pepper-Mapping
 */
final class SubmitApplicationTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_sets_notes_to_lender(): void
    {
        $this->application->loan->update([
            'submission_comments' => 'This is submission comment to Pepper.',
        ]);

        $details = SubmitApplication::fromApplication($this->application);

        $this->assertSame('This is submission comment to Pepper.', $details->messageToCreditAnalyst);
    }

    /**
     * @test
     *
     * @dataProvider applicationTypeProvider
     */
    public function it_correctly_sets_application_type(string $applicationType): void
    {
        $this->application->loan->update([
            'lender' => [
                'pepper' => [
                    'applicationType' => ApplicationType::$applicationType(),
                ],
            ],
        ]);

        $details = SubmitApplication::fromApplication($this->application);

        $this->assertInstanceOf(ApplicationType::class, $details->applicationType);
        EnumAssertions::assertSameEnum(ApplicationType::$applicationType(), $details->applicationType);
    }

    /**
     * @test
     *
     * @dataProvider supplierTypeProvider
     */
    public function it_correctly_sets_supplier_type(
        string $saleType,
        string $supplierType,
        string $expected
    ): void {
        $this->application->loan->update([
            'sale_type' => (string) SaleType::$saleType(),
        ]);

        $details = SubmitApplication::fromApplication($this->application);

        $this->assertInstanceOf(SupplierType::class, $details->supplierType);
        EnumAssertions::assertSameEnum(SupplierType::$supplierType(), $details->supplierType);
        $this->assertSame($expected, $details->supplierType->value);
    }

    public function applicationTypeProvider(): iterable
    {
        yield 'FullDoc' => ['fullDoc'];
        yield 'FastTrack' => ['fastTrack'];
    }

    public function supplierTypeProvider(): iterable
    {
        yield 'Dealer' => ['dealer', 'assetSupplier', 'AssetSupplier'];
        yield 'Private Sale' => ['privateSale', 'privateSale', 'PrivateSale'];
        yield 'Refinance' => ['refinance', 'refinance', 'Refinance'];
    }
}
