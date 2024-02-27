@extends('pdf.shared.layout')

@section('head')
    <style>
        .bas-table td {
            padding: 8px;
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
        .indent {
            padding-left: 6px;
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
            <tr class="gray-row bold-row">
                <td></td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">Quarter</td>
                @endforeach

                <td class="text-right">Total</td>
            </tr>

            <tr>
                <td></td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">
                        {{ ['Jan - Mar', 'Apr - Jun', 'Jul - Sep', 'Oct - Dec'][\Illuminate\Support\Facades\Date::parse($quarter->endDate)->quarter - 1] }}
                    </td>
                @endforeach

                <td></td>
            </tr>

            <tr class="underlined-row bold-row">
                <td>Income</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td></td>
                @endforeach

                <td></td>
            </tr>

            <tr class="underlined-row">
                <td>Total Sales Ex Gst</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->totalSalesExGst->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->totalSalesExGst->toDollars() }}</td>
            </tr>

            <tr class="underlined-row">
                <td>GST on Sales</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->gstOnSales->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->gstOnSales->toDollars() }}</td>
            </tr>

            <tr class="bold-row">
                <td>
                    <div class="indent">
                        Sales Inc GST
                    </div>
                </td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->salesIncGst->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->salesIncGst->toDollars() }}</td>
            </tr>

            <tr class="underlined-row bold-row">
                <td>Expenses</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right"></td>
                @endforeach

                <td class="text-right"></td>
            </tr>

            <tr class="underlined-row">
                <td>Non-Capital / Capital Purchases</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->totalPurchasesExGst->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->totalPurchasesExGst->toDollars() }}</td>
            </tr>

            <tr class="underlined-row">
                <td>GST on Purchases</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->gstOnPurchases->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->gstOnPurchases->toDollars() }}</td>
            </tr>

            <tr class="underlined-row bold-row">
                <td>
                    <div class="indent">
                        Purchases Inc GST
                    </div>
                </td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->purchasesIncGst->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->purchasesIncGst->toDollars() }}</td>
            </tr>

            <tr class="underlined-row">
                <td>Adjustments (Ex GST)</td>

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

            <tr class="bold-row">
                <td>Total Expenses Ex GST</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->totalExpensesExGst->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->totalExpensesExGst->toDollars() }}</td>
            </tr>

            <tr class="bold-row gray-row">
                <td>BAS Profit</td>

                @foreach($calculations->quarterlyTotals as $i => $quarter)
                    <td class="text-right">{{ $quarter->basProfit->toDollars() }}</td>
                @endforeach

                <td class="text-right">{{ $calculations->totals->basProfit->toDollars() }}</td>
            </tr>
        </table>
    </div>
@endsection
