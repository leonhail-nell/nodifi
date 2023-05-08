<?php

namespace Tests\Unit\Lixi\Enum;

use App\Nodifi\Lixi\Enum\LivingExpenseCategory;
use Tests\TestCase;

class LivingExpenseCategoryTest extends TestCase
{
    /** @test */
    public function it_can_handle_expense_categories_by_category(): void
    {
        $this->assertSame(
            'clothingAndPersonalCare',
            LivingExpenseCategory::from('Clothing and personal care')->label
        );
    }

    /** @teest */
    public function it_can_handle_expense_categories_by_mycrm_description()
    {
        $this->assertSame(
            'cinemaConcertsMemberships',
            LivingExpenseCategory::from('Cinema/Concerts/Memberships')
        );
    }
}
