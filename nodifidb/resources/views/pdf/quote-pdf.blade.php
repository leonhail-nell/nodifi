<?php

    $lenders = [];

    foreach($pdfData['Product Comparison'][0]['lenders'] as $lender) {
        array_push($lenders, $lender);
    }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <!--  -->
    <link rel="stylesheet" type="text/css" href="{{ Config::get('app.url') . '/assets/css/app.css' }}" />
    <link rel="stylesheet" type="text/css" href="{{ Config::get('app.url') . '/assets/css/customer-quote-pdf.css' }}" />

</head>

<body>
    <div class="document">

        <div class="header">

            <div class="img">
                <img src="{{ url('assets/tenant/nodifi/img/logo.png') }}" width="140">
            </div>
            <div class="title">
                <div>INDICATIVE FINANCE QUOTE</div>
                <div class="sub-title">Quote ID: {{$pdfData['Quote ID']}}</div>
            </div>
            
        </div>

        <div class="content">

            <table>
                <tr>
                    <td style="width: 25%;">
                        <div class="table-content-title">
                            Preferred Loan Requirements
                        </div>
                        <div class="table-content">
                            <div class="table-content-data">
                                <table>
                                    @foreach($pdfData['Preferred Loan Requirements'] as $key => $loan)
                                        <tr>
                                            @if($loan)
                                                <td style="width: 70%;" class="key">{{$key}}:</td>
                                                <td class="data">{{$loan}}</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                        </div>
                    </td>
                    <td style="width: 1%;"></td>
                    <td style="width: 25%;">
                        <div class="table-content-title">
                            Purchase Details
                        </div>
                        <div class="table-content">
                            <div class="table-content-data">
                                <table>
                                    @foreach($pdfData['Purchase Details'] as $key => $purchase)
                                        <tr>
                                            @if($purchase)
                                                <td style="width: 70%;" class="key">{{$key}}:</td>
                                                <td class="data">{{$purchase}}</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                        </div>
                    </td>
                    <td style="width: 1%;"></td>
                    <td style="width: 25%;">
                        <div class="table-content-title">
                            Key Information
                        </div>
                        <div class="table-content">
                            <div class="table-content-data">
                                <table>
                                    @foreach($pdfData['Key Information'] as $key => $information)
                                        <tr>
                                            @if($information)
                                                @if($key == 'Income Verification')
                                                    @if($pdfData['Key Information']['ABN Reg. Date'] != '' && $pdfData['Key Information']['GST Reg. Date'] != '')
                                                        <td style="width: 60%;" class="key">{{$key}}:</td>
                                                        <td class="data">{{$information}}</td>
                                                    @endif
                                                @else
                                                    <td style="width: 60%;" class="key">{{$key}}:</td>
                                                    <td class="data">{{$information}}</td>
                                                @endif
                                            @endif
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>

            <table class="lender-table">
                <thead>
                    <th style="width: 20%;" class="thead">LENDER</th>
                    <th style="width: 11%;" class="thead">LOAN TERM</th>
                    <th style="width: 11%;" class="thead">CUSTOMER RATE</th>
                    <th style="width: 11%;" class="thead">BALLOON PAYMENT</th>
                    <th style="width: 11%;" class="thead">BANK FEES</th>
                    <th style="width: 11%;" class="thead">ORIGINATION FEE</th>
                    <th style="width: 11%;" class="thead">MONTHLY PAYMENT</th>
                </thead>
                @foreach($lenders as $lender)
                    <tr>
                        <td style="width: 20%;">
                            <img src="{{ url('assets/lender/img/'.$lender['logo-class'].'.png') }}" width="80">
                        </td>
                        <td style="width: 11%;">
                            {{$lender['actual-payment']['term-in-months']}} months
                        </td>
                        <td style="width: 11%;">
                            {{$lender['actual-payment']['customer-rate']}}%
                        </td>
                        <td style="width: 11%;">
                            ${{number_format($lender['actual-payment']['balloon'], 2)}}
                        </td>
                        <td style="width: 11%;">
                            ${{number_format($lender['actual-payment']['bank-fees'], 2)}}
                        </td>
                        <td style="width: 11%;">
                            ${{number_format($lender['actual-payment']['broker-fee'], 2)}}
                        </td>
                        <td style="width: 11%;">
                            ${{number_format($lender['actual-payment']['monthly-payment'], 2)}}
                        </td>
                    </tr>
                @endforeach
            </table>

        </div>

        <div class="footer">
            <div class="title">DISCLAIMER</div>
            <p>
                This document has been produced for indicative quoting purposes only. It does not constitute an approval or letter of offer in any form. All of the information in this document should be used only as a guide. All figures are estimates only and should not be relied upon other than for the purpose of providing a reasonable estimate. This figures are subject to change without notice.
            </p>
        </div>

    </div>
</body>

</html>