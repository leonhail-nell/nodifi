<section id="toc-calculator-{{ $calculatorId }}" class="tool-bas-profit-calculator" style="margin-bottom: 2rem;">
        <div class="section-header no-page-break section-header-tool">
        @if ($logoPath)
            <img style="width: 165px; height: 80px; object-fit: contain; object-position: left center; display: block;" src="@inlinedImage($logoPath)" />
        @endif
        <h2>Business Activity Statement Profit Calculator</h2>
        <p>{{ $calculatorName }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>&nbsp;</th>

                @foreach($output->quarterlyTotals as $quarter)
                    <th class="text-right" style="width: 100px">Quarter</th>
                @endforeach

                <th class="text-right" style="width: 100px">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>&nbsp;</td>

                @foreach($output->quarterlyTotals as $quarter)
                    <td class="text-right" style="width: 100px">
                        {{ $quarter->endDate->subMonths(2)->format('M') }} -
                        {{ $quarter->endDate->format('M') }}
                    </td>
                @endforeach

                <td class="text-right">&nbsp;</td>
            </tr>

            <tr>
                <td class="strong" colspan="6">Income</td>
            </tr>
            <tr>
                <td>Total Sales Ex GST</td>

                @foreach($output->quarterlyTotals as $quarter)
                    <td class="text-right">{{ $quarter->totalSalesExGst->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $output->totals->totalSalesExGst->toDollars() }}</td>
            </tr>
            <tr>
                <td>GST on Sales</td>

                @foreach($output->quarterlyTotals as $quarter)
                    <td class="text-right">{{ $quarter->gstOnSales->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $output->totals->gstOnSales->toDollars() }}</td>
            </tr>
            <tr class="table-space-after">
                <td class="strong">Sales Inc GST</td>

                @foreach($output->quarterlyTotals as $quarter)
                    <td class="strong text-right">{{ $quarter->salesIncGst->toDollars() }}</td>
                @endforeach

                <td class="strong text-right">{{ $output->totals->salesIncGst->toDollars() }}</td>
            </tr>

            <tr>
                <td class="strong" colspan="6">Expenses</td>
            </tr>
            <tr>
                <td>Non-Capital / Capital Purchases Ex GST</td>

                @foreach($output->quarterlyTotals as $quarter)
                    <td class="text-right">{{ $quarter->totalPurchasesExGst->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $output->totals->totalPurchasesExGst->toDollars() }}</td>
            </tr>
            <tr>
                <td>GST on purchases</td>

                @foreach($output->quarterlyTotals as $quarter)
                    <td class="text-right">{{ $quarter->gstOnPurchases->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $output->totals->gstOnPurchases->toDollars() }}</td>
            </tr>
            <tr>
                <td class="strong">&nbsp; &nbsp;Purchases Inc GST</td>

                @foreach($output->quarterlyTotals as $quarter)
                    <td class="strong text-right">{{ $quarter->purchasesIncGst->toDollars() }}</td>
                @endforeach

                <td class="strong text-right">{{ $output->totals->purchasesIncGst->toDollars() }}</td>
            </tr>
            <tr>
                <td>Adjustments (Ex GST)</td>

                @foreach($output->quarterlyTotals as $quarter)
                    <td class="text-right">{{ $quarter->adjustments->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $output->totals->adjustments->toDollars() }}</td>
            </tr>
            <tr>
                <td>Salary &amp; Wages</td>

                @foreach($output->quarterlyTotals as $quarter)
                    <td class="text-right">{{ $quarter->salariesAndWages->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $output->totals->salariesAndWages->toDollars() }}</td>
            </tr>
            <tr class="table-space-after">
                <td class="strong">Total Expenses Ex GST</td>

                @foreach($output->quarterlyTotals as $quarter)
                    <td class="strong text-right">{{ $quarter->totalExpensesExGst->toDollars() }}</td>
                @endforeach

                <td class="strong text-right">{{ $output->totals->totalExpensesExGst->toDollars() }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <th>BAS Profit</th>

                @foreach($output->quarterlyTotals as $quarter)
                    <th class="text-right">{{ $quarter->basProfit->toDollars() }}</td>
                @endforeach

                <th class="text-right">{{ $output->totals->basProfit->toDollars() }}</td>
            </tr>
        </tfoot>
    </table><!-- /.table -->
</section><!-- /.tool-bas-profit-calculator -->
