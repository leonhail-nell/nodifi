<?php

namespace Tests\Unit\Lixi\Enum;

use App\Nodifi\Lixi\Enum\LiabilityType;
use Tests\TestCase;

class LiabilityTypeTest extends TestCase
{
    /** @test */
    public function it_can_handle_liability_types()
    {
        $this->assertSame(
            'amortisingHomeLoan',
            LiabilityType::from('Amortising Home Loan')->label
        );
    }

    /** @test */
    public function it_can_handle_expense_categories_by_mycrm_description()
    {
        $this->assertSame(
            'ATOCentrelinkDebt',
            LiabilityType::from('ATO Centrelink Debt')->label
        );
    }
}
