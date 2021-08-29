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
                                @foreach($pdfData['Preferred Loan Requirements'] as $key => $loan)
                                    <div>
                                        <div class="key">{{$key}}:</div>
                                        <div class="data">{{$loan}}</div>
                                    </div>
                                @endforeach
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
                                @foreach($pdfData['Purchase Details'] as $key => $purchase)
                                    <div>
                                        <div class="key">{{$key}}:</div>
                                        <div class="data">{{$purchase}}</div>
                                    </div>
                                @endforeach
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
                                @foreach($pdfData['Key Information'] as $key => $information)
                                    <div>
                                        @if($information)
                                            @if($key == 'Income Verification')
                                                @if($pdfData['Key Information']['ABN Reg. Date'] != '' && $pdfData['Key Information']['GST Reg. Date'] != '')
                                                    <div class="key">{{$key}}:</div>
                                                    <div class="data">{{$information}}</div>
                                                @endif
                                            @else
                                                <div class="key">{{$key}}:</div>
                                                <div class="data">{{$information}}</div>
                                            @endif
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </td>
                </tr>
            </table>

            <table class="lender-table">
                <thead>
                    <th style="width: 28%;" class="thead-lender">LENDER</th>
                    <th style="width: 5%;" class="thead"><div>LOAN</div><div>TERM</div></th>
                    <th style="width: 5%;" class="thead"><div>CUSTOMER</div><div>RATE</div></th>
                    <th style="width: 5%;" class="thead"><div>BALLOON</div><div>PAYMENT</div></th>
                    <th style="width: 5%;" class="thead"><div>BANK</div><div>FEES</div></th>
                    <th style="width: 5%;" class="thead"><div>ORIGINATION</div><div>FEE</div></th>
                    <th style="width: 5%;" class="thead"><div>MONTHLY</div><div>PAYMENT</div></th>
                </thead>
                @foreach($lenders as $lender)
                    <tr>
                        <td style="width: 20%;">
                            <img src="{{ url('assets/lender/img/'.$lender['logo-class'].'.png') }}" width="80">
                        </td>
                        <td class="lender-data" style="width: 11%;">
                            {{$lender['actual-payment']['term-in-months']}} months
                        </td>
                        <td class="lender-data" style="width: 11%;">
                            {{$lender['actual-payment']['customer-rate']}}%
                        </td>
                        <td class="lender-data" style="width: 11%;">
                            ${{number_format($lender['actual-payment']['balloon'], 2)}}
                        </td>
                        <td class="lender-data" style="width: 11%;">
                            ${{number_format($lender['actual-payment']['bank-fees'], 2)}}
                        </td>
                        <td class="lender-data" style="width: 11%;">
                            ${{number_format($lender['actual-payment']['broker-fee'], 2)}}
                        </td>
                        <td class="lender-data" style="width: 11%;">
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