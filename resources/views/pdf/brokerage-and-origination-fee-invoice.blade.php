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
                    <img style="width: 120px; height: 45px; object-fit: contain; object-position: left center; display: block;" src="@inlinedImage($logoPath)" />
                </td>
                <td>
                    <p class="text-right font-bold">{{ $businessName }}</p>
                    <p class="text-right text-md">{{ $businessAbn }}</p>
                    <p class="text-right text-md">{{ $businessAddress1 }}</p>
                    <p class="text-right text-md">{{ $businessAddress2 }}</p>
                </td>
            </tr>
        </table>

        <h1 style="padding-bottom: 24px;" class="text-center">Tax Invoice</h1>

        <table style="margin-bottom: 12px;">
            <tr>
                <td colspan="2">
                    <div class="text-md font-bold">INVOICE TO:</div>
                    <div class="text-md color-gray" style="padding-bottom: 10px;">{{ $invoiceToName }}</div>
                    <div class="text-md color-gray">
                      <span style="border-bottom: 1px solid #CCCCCC; display: inline-block; padding: 0 0 5px;">{{ $invoiceToAddress }}</span>
                    </div>
                    @if ($invoiceToAbn)
                        <div class="text-md color-gray">ABN: {{ $invoiceToAbn }}</div>
                    @endif
                    <div style="margin-bottom: 12px;"></div>
                    <div class="text-md font-gray">Client: {{ $clientName ?: '-' }}</div>
                    <div class="text-md font-gray">Address: {{ $clientAddress ?: '-'}}</div>
                </td>
                <td>
                    <div class="text-md font-bold">INVOICE DATE:</div>
                    <div class="text-md color-gray">{{ $invoiceDate }}</div>
                    <div style="margin-bottom: 12px;"></div>
                    <div class="text-md font-bold">INVOICE NUMBER:</div>
                    <div class="text-md color-gray">{{ $referenceNumber }}</div>
                </td>
            </tr>
        </table>

        <table style="margin-bottom: 24px;">
            <tr>
                <td colspan="2">
                    <div class="text-md font-gray">Finance Type:  {{ $financeType ?: '-' }}</div>
                    <div class="text-md font-gray">Term: {{ $loanTerm }}</div>
                    <div class="text-md font-gray">Lender Reference: {{ $lenderReference }}</div>
                    <div class="text-md font-gray">Wholesale Rate: {{ $wholeSaleRate }}</div>
                    <div class="text-md font-gray">Amount Finance: {{ $amountFinanced }}</div>

                </td>
            </tr>
        </table>

        <table style="margin-bottom: 24px;" class="text-md">
            <tr class="color-white" style="background-color: #4c4c4c;">
                <td colspan="3" style="padding: 6px">Description</td>
                <td class="text-right" style="padding: 6px">Qty</td>
                <td class="text-right" style="padding: 6px">Unit Price</td>
                <td class="text-right" style="padding: 6px">Amount</td>
            </tr>
            
            @foreach($invoiceItems as $invoice)
                <tr class="color-gray" style="border-bottom: 1px solid #CCCCCC;">
                    <td colspan="3" style="padding: 6px">{{ $invoice['description'] }}</td>
                    <td class="text-right" style="padding: 6px">1</td>
                    <td class="text-right" style="padding: 6px">{{ $invoice['totalExGst'] }}</td>
                    <td class="text-right" style="padding: 6px">{{ $invoice['totalExGst'] }}</td>
                </tr>
            @endforeach
            <tr class="color-gray">
                <td colspan="3"></td>
                <td class="text-right" colspan="2" style="border-right: 1px solid #CCCCCC; padding-right: 12px;">
                  <div class="text-md color-gray" style="padding: 4px">Sub Total ex GST</div>
                  <div class="text-md color-gray" style="padding: 4px">GST</div>
                  <div class="text-md color-gray" style="padding: 4px">TOTAL</div>
                </td>
                <td class="text-right">
                  <div class="text-md color-gray" style="padding: 4px">{{ $invoiceTotals['totalExGst'] }}</div>
                  <div class="text-md color-gray" style="padding: 4px">{{ $invoiceTotals['totalGst'] }}</div>
                  <div class="text-md color-gray" style="padding: 4px">{{ $invoiceTotals['total'] }}</div>
                </td>
            </tr>
        </table>



        <div class="font-bold" style="padding-bottom: 8px;">PAYMENT DETAILS</div>

        <table class="text-md width-half" style="margin-bottom: 24px;">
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

        <div class="text-light-gray text-md">
            Where your system allows, please input the invoice number as the payment reference. Thank you.
        </div>
    </div>
@endsection
