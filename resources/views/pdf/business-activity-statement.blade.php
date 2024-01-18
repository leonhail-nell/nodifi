@extends('pdf.shared.layout')

@section('head')
    <style>
        .bas-table td {
            padding: 6px;
        }

        .gray-row {
            background-color: #f5f5f5;
        }

        .bold-row {
            font-weight: bold;
        }

        .underlined-row {
            border-bottom: 1px solid #e0e0e0;
        }
    </style>
@endsection

@section('content')
    <div class="page">
        @if ($logoPath)
            <img class="width-auto" style="height: 40px; margin-bottom: 24px;" src="{{ $logoPath }}" />
        @endif

        <div style="height: 0;">&nbsp;</div>

        <div class="font-bold" style="font-size: 20px; margin-bottom: 8px;">Business Activity Statement Calculator</div>

        <div class="font-bold color-light-gray" style="font-size: 14px; margin-bottom: 16px;">{{ $name }}</div>

        <div class="color-gray" style="font-size: 7px; margin-bottom: 16px;">{{ $description }}</div>

        <table class="bas-table color-gray" style="font-size: 7px; width: 100%;">
            <tr class="gray-row underlined-row bold-row">
                <td>Item</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">Quarter {{ $i + 1 }}</td>
                @endforeach

                <td class="text-right">Total</td>
            </tr>

            <tr class="underlined-row">
                <td>End Date</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->endDate->format('d/m/Y') }}</td>
                @endforeach

                <td></td>
            </tr>

            <tr class="underlined-row bold-row">
                <td>Bas Item</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td></td>
                @endforeach

                <td></td>
            </tr>

            <tr class="underlined-row">
                <td>Total Sales</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->totalSales->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->totalSales->toDollars() }}</td>
            </tr>

            <tr class="underlined-row">
                <td>GST on Sales</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->gstOnSales->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->gstOnSales->toDollars() }}</td>
            </tr>

            <tr class="underlined-row bold-row">
                <td>Sales Net of GST</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->salesNetOfGst->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->salesNetOfGst->toDollars() }}</td>
            </tr>

            <tr class="underlined-row bold-row">
                <td>Less</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right"></td>
                @endforeach

                <td class="text-right"></td>
            </tr>

            <tr class="underlined-row">
                <td>Non-Capital / Capital Purchases</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->totalPurchases->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->totalPurchases->toDollars() }}</td>
            </tr>

            <tr class="underlined-row">
                <td>GST on Purchases</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->gstOnPurchases->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->gstOnPurchases->toDollars() }}</td>
            </tr>

            <tr class="underlined-row bold-row">
                <td>Purchases Net of GST</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->purchasesNetOfGst->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->purchasesNetOfGst->toDollars() }}</td>
            </tr>

            <tr class="underlined-row">
                <td>Adjustments (Net of GST)</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->adjustments->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->adjustments->toDollars() }}</td>
            </tr>

            <tr class="underlined-row">
                <td>Salaries & Wages</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->salariesAndWages->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->salariesAndWages->toDollars() }}</td>
            </tr>

            <tr class="underlined-row bold-row">
                <td>Total Expenses Net of GST</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->totalExpensesNetOfGst->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->totalExpensesNetOfGst->toDollars() }}</td>
            </tr>

            <tr class="underlined-row bold-row gray-row">
                <td>BAS Profit</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->basProfit->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->basProfit->toDollars() }}</td>
            </tr>
        </table>
    </div>
@endsection
