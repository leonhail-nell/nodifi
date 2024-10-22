<table class="table">
    <thead>
        <tr>
            <th>&nbsp;</th>

            @foreach($scorecard->periods as $period)
                <th class="text-right" style="width: 100px">{{ $period->year }}</th>
            @endforeach
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>Data Type</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->dataType->value }}</td>
            @endforeach
        </tr>

        <tr>
            <td>Number of Months</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->numberOfMonths }}</td>
            @endforeach
        </tr>

        <tr>
            <td colspan="5" class="strong">
                Profit and Loss
            </td>
        </tr>

        <tr>
            <td>Operating Revenue</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->operatingRevenue->toDollars() }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Cost of Goods Sold</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->costOfGoodsSold->toDollars() }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Gross Margin</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->grossMargin->toDollars() }}</td>
            @endforeach
        </tr>
        <tr class="table-space-after">
            <td class="strong">Net Profit Before Tax</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right strong">{{ $period->netProfitBeforeTax->toDollars() }}</td>
            @endforeach
        </tr>

        <tr>
            <td colspan="5" class="strong">
                Normalisation Adjustments
            </td>
        </tr>
        <tr>
            <td>Tax Paid</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->taxPaid->toDollars() }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Net Profit After Tax</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->netProfitAfterTax->toDollars() }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Interest Paid</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->interestPaid->toDollars() }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Depreciation &amp; Amortisation</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->depreciationAmount->toDollars() }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Total Income/(Expense) Adjustments*</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->totalIncomeExpenseAdjustments->toDollars() }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Owners&apos; Salary Adjustment (+/-)</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->ownersSalaryAdjustments->toDollars() }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Dividends</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->dividends->toDollars() }}</td>
            @endforeach
        </tr>
        <tr class="table-space-after">
            <td>EBITDAO</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->ebitdao->toDollars() }}</td>
            @endforeach
        </tr>

        <tr>
            <td colspan="5" class="strong">
                Balance Sheet
            </td>
        </tr>
        <tr>
            <td class="strong">Total Assets</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right strong">{{ $period->balanceSheet?->totalAssets->toDollars() ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Cash</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->balanceSheet?->cash->toDollars() ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Accounts Receivable</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->balanceSheet?->accountsReceivable->toDollars() ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Inventory</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->balanceSheet?->inventory->toDollars() ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Fixed Assets</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->balanceSheet?->fixedAssets->toDollars() ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Total Current Assets</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->balanceSheet?->totalCurrentAssets->toDollars() ?: '-' }}</td>
            @endforeach
        </tr>
        <tr class="table-space-after">
            <td class="strong">Total Liabilities</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right strong">{{ $period->balanceSheet?->totalLiabilities->toDollars() ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Accounts Payable</td>
            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->balanceSheet?->accountsPayable->toDollars() ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Total Current Liabilities</td>
            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->balanceSheet?->totalCurrentLiabilities->toDollars() ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td colspan="5" class="strong">
                Lending (Included in Total Liabilities)
            </td>
        </tr>
        <tr>
            <td>Loans - Current</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->lending?->currentLoans->toDollars() ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Loans - Non Current</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->lending?->nonCurrentLoans->toDollars() ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Total Existing Lending</td>

            @foreach($scorecard->periods as $period)
                <td class="text-right">{{ $period->lending?->totalExistingLending->toDollars() ?: '-' }}</td>
            @endforeach
        </tr>
    </tbody>
</table><!-- /.table -->
