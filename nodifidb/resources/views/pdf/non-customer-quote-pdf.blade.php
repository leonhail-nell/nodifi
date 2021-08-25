<?php

    $lenders = [];

    foreach($pdfData['Product Comparison'][0]['lenders'] as $lender) {
        array_push($lenders, $lender);
    }

    if(sizeof($lenders) > 3) {
        $new_lenders = [];

        for($i = 0; $i < 3; $i++) {
            array_push($new_lenders, $lenders[$i]);
        }

        $lenders = $new_lenders;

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

            <table>
                <tr>
                    <td style="width: 56%;">
                        <img src="{{ url('assets/tenant/nodifi/img/logo.png') }}" width="140">
                    </td>
                    <td style="width: 20%;">
                        <div>1300 989 493</div>
                        <div>info@nodifi.com.au</div>
                    </td>
                    <td style="width: 15%;">
                        <div>962 South Road, Edwardstown SA 5039</div>
                    </td>
                </tr>
            </table>
            
        </div>

        <div class="content">

            <div class="app-info">
                <div class="title">
                    This is not a customer facing quote
                </div>
                <div class="body">
                    This document is generated for <span>refferal partner purposes</span>. To produce a customer facing version of this document, please re-print the through Nodifi/BOLT and select <span>'No'</span> for <span>'Include Commission'</span> under PDF options.
                </div>
            </div>

            <table>
                <tr>
                    <td style="width: 25%;">
                        <div class="table-content">
                            <div class="table-content-title">
                                Applicant
                            </div>
                            <div class="table-content-data">
                                <table>
                                    @foreach($pdfData['Applicant'] as $key => $applicant)
                                        <tr>
                                            <td style="width: 60%;" class="key">{{$key}}</td>
                                            <td class="data">{{$applicant}}</td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                        </div>
                    </td>
                    <td style="width: 1%;"></td>
                    <td style="width: 25%;">
                        <div class="table-content">
                            <div class="table-content-title">
                                Loan
                            </div>
                            <div class="table-content-data">
                                <table>
                                    @foreach($pdfData['Loan'] as $key => $loan)
                                        <tr>
                                            <td style="width: 60%;" class="key">{{$key}}:</td>
                                            <td class="data">{{$loan}}</td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                        </div>
                    </td>
                    <td style="width: 1%;"></td>
                    <td style="width: 25%;">
                        <div class="table-content">
                            <div class="table-content-title">
                                Asset
                            </div>
                            <div class="table-content-data">
                                <table>
                                    @foreach($pdfData['Asset'] as $key => $asset)
                                        <tr>
                                            <td style="width: 60%;" class="key">{{$key}}:</td>
                                            <td class="data">{{$asset}}</td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>

            <table class="lender-table">
                <tr>
                    <td class="title">
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 40%;">Product Comparison</td>
                                @foreach($lenders as $lender)
                                    <td style="width: 20%;">
                                        <img src="{{ url('assets/lender/img/'.$lender['logo-class'].'.png') }}" width="100">
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 40%;  font-weight: bold;">Monthly Repayment:</td>
                                @foreach($lenders as $lender)
                                    <td style="width: 20%;">
                                        ${{number_format($lender['actual-payment']['monthly-payment'], 2)}}
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 40%; font-weight: bold;">Rate:</td>
                                @foreach($lenders as $lender)
                                    <td style="width: 20%;">
                                        {{$lender['actual-payment']['base-rate']}}%
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 40%; font-weight: bold;">Term (Months):</td>
                                @foreach($lenders as $lender)
                                    <td style="width: 20%;">
                                        {{$lender['actual-payment']['term-in-months']}}
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 40%; font-weight: bold;">Amount Financed:</td>
                                @foreach($lenders as $lender)
                                    <td style="width: 20%;">
                                        ${{number_format($lender['actual-payment']['naf'], 2)}}
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 40%; font-weight: bold;">Brokerage:</td>
                                @foreach($lenders as $lender)
                                    <td style="width: 20%;">
                                        ${{number_format($lender['actual-payment']['broker-fee'], 2)}}
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    </td>
                    
                </tr>
                <tr>
                    <td>
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 40%; font-weight: bold;">Bank Setup:</td>
                                @foreach($lenders as $lender)
                                    <td style="width: 20%;">
                                        ${{number_format($lender['actual-payment']['bank-fees'], 2)}}
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 40%; font-weight: bold;">Origination Fee:</td>
                                @foreach($lenders as $lender)
                                    <td style="width: 20%;">
                                        ${{number_format($lender['actual-payment']['commission-inc-gst'], 2)}}
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 40%; font-weight: bold;">Monthly Account:</td>
                                @foreach($lenders as $lender)
                                    <td style="width: 20%;">
                                        ${{number_format($lender['actual-payment']['commission-inc-gst'], 2)}}
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

        </div>

        <div class="footer">
            <p>
                This document has been produced for quoting purposes only. This document does not constitute an approval with any financier. figures quoted in this document are estimates only. The figures are accurate at the time of production (23 july 2021). The figures may change at any given time without notice.
            </p>
        </div>

    </div>
</body>

</html>