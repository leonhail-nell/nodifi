@extends('pdf.shared.layout')

@section('head')
    <title>Indicative Finance Quote</title>

    <link href="{{ url('assets/css/pdf.css') }}" rel="stylesheet">
    <link href="{{ url('assets/fonts/inter/inter.css') }}" rel="stylesheet">
@endsection

<!DOCTYPE html>
<html lang=en>
    <head>
        <title>Quote</title>

        <link href="{{ url('assets/css/pdf.css') }}" rel="stylesheet">
        <link href="{{ url('assets/fonts/inter/inter.css') }}" rel="stylesheet">
    </head>
    <body>
        <x-header title="Indicative Finance Quote" :logo="$logoPath" />
        
        <div>
            <div class="row mb-2">
                <div class="col-12">
                    <p class="strong">Quote ID: {{$quoteId}}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-4">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="white-space: nowrap;">Preferred Loan Requirements</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="strong">Loan Type</td>
                                <td class="text-right" style="white-space: nowrap;">{{$quoteSettingData->loanProduct}}</td>
                            </tr>
                            <tr>
                                <td class="strong">Loan Term</td>
                                <td class="text-right">{{$quoteSettingData->termRequested}}</td>
                            </tr>
                            <tr>
                                <td class="strong">Payment Terms</td>
                                <td class="text-right">{{$quoteSettingData->paymentTerms}}</td>
                            </tr>
                            <tr>
                                <td class="strong">Balloon</td>
                                <td class="text-right">{{$quoteSettingData->balloonAmount->toDollars()}}</td>
                            </tr>
                            <tr>
                                <td class="strong">Purchase Price</td>
                                <td class="text-right">{{$quoteSettingData->vehiclePurchasePrice->toDollars()}}</td>
                            </tr>
                            <tr>
                                <td class="strong">Deposit / Trade</td>
                                <td class="text-right">{{$quoteSettingData->deposit ? $quoteSettingData->deposit->toDollars() : $quoteSettingData->tradeValue->toDollars()}}</td>
                            </tr>
                            <tr>
                                <td class="strong">Loan Amount</td>
                                <td class="text-right">{{$quoteSettingData->amountRequired->toDollars()}}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-4" style="padding-left: 45px;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="strong">Purchase Details</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="strong">Asset Type</td>
                                <td class="text-right">{{$quoteSettingData->assetType}}</td>
                            </tr>
                            <tr>
                                <td class="strong">Vendor Type</td>
                                <td class="text-right">{{$quoteSettingData->vendorType}}</td>
                            </tr>
                            <tr>
                                <td class="strong">Condition</td>
                                <td class="text-right">{{$quoteSettingData->vehicleCondition}}</td>
                            </tr>
                            <tr>
                                <td class="strong">Year</td>
                                <td class="text-right">{{$quoteSettingData->vehicleYear}}</td>
                            </tr>
                            @if($quoteSettingData->vehicleMake)
                                <tr>
                                    <td class="strong">Make</td>
                                    <td class="text-right">{{$quoteSettingData->vehicleMake}}</td>
                                </tr>
                            @endif
                            @if($quoteSettingData->vehicleVariant)
                                <tr>
                                    <td class="strong">Variant</td>
                                    <td class="text-right">{{$quoteSettingData->vehicleVariant}}</td>
                                </tr>
                            @endif
                            @if($quoteSettingData->nvic)
                                <tr>
                                    <td class="strong">NVIC</td>
                                    <td class="text-right">{{$quoteSettingData->nvic}}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="col-4">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="strong" colspan="2">Key Information</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="strong" style="white-space: nowrap;">Employment Type</td>
                                <td class="text-right">{{$quoteSettingData->employmentType}}</td>
                            </tr>
                            <tr>
                                <td class="strong" style="white-space: nowrap;">Credit History</td>
                                <td class="text-right">{{$quoteSettingData->creditDefaults}}</td>
                            </tr>
                            <tr>
                                <td class="strong" style="white-space: nowrap;">Previous Bankrupt</td>
                                <td class="text-right">{{$quoteSettingData->previousBankrupt}}</td>
                            </tr>
                            <tr>
                                <td class="strong" style="white-space: nowrap;">Residential Status</td>
                                <td class="text-right">{{$quoteSettingData->residentialStatus}}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 15%">Lender</th>
                                <th style="width: 10%">Loan Term</th>
                                <th class="text-right" style="width: 15%">Customer Rate</th>
                                <th class="text-right" style="width: 17%">Balloon Payment</th>
                                <th class="text-right" style="width: 10%">Bank Fees</th>
                                <th class="text-right" style="width: 15%">Origination Fee</th>
                                <th class="text-right" style="width: 17%">Monthly Payment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($quoteSettingData->selectedLenders->count() !== 0)
                                @foreach($quoteSettingData->selectedLenders as $lender)
                                  <tr>
                                      <td>
                                          @if (file_exists('assets/lender/img/'.$lender->logoClass.'.png'))
                                          <img src="{{ url('assets/lender/img/'.$lender->logoClass.'.png') }}" class="height-auto" style="max-height: 12px; max-width: 70px;">
                                          @elseif(file_exists('assets/lender/img/'.$lender->logoClass.'.svg'))
                                          <img src="{{ url('assets/lender/img/'.$lender->logoClass.'.svg') }}" class="height-auto" style="max-height: 12px; max-width: 70px;">  
                                          @endif  
                                        </td>
                                      <td>
                                          {{$lender->termInMonths}} Months
                                      </td>
                                      <td class="text-right">
                                          {{$lender->customerRate}}%
                                      </td>
                                      <td class="text-right">
                                          {{$lender->balloon->toDollars()}}
                                      </td>
                                      <td class="text-right">
                                          {{$lender->bankSetupFee->toDollars()}}
                                      </td>
                                      <td class="text-right">
                                          {{$lender->originationFee->toDollars()}}
                                      </td>
                                      <td class="text-right">
                                          {{$lender->monthlyPayment->toDollars()}}
                                      </td>
                                  </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row" style="position: absolute; bottom: 20px; width: 100%;">
            <div class="col-12 strong text-muted small">Disclaimer:</div>
            <div class="col-12 text-muted small">This document has been produced for indicative quoting purposes only. It does not constitute an approval or letter of offer in any form. All of the information in this document should be used only as a guide. All figures are estimates only and should not be relied upon other than for the purpose of providing a reasonable estimate. These figures are subject to change without notice.
            </div>
        </div>
    </body>
</html>


