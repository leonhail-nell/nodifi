@extends('pdf.shared.layout')

@section('before')
    @if ($isDraft)
        <div
            class="color-black font-bold"
            style="
                text-transform: uppercase;
                opacity: 0.1;
                font-size: 194px;
                position: absolute;
                top: 300px;
                -webkit-transform: rotate(-60deg);
                -webkit-backface-visibility: hidden;
            ">
            Draft
        </div>
    @endif
@endsection

@section('content')
    <div class="page">
        <table style="margin-bottom: 54px;">
            <tr>
                <td>
                    <img class="width-auto" style="height: 45px;" src="{{ $logoPath }}" />
                </td>
            </tr>
        </table>

        <h1 style="padding-bottom: 24px;">Tax Invoice</h1>

        <table style="margin-bottom: 24px;">
            <tr>
                <td colspan="2">
                    <div class="text-sm font-bold">Invoice To</div>
                    <div class="text-md color-gray" style="padding-bottom: 10px;">{{ $invoiceToName }}</div>
                    <div class="text-md color-gray">{{ $invoiceToAddress }}</div>
                    @if ($invoiceToAbn)
                        <div class="text-md color-gray">ABN: {{ $invoiceToAbn }}</div>
                    @endif
                </td>

                <td>
                    <div class="text-sm font-bold">Invoice Date</div>
                    <div class="text-md color-gray">{{ $invoiceDate }}</div>
                </td>

                <td>
                    <div class="text-sm font-bold">Reference Number</div>
                    <div class="text-md color-gray">{{ $referenceNumber }}</div>
                </td>
            </tr>
        </table>

        <table style="margin-bottom: 24px;" class="text-md">
            <tr class="color-white" style="background-color: #4c4c4c;">
                <td colspan="3" style="padding: 6px">Description</td>
                <td class="text-right" style="padding: 6px">Unit Price</td>
                <td class="text-right" style="padding: 6px">Qty</td>
                <td class="text-right" style="padding: 6px">Amount</td>
            </tr>

            <tr class="color-gray" style="border-bottom: 1px solid #CCCCCC;">
                <td colspan="3" style="padding: 6px">{{ $lineItemDescription }}</td>
                <td class="text-right" style="padding: 6px">{{ $totalExGst }}</td>
                <td class="text-right" style="padding: 6px">1</td>
                <td class="text-right" style="padding: 6px">{{ $totalExGst }}</td>
            </tr>

            <tr class="color-gray">
                <td colspan="3" style="padding: 6px"></td>
                <td class="text-right" colspan="2" style="padding: 6px">Subtotal ex GST</td>
                <td class="text-right" style="padding: 6px">{{ $totalExGst }}</td>
            </tr>

            <tr class="color-gray">
                <td colspan="3" style="padding: 6px"></td>
                <td class="text-right" colspan="2" style="padding: 6px">GST</td>
                <td class="text-right" style="padding: 6px">{{ $totalGst }}</td>
            </tr>

            <tr class="color-gray">
                <td colspan="3" style="padding: 6px"></td>
                <td class="text-right" colspan="2" class="font-bold" style="padding: 6px">Total</td>
                <td class="text-right" style="padding: 6px">{{ $total }}</td>
            </tr>
        </table>

        <div class="font-bold" style="padding-bottom: 8px;">Payment Details</div>

        <table class="text-sm width-half" style="margin-bottom: 8px;">
            <tr>
                <td style="padding-bottom: 2px" class="font-bold">Account Name</td>
                <td class="font-light">{{ $accountName ?? '-' }}</td>
            </tr>

            <tr>
                <td style="padding-bottom: 2px" class="font-bold">BSB</td>
                <td class="font-light">{{ $accountBsb ?? '-' }}</td>
            </tr>

            <tr>
                <td class="font-bold">Account Number</td>
                <td class="font-light">{{ $accountNumber ?? '-' }}</td>
            </tr>
        </table>

        <div class="text-light-gray text-sm">
            Where your system allows, please input the invoice number as the payment reference. Thank you.
        </div>
    </div>
@endsection
