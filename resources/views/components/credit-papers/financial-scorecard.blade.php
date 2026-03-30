<table class="table">
    <thead>
        <tr>
            <th>&nbsp;</th>

            @foreach($periods as $period)
                <th class="text-right" style="width: 100px">{{ $period->year }}</th>
            @endforeach
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>Data Type</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->dataType->value }}</td>
            @endforeach
        </tr>

        <tr>
            <td>Number of Months</td>

            @foreach($periods as $period)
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

            @foreach($periods as $period)
                <td class="text-right">{{ $period->operatingRevenue->toDollars(allowWholeNumber: true) }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Cost of Goods Sold</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->costOfGoodsSold->toDollars(allowWholeNumber: true) }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Gross Profit (Margin)</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->grossProfit->toDollars(allowWholeNumber: true) }} ({{ $period->grossMargin }}%)</td>
            @endforeach
        </tr>
        <tr class="table-space-after">
            <td class="strong">Net Profit Before Tax</td>

            @foreach($periods as $period)
                <td class="text-right strong">{{ $period->netProfitBeforeTax->toDollars(allowWholeNumber: true) }}</td>
            @endforeach
        </tr>

        <tr>
            <td colspan="5" class="strong">
                Normalisation Adjustments
            </td>
        </tr>
        <tr>
            <td>Tax Paid</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->taxPaid->toDollars(allowWholeNumber: true) }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Net Profit After Tax</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->netProfitAfterTax->toDollars(allowWholeNumber: true) }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Interest Paid</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->interestPaid->toDollars(allowWholeNumber: true) }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Depreciation</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->depreciationAmount->toDollars(allowWholeNumber: true) }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Amortisation</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->amortisationAmount->toDollars(allowWholeNumber: true) }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Total Income/(Expense) Adjustments*</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->totalIncomeExpenseAdjustments->toDollars(allowWholeNumber: true) }}</td>
            @endforeach
        </tr>
        @foreach($incomeExpenseAdjustments as $description => $period)
            <tr style="background-color: #fafafa">
                <td class="text-left" style="padding-left: 32px">{{ $description }}</td>
            @foreach($period as $adjustment)
                <td class="text-right bg-gray">{{ $adjustment->amount->toDollars(allowWholeNumber: true) }}</td>
            @endforeach
            </tr>
        @endforeach
        <tr>
            <td>EBITDA</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->ebitda->toDollars(allowWholeNumber: true) }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Owners&apos; Salary Adjustment (+/-)</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->ownersSalaryAdjustments->toDollars(allowWholeNumber: true) }}</td>
            @endforeach
        </tr>
        <tr class="table-space-after">
            <td>Dividends</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->dividends->toDollars(allowWholeNumber: true) }}</td>
            @endforeach
        </tr>

        <tr>
            <td colspan="5" class="strong">
                Balance Sheet
            </td>
        </tr>
        <tr>
            <td class="strong">Total Assets</td>

            @foreach($periods as $period)
                <td class="text-right strong">{{ $period->balanceSheet?->totalAssets->toDollars(allowWholeNumber: true) ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Cash</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->balanceSheet?->cash->toDollars(allowWholeNumber: true) ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Accounts Receivable</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->balanceSheet?->accountsReceivable->toDollars(allowWholeNumber: true) ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Inventory</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->balanceSheet?->inventory->toDollars(allowWholeNumber: true) ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Fixed Assets</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->balanceSheet?->fixedAssets->toDollars(allowWholeNumber: true) ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Total Current Assets</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->balanceSheet?->totalCurrentAssets->toDollars(allowWholeNumber: true) ?: '-' }}</td>
            @endforeach
        </tr>
        <tr class="table-space-after">
            <td class="strong">Total Liabilities</td>

            @foreach($periods as $period)
                <td class="text-right strong">{{ $period->balanceSheet?->totalLiabilities->toDollars(allowWholeNumber: true) ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Accounts Payable</td>
            @foreach($periods as $period)
                <td class="text-right">{{ $period->balanceSheet?->accountsPayable->toDollars(allowWholeNumber: true) ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Total Current Liabilities</td>
            @foreach($periods as $period)
                <td class="text-right">{{ $period->balanceSheet?->totalCurrentLiabilities->toDollars(allowWholeNumber: true) ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td colspan="5" class="strong">
                Lending (Included in Total Liabilities)
            </td>
        </tr>
        <tr>
            <td>Loans - Current</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->lending?->currentLoans->toDollars(allowWholeNumber: true) ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Loans - Non Current</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->lending?->nonCurrentLoans->toDollars(allowWholeNumber: true) ?: '-' }}</td>
            @endforeach
        </tr>
        <tr>
            <td>Total Existing Lending</td>

            @foreach($periods as $period)
                <td class="text-right">{{ $period->lending?->totalExistingLending->toDollars(allowWholeNumber: true) ?: '-' }}</td>
            @endforeach
        </tr>
    </tbody>
</table><!-- /.table -->
