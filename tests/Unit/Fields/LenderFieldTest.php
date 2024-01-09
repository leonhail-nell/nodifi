<?php

namespace Tests\Unit\Fields;

use App\DataTransferObjects\Lender as Fields;
use App\Models\Application as Models;
use Tests\TenantedTestCase;

class LenderFieldTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider lenderFieldsProvider
     *
     * @param  class-string<\App\Models\Model>  $model
     * @param  class-string<\App\DataTransferObjects\Lender>  $lender
     */
    public function it_handles_null_lender_fields(string $model, string $lender)
    {
        $this->assertInstanceOf($lender, $model = $model::factory()->make([
            'lender' => null,
        ])->lender);
    }

    /**
     * @test
     *
     * @dataProvider lenderFieldsProvider
     *
     * @param  class-string<\App\Models\Model>  $model
     * @param  class-string<\App\DataTransferObjects\Lender>  $lender
     */
    public function it_ignores_unmapped_lender_fields(string $model, string $lender)
    {
        $model = $model::factory()->make([
            'lender' => [
                'nonExistent' => [
                    'testing',
                ],
            ],
        ]);

        $this->assertInstanceOf($lender, $model->lender);
        $this->assertFalse(isset($model->lender->nonExistent));
    }

    public static function lenderFieldsProvider(): iterable
    {
        yield 'Business' => [
            Models\Business::class,
            Fields\Business::class,
        ];

        yield 'Income' => [
            Models\Income::class,
            Fields\Income::class,
        ];

        yield 'Loan' => [
            Models\Loan::class,
            Fields\Loan::class,
        ];

        yield 'Liability' => [
            Models\Liability::class,
            Fields\Liability::class,
        ];

        yield 'Purchase' => [
            Models\Purchase::class,
            Fields\Purchase::class,
        ];
    }
}
