<?php

namespace Tests\Unit\Lixi\Type;

use App\Nodifi\Lixi\Enum\Contracts\ExpenseIdentifier;
use App\Nodifi\Lixi\Enum\HousingStatus;
use App\Nodifi\Lixi\Enum\OtherCommitmentCategory;
use PHPUnit\Framework\TestCase;

/**
 * @group Lixi
 * @group Lixi-Type
 */
class AccommodationExpenseTest extends TestCase
{
    public static function accommodationExpenseProvider(): iterable
    {
        yield 'Board' => [OtherCommitmentCategory::board(), true];

        yield 'Boarding' => [HousingStatus::boarding(), true];

        yield 'Caravan' => [HousingStatus::caravan(), true];

        yield 'Child Maintenance' => [OtherCommitmentCategory::childMaintenance(), false];

        yield 'Child and Spousal Maintenance' => [OtherCommitmentCategory::childAndSpousalMaintenance(), false];

        yield 'Other committment' => [OtherCommitmentCategory::other(), false];

        yield 'Other housing status' => [HousingStatus::other(), true];

        yield 'Own Home Mortgage' => [HousingStatus::ownHomeMortgage(), true];

        yield 'Own Home' => [HousingStatus::ownHome(), true];

        yield 'Rent' => [OtherCommitmentCategory::rent(), true];

        yield 'Renting' => [HousingStatus::renting(), true];

        yield 'Supplied by Employer' => [HousingStatus::suppliedByEmployer(), true];

        yield 'With Parents' => [HousingStatus::withParents(), true];
    }

    /**
     * @test
     *
     * @dataProvider accommodationExpenseProvider
     */
    public function it_identifies_an_accommodation_expense(ExpenseIdentifier $type, bool $expectation): void
    {
        $this->assertSame($expectation, $type->isAccommodationExpense());
    }
}
