<?php

declare(strict_types=1);

namespace Database\Seeders\Tenant\App;

use App\Models\Application\Formula;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class FormulaSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        Formula::query()->truncate();

        $now = Date::now();

        Formula::insert([
            [
                'id' => 1,
                'title' => 'Gross Margin',
                'subtitle' => null,
                'formula' => 'Operating Revenue - Cost of Goods Sold',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'title' => 'Net Profix after Tax',
                'subtitle' => null,
                'formula' => 'Net Profit Before Tax - Tax Paid',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'title' => 'EBITDA',
                'subtitle' => 'Earnings Before Interest, Taxes, Depreciation and Amortisation',
                'formula' => 'Net Profit Before Tax + Interest Paid + Depreciation & Amortisation + Total Income Expense Adjustments',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'title' => 'EBITDAO',
                'subtitle' => 'Earnings Before Interest, Taxes, Depreciation, Amortisation and Owners Salary Adjustment',
                'formula' => 'Net Profit Before Tax + Interest Paid + Depreciation & Amortisation + Total Income Expense Adjustments + Owners Salary Adjustment',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 5,
                'title' => 'Total Existing Lending',
                'subtitle' => null,
                'formula' => 'Loans Current + Loans Non Current',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 6,
                'title' => 'Revenue Growth %',
                'subtitle' => null,
                'formula' => '( Operating Revenue - Previous Year Operating Revenue ) ÷ Operating Revenue',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 7,
                'title' => 'Gross Profit Margin %',
                'subtitle' => null,
                'formula' => 'Gross Margin ÷ Operating Revenue',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 8,
                'title' => 'Net Profit Margin %',
                'subtitle' => null,
                'formula' => 'Net Profile Before Tax ÷ Operating Revenue',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 9,
                'title' => 'Return on Total Assets %',
                'subtitle' => null,
                'formula' => 'Net Profit Before Tax ÷ ( ( Previous Year Total Assets + Total Assets ) ÷ 2 )',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 10,
                'title' => 'Return on Total Equity %',
                'subtitle' => null,
                'formula' => 'Profit After Tax ÷ ( ( Total Assets - Total Liabilities ) + ( Previous Year Total Assets - Previous Year Total Liabilities ) ÷ 2 )',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 11,
                'title' => 'Receivable Days',
                'subtitle' => 'Note: Reporting days for 12 months = 365. Otherwise = Months * 30.41666666',
                'formula' => '( Inventory ÷ Cost of Goods Sold ) x Reporting Days',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 12,
                'title' => 'Payable Days',
                'subtitle' => 'Note: Reporting days for 12 months = 365. Otherwise = Months * 30.41666666',
                'formula' => '( Accounts Payable ÷ Cost of Goods Sold ) x Reporting Days',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 13,
                'title' => 'Working Capital Days',
                'subtitle' => null,
                'formula' => '( Receivable Days + Inventory Days - Payables Days )',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 14,
                'title' => 'Cash Received from Customers',
                'subtitle' => null,
                'formula' => 'Operating Revenue + Previous Year Accounts Receivable - Accounts Receivable',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 15,
                'title' => 'Cash Paid to Suppliers',
                'subtitle' => null,
                'formula' => '( Cost of Goods Sold + Previous Year Accounts Payable - Accounts Payable ) + ( Inventory - Previous Year Inventory )',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 16,
                'title' => 'Gross Cash Margin',
                'subtitle' => null,
                'formula' => 'Cash Received from Customers - Cash Paid to Suppliers',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 17,
                'title' => 'Difference Between EBITDA & Profit',
                'subtitle' => null,
                'formula' => 'Net Cash Profit - EBITDA',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 18,
                'title' => 'Difference Between EBITDAO & Profit',
                'subtitle' => null,
                'formula' => 'Net Cash Profit - EBITDAO',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 19,
                'title' => 'Debt to Assets',
                'subtitle' => null,
                'formula' => 'Total Existing Lending ÷ Total Assets',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 20,
                'title' => 'Debt to Equity',
                'subtitle' => null,
                'formula' => 'Total Existing Lending ÷ ( Total Assets - Total Liabilities )',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 21,
                'title' => 'Debt to EBITDA',
                'subtitle' => null,
                'formula' => 'Total Existing Lending ÷ EBITDA',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 22,
                'title' => 'Debt to EBITDAO',
                'subtitle' => null,
                'formula' => 'Total Existing Lending ÷ EBITDAO',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 23,
                'title' => 'Interest Cover (ICR) from EBITDA',
                'subtitle' => null,
                'formula' => '( EBITDA - Depreciation & Amortisation ) ÷ Interest',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 24,
                'title' => 'Interest Cover (ICR) From EBITDAO',
                'subtitle' => null,
                'formula' => '( EBITDAO - Deprecation & Amortisaion ) ÷ Interest',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 25,
                'title' => 'Adjusted EBITDA',
                'subtitle' => null,
                'formula' => 'EBITDA + Normalisation Adjustments (+/-)',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 26,
                'title' => 'Adjusted EBITDAO',
                'subtitle' => null,
                'formula' => 'EBITDAO + Normalisation Adjustments (+/-)',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 27,
                'title' => 'Indicative Valuation from EBITDA',
                'subtitle' => null,
                'formula' => 'Adjusted EBITDA x EBITDA Multiplier',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 28,
                'title' => 'Indicative Valuation from EBITDAO',
                'subtitle' => null,
                'formula' => 'Adjusted EBITDAO x EBITDAO Multiplier',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 29,
                'title' => 'Indicative Valuation - Ave. EBITDA',
                'subtitle' => null,
                'formula' => 'Rounded ( Sum Indicative Valuation / Count of Reporting Periods )',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 30,
                'title' => 'Indicative Valuation - Ave. EBITDAO',
                'subtitle' => null,
                'formula' => 'Rounded ( Sum Indicative Valuation / Count of Reporting Periods )',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 31,
                'title' => 'Debt to EBITDA',
                'subtitle' => null,
                'formula' => 'Total Existing Lending ÷ EBITDA',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 32,
                'title' => 'Debt to EBITDAO',
                'subtitle' => null,
                'formula' => 'Total Existing Lending ÷ EBITDAO',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 33,
                'title' => 'Debt Service Cover (DSC) from EBITDA',
                'subtitle' => null,
                'formula' => 'EBITDA ÷ Principal & Interest',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 34,
                'title' => 'Debt Service Cover (DSC) from EBITDAO',
                'subtitle' => null,
                'formula' => 'EBITDAO ÷ Principal & Interest',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 35,
                'title' => 'Total Available For Servicing',
                'subtitle' => null,
                'formula' => 'Net Profit Before Tax + Depreciation + Interest + Owners Salary Adjustment',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
