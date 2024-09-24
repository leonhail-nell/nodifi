<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <!--  -->
    <link rel="stylesheet" type="text/css" href="{{ Config::get('app.url') . '/assets/css/app.css' }}" />
    <link rel="stylesheet" type="text/css" href="{{ Config::get('app.url') . '/assets/css/app-pdf.css' }}" />


    <style>
        .debug {
            border: 1px solid red;
        }

        .business td {
            font-size: 10px;
        }

        .business td > div {
            font-size: 10px;
        }

        .combined-title {
            font-size: .8em;
            margin-bottom: 5px;
        }

        .combined-value {
            font-weight: bolder;
            font-size: 1.1em;
        }

        .font-heavy {
            font-weight: 600 !important;
        }
    </style>

</head>

<body style="background-color: white;">
    @if(isset($pdfData['Loan Specific Details']))
        <?php
            $loanSpecificDetails = $pdfData['Loan Specific Details'];
            $fundingPosition = array_merge($pdfData['Funding Requirements'], $pdfData['Funding Fees and Insurance']);
        ?>
        <div class="document">

                    <div class="header">

                        <div class="img" style="height: 30px;">
                        </div>
                        <div class="title">
                            <div>Finance Application</div>
                        </div>
                        <div class="sub-title">{{$pdfData['Finance Application']}}</div>

                    </div>

                    <div class="content">
                        <div class="sub-content">
                            <div class="title">
                                Loan Specific Details
                            </div>
                            <div class="data">
                                <div class="data-table">
                                    <table style="width: 100%;">
                                        <tr>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Lender</div>
                                                <div class="data-table-field">{{$loanSpecificDetails['lender'] ? $loanSpecificDetails['lender'] : '-'}}</div>
                                            </td>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Loan Reference</div>
                                                <div class="data-table-field">{{$loanSpecificDetails['loanReference'] ? $loanSpecificDetails['loanReference'] : '-'}}</div>
                                            </td>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Finance For Business Purposes</div>
                                                <div class="data-table-field">{{$loanSpecificDetails['financeForBusinessPurpose'] ? $loanSpecificDetails['financeForBusinessPurpose'] : '-'}}</div>
                                            </td>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Loan Type</div>
                                                <div class="data-table-field">{{$loanSpecificDetails['loanType'] ? $loanSpecificDetails['loanType'] : '-'}}</div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Loan Term</div>
                                                <div class="data-table-field">{{$loanSpecificDetails['loanTerm'] ? $loanSpecificDetails['loanTerm'] : '-'}}</div>
                                            </td>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Balloon</div>
                                                <div class="data-table-field">{{$loanSpecificDetails['balloon'] ? $loanSpecificDetails['balloon'] : '-'}}</div>
                                            </td>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Loan Rate</div>
                                                <div class="data-table-field">{{$loanSpecificDetails['loanRate'] ? $loanSpecificDetails['loanRate'] : '-'}}</div>
                                            </td>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Base Rate</div>
                                                <div class="data-table-field">{{$loanSpecificDetails['baseRate'] ? $loanSpecificDetails['baseRate'] : '-'}}</div>
                                            </td>
                                        </tr>
                                        
                                        <tr>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Brokerage Inc GST</div>
                                                <div class="data-table-field">{{$loanSpecificDetails['brokerageIncGst'] ? $loanSpecificDetails['brokerageIncGst'] : '-'}}</div>
                                            </td>
                                        </tr>
                                    </table>
                                    <table style="width: 100%;">
                                            <div class="data-table-title">Payment Details</div>
                                            <tr>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Payment Frequency</div>
                                                    <div class="data-table-field">{{$loanSpecificDetails['paymentFrequency'] ? $loanSpecificDetails['paymentFrequency'] : '-'}}</div>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Payment Terms</div>
                                                    <div class="data-table-field">{{$loanSpecificDetails['paymentTerms'] ? $loanSpecificDetails['paymentTerms'] : '-'}}</div>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Monthly Account Keeping Fees</div>
                                                    <div class="data-table-field">{{$loanSpecificDetails['monthlyAccountKeepingFee'] ? $loanSpecificDetails['monthlyAccountKeepingFee'] : '-'}}</div>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Regular Monthly Payment (AKF)</div>
                                                    <div class="data-table-field">{{$loanSpecificDetails['monthlyRepayment'] ? $loanSpecificDetails['monthlyRepayment'] : '-'}}</div>
                                                </td>
                                            </tr>
                                        </table>
                                </div>
                            </div>
                        </div>
                        <div class="sub-content" style="margin-top: 30px;">
                                <div class="data-table-title" style="background-color: white;">
                                    Funding Position
                                </div>
                                <div class="data" style="width: 30%">
                                    <div class="title" style="font-size: 10px;">
                                        <b>Requirements</b>
                                    </div>
                                    <table class="loan-pages">
                                        <tr>
                                            <td style="width: 25%; font-size: 10px;">
                                                <div class="data-table-label">Sale Type</div>
                                            </td>
                                            <td style="width: 25%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['saleType']}}</div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%; font-size: 10px;">
                                                <div class="data-table-label">Purchase Price</div>
                                            </td>
                                            <td style="width: 25%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['purchasePrice']}}</div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%; font-size: 10px;">
                                                <div class="data-table-label">Deposit</div>
                                            </td>
                                            <td style="width: 25%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['deposit']}}</div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%; font-size: 10px;">
                                                <div class="data-table-label">Trade in Amount</div>
                                            </td>
                                            <td style="width: 25%;">
                                                <div class="data-table-field">{{$fundingPosition['tradeInAmount']}}</div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%; font-size: 10px;">
                                                <div class="data-table-label">Payout Amount</div>
                                            </td>
                                            <td style="width: 25%;">
                                                <div class="data-table-field">{{$fundingPosition['payoutAmount']}}</div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%; font-size: 10px;">
                                                <div class="data-table-label">Required Loan Amount</div>
                                            </td>
                                            <td style="width: 25%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['requiredLoanAmount']}}</div>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="data" style="position: relative; top: -283px; left: 230px; width: 68%">
                                    <div class="title" style="font-size: 10px;">
                                        <b>Fees and Insurance</b>
                                    </div>
                                    <table class="loan-pages">
                                        <tr>
                                            <td style="width: 25%; font-size: 10px;">
                                                <div class="data-table-label"><b>Bank Fees</b></div>
                                            </td>
                                            <td style="width: 10%; font-size: 10px;">
                                                <div class="data-table-field"></div>
                                            </td>
                                            <td style="width: 5%; font-size: 10px;">
                                                <div class="data-table-field"><b>Financed</b></div>
                                            </td>
                                            <td style="width: 25%; font-size: 10px;">
                                                <div class="data-table-label"><b>Other Fees</b></div>
                                            </td>
                                            <td style="width: 10%; font-size: 10px;">
                                                <div class="data-table-field"></div>
                                            </td>
                                            <td style="width: 5%; font-size: 10px;">
                                                <div class="data-table-field"><b>Financed</b></div>
                                            </td>
                                        </tr>
                                        
                                        <tr>
                                            <td style="width: 20%; font-size: 10px;">
                                                <div class="data-table-label">Establishment Fees</div>
                                            </td>
                                            <td style="width: 15%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['establishmentFee']}}</div>
                                            </td>
                                            <td style="width: 5%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['establishmentFeeFinanced']}}</div>
                                            </td>
                                            <td style="width: 20%; font-size: 10px;">
                                                <div class="data-table-label">Origination Fee</div>
                                            </td>
                                            <td style="width: 15%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['originationFee']}}</div>
                                            </td>
                                            <td style="width: 5%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['originationFeeFinanced']}}</div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 20%; font-size: 10px;">
                                                <div class="data-table-label">Risk Fees</div>
                                            </td>
                                            <td style="width: 15%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['riskFee']}}</div>
                                            </td>
                                            <td style="width: 5%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['riskFeeFinanced']}}</div>
                                            </td>
                                            <td style="width: 20%; font-size: 10px;">
                                                <div class="data-table-label">Lender Rebate</div>
                                            </td>
                                            <td style="width: 15%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['lenderRebate']}}</div>
                                            </td>
                                            <td style="width: 5%; font-size: 10px;">
                                                <div class="data-table-field"></div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 20%; font-size: 10px;">
                                                <div class="data-table-label">PPSR Fees</div>
                                            </td>
                                            <td style="width: 15%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['ppsrFee']}}</div>
                                            </td>
                                            <td style="width: 5%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['ppsrFeeFinanced']}}</div>
                                            </td>
                                            <td style="width: 20%; font-size: 10px;">
                                                <div class="data-table-label"><b>Total Financed Fees</b></div>
                                            </td>
                                            <td style="width: 15%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['totalFinancedFees']}}</div>
                                            </td>
                                            <td style="width: 5%; font-size: 10px;">
                                                <div class="data-table-field"></div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 20%; font-size: 10px;">
                                                <div class="data-table-label">Other Bank Fees</div>
                                            </td>
                                            <td style="width: 15%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['otherBankFees']}}</div>
                                            </td>
                                            <td style="width: 5%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['otherBankFeesFinanced']}}</div>
                                            </td>
                                            <td style="width: 20%; font-size: 10px;">
                                                <div class="data-table-label"><b>Total Upfront Fees</b></div>
                                            </td>
                                            <td style="width: 15%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['totalUpfrontFees']}}</div>
                                            </td>
                                            <td style="width: 5%; font-size: 10px;">
                                                <div class="data-table-field"></div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 20%; font-size: 10px;">
                                                <div class="data-table-label">Total Bank Fees</div>
                                            </td>
                                            <td style="width: 15%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['totalBankFees']}}</div>
                                            </td>
                                            <td style="width: 5%; font-size: 10px;">
                                                <div class="data-table-field"></div>
                                            </td>
                                            <td style="width: 20%; font-size: 10px;">
                                                <div class="data-table-label"><b>Insurance</b></div>
                                            </td>
                                            <td style="width: 15%; font-size: 10px;">
                                                <div class="data-table-field"></div>
                                            </td>
                                            <td style="width: 5%; font-size: 10px;">
                                                <div class="data-table-field"></div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 20%; font-size: 10px;">
                                                <div class="data-table-label"></div>
                                            </td>
                                            <td style="width: 15%; font-size: 10px;">
                                                <div class="data-table-field"></div>
                                            </td>
                                            <td style="width: 5%; font-size: 10px;">
                                                <div class="data-table-field"></div>
                                            </td>
                                            <td style="width: 20%; font-size: 10px;">
                                                <div class="data-table-label">NAF Before Insurance</div>
                                            </td>
                                            <td style="width: 15%; font-size: 10px;">
                                                <div class="data-table-field">{{$fundingPosition['nafBeforeInsurance']}}</div>
                                            </td>
                                            <td style="width: 5%; font-size: 10px;">
                                                <div class="data-table-field"></div>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                        </div>  
                        <div class="sub-content" style="position: relative; top: -300px; margin-top: 30px;">
                                <div class="data-table-title" style="background-color: white;">
                                    <b> Lender Notes </b>
                                </div>
                                <div class="data" style="font-size: 12px;">
                                    {{$loanSpecificDetails['lender'] ? $loanSpecificDetails['lenderNotes'] : '-'}}
                                </div>
                        </div>  
                    </div>

                    <div class="footer">
                    </div>

        </div>
    @endif

    @foreach($pdfData as $key => $data)

        @if($key == 'Loan Requirements')
            @if(isset($pdfData['Loan Requirements']))
                <div class="document">

                    <div class="header">

                        <div class="img" style="height: 30px;">
                        </div>
                        <div class="title">
                            <div>Finance Application</div>
                        </div>
                        <div class="sub-title">{{$pdfData['Finance Application']}}</div>

                    </div>

                    <div class="content">

                        @if(isset($pdfData['Loan Requirements']))
                        <div class="sub-content">
                            <div class="title">
                                Loan Requirements
                            </div>
                            <div class="data">
                                <div class="data-table">
                                    <table style="width: 100%;">
                                        <tr>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Loan Type</div>
                                                <div class="data-table-field">{{$pdfData['Loan Requirements']['Loan Type'] ? $pdfData['Loan Requirements']['Loan Type'] : '-'}}</div>
                                            </td>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Required Loan Amount</div>
                                                <div class="data-table-field">{{$pdfData['Loan Requirements']['Required Loan Amount'] ? $pdfData['Loan Requirements']['Required Loan Amount'] : '-'}}</div>
                                            </td>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Requested Loan Term</div>
                                                <div class="data-table-field">{{$pdfData['Loan Requirements']['Requested Loan Term'] ? $pdfData['Loan Requirements']['Requested Loan Term'] : '-'}}</div>
                                            </td>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Vendor Type</div>
                                                <div class="data-table-field">{{$pdfData['Loan Requirements']['Vendor Type'] ? $pdfData['Loan Requirements']['Vendor Type'] : '-'}}</div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Requested Payment Frequency</div>
                                                <div class="data-table-field">{{$pdfData['Loan Requirements']['Requested Payment Frequency'] ? $pdfData['Loan Requirements']['Requested Payment Frequency'] : '-'}}</div>
                                            </td>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Payment Terms</div>
                                                <div class="data-table-field">{{$pdfData['Loan Requirements']['Payment Terms'] ? $pdfData['Loan Requirements']['Payment Terms'] : '-'}}</div>
                                            </td>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Budgeted Payment Amount</div>
                                                <div class="data-table-field">{{$pdfData['Loan Requirements']['Budget Payment Amount'] ? $pdfData['Loan Requirements']['Budget Payment Amount'] : '-'}}</div>
                                            </td>
                                            <td style="width: 25%;">
                                                <div class="data-table-label">Balloon</div>
                                                <div class="data-table-field">{{$pdfData['Loan Requirements']['Balloon'] ? $pdfData['Loan Requirements']['Balloon'] : '-'}}</div>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        @endif

                        <?php

                            if (isset($pdfData['Key People'])) {
                                $key_people = array_chunk($pdfData['Key People'], 2);
                            }

                        ?>

                        @if(isset($pdfData['Key People']) && !isset($pdfData['Business Structure']))
                            <div class="sub-content" style="margin-top: 30px">
                                <div class="title">
                                    Key People
                                </div>
                                <div class="data">
                                    <div class="key-people">
                                        <table style="width: 100%">
                                            @foreach($key_people as $people)
                                                <tr>

                                                    @foreach($people as $key)
                                                        <td style="width: 50%">
                                                            {{$key}}
                                                        </td>
                                                    @endforeach
                                                </tr>
                                             @endforeach
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if(isset($pdfData['Business Structure']))
                            <div class="sub-content" style="margin-top: 30px">
                                <div class="title">
                                    Business Structure
                                </div>
                                <div class="data">
                                    @foreach($pdfData['Business Structure'] as $key => $list)
                                        <div class="structure">
                                            <ul class="tree">

                                                <div class="box-title">
                                                    <div>{{$list['Row']['Part']}}</div>
                                                    <div class="right">{{$list['Row']['Resource']}}</div>
                                                </div>

                                                @if(isset($list['Children']) && sizeOf($list['Children']) > 0)
                                                    <ul>
                                                    @foreach($list['Children'] as $key => $child)
                                                        @foreach($list['Children'][$key] as $key => $children)
                                                                <li>
                                                                    <div class="box">
                                                                        <div>{{$children['Row']['Part']}}</div>
                                                                        <div class="right">{{$children['Row']['Resource']}}</div>
                                                                    </div>

                                                                    @if(isset($children['Children']) && sizeOf($children['Children']) > 0)
                                                                    <ul>

                                                                        @foreach($children['Children'] as $key => $child2)
                                                                            @foreach($children['Children'][$key] as $key => $children2)
                                                                                <li>
                                                                                    <div class="box">
                                                                                        <div>{{$children2['Row']['Part']}}</div>
                                                                                        <div class="right">{{$children2['Row']['Resource']}}</div>
                                                                                    </div>
                                                                                    @if(isset($children2['Children']) && sizeOf($children2['Children']) > 0)
                                                                                        <ul>

                                                                                            @foreach($children2['Children'] as $key => $child3)
                                                                                                @foreach($children2['Children'][$key] as $key => $children3)
                                                                                                    <li>
                                                                                                        <div class="box">
                                                                                                            <div>{{$children3['Row']['Part']}}</div>
                                                                                                            <div class="right">{{$children3['Row']['Resource']}}</div>
                                                                                                        </div>
                                                                                                    </li>
                                                                                                @endforeach
                                                                                            @endforeach
                                                                                        </ul>

                                                                                    @endif
                                                                                </li>
                                                                            @endforeach
                                                                        @endforeach
                                                                    </ul>

                                                                    @endif
                                                                </li>
                                                        @endforeach
                                                    @endforeach
                                                    </ul>
                                                @endif

                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if(isset($pdfData['Application References']) && sizeof($pdfData['Application References']) < 3 && isset($pdfData['Business Structure']))
                            <div class="sub-content" style="margin-top: 30px;">
                                <div class="title">
                                    Application References
                                </div>
                                <div class="data">
                                    <table class="loan-pages">
                                        @foreach($pdfData['Application References'] as $key => $reference)
                                            <tr>
                                                <td style="width: 20%; position: relative;">
                                                    <div style="position: absolute;left: 10px;top:8px;">
                                                        {{$reference['Reference Type']}}
                                                    </div>
                                                </td>
                                                <td style="width: 60%;">
                                                    <div>
                                                        {{$reference['Reference Name'] ? ' '.$reference['Reference Name'] : ''}}
                                                    </div>
                                                    <div>
                                                        {{$reference['Address'] ? ' '.$reference['Address'] : ''}}
                                                    </div>
                                                </td>
                                                <td style="width: 20%; position: relative;">
                                                    <div style="position: absolute;right: 10px;top:8px;">
                                                        {{$reference['Phone Number']}}
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>
                            </div>
                        @endif

                        @if(isset($pdfData['Application References']) && !isset($pdfData['Business Structure']))
                            <div class="sub-content" style="margin-top: 30px;">
                                <div class="title">
                                    Application References
                                </div>
                                <div class="data">
                                    <table class="loan-pages">
                                        @foreach($pdfData['Application References'] as $key => $reference)
                                            <tr>
                                                <td style="width: 20%; position: relative;">
                                                    <div style="position: absolute;left: 10px;top:8px;">
                                                        {{$reference['Reference Type']}}
                                                    </div>
                                                </td>
                                                <td style="width: 60%;">
                                                    <div>
                                                        {{$reference['Reference Name'] ? ' '.$reference['Reference Name'] : ''}}
                                                    </div>
                                                    <div>
                                                        {{$reference['Address'] ? ' '.$reference['Address'] : ''}}
                                                    </div>
                                                </td>
                                                <td style="width: 20%; position: relative;">
                                                    <div style="position: absolute;right: 10px;top:8px;">
                                                        {{$reference['Phone Number']}}
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>
                            </div>
                        @endif

                    </div>

                    <div class="footer">
                    </div>

                </div>

                @if(isset($pdfData['Application References']) && sizeof($pdfData['Application References']) > 2 && isset($pdfData['Business Structure']))
                    <div class="document">
                        <div class="header">

                            <div class="img" style="height: 30px;">
                            </div>
                            <div class="title">
                                <div>Finance Application</div>
                            </div>
                            <div class="sub-title">{{$pdfData['Finance Application']}}</div>

                        </div>

                        <div class="content">

                            @if(isset($pdfData['Application References']))
                                <div class="sub-content">
                                    <div class="title">
                                        Application References
                                    </div>
                                    <div class="data">
                                        <table class="loan-pages">
                                            @foreach($pdfData['Application References'] as $key => $reference)
                                                <tr>
                                                    <td style="width: 20%; position: relative;">
                                                        <div style="position: absolute;left: 10px;top:8px;">
                                                            {{$reference['Reference Type']}}
                                                        </div>
                                                    </td>
                                                    <td style="width: 60%;">
                                                        <div>
                                                            {{$reference['Reference Name'] ? ' '.$reference['Reference Name'] : ''}}
                                                        </div>
                                                        <div>
                                                            {{$reference['Address'] ? ' '.$reference['Address'] : ''}}
                                                        </div>
                                                    </td>
                                                    <td style="width: 20%; position: relative;">
                                                        <div style="position: absolute;right: 10px;top:8px;">
                                                            {{$reference['Phone Number']}}
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    </div>
                                </div>
                            @endif

                        </div>

                        <div class="footer">
                        </div>
                    </div>
                @endif

                @if(isset($pdfData['Application References']) && sizeof($pdfData['Application References']) > 3 && isset($pdfData['Business Structure']))
                    <div class="document">
                        <div class="header">

                            <div class="img" style="height: 30px;">
                            </div>
                            <div class="title">
                                <div>Finance Application</div>
                            </div>
                            <div class="sub-title">{{$pdfData['Finance Application']}}</div>

                        </div>

                        <div class="content">

                            @if(isset($pdfData['Application References']))
                                <div class="sub-content">
                                    <div class="title">
                                        Application References
                                    </div>
                                    <div class="data">
                                        <table class="loan-pages">
                                            @foreach($pdfData['Application References'] as $key => $reference)
                                                <tr>
                                                    <td style="width: 20%; position: relative;">
                                                        <div style="position: absolute;left: 10px;top:8px;">
                                                            {{$reference['Reference Type']}}
                                                        </div>
                                                    </td>
                                                    <td style="width: 60%;">
                                                        <div>
                                                            {{$reference['Reference Name'] ? ' '.$reference['Reference Name'] : ''}}
                                                        </div>
                                                        <div>
                                                            {{$reference['Address'] ? ' '.$reference['Address'] : ''}}
                                                        </div>
                                                    </td>
                                                    <td style="width: 20%; position: relative;">
                                                        <div style="position: absolute;right: 10px;top:8px;">
                                                            {{$reference['Phone Number']}}
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    </div>
                                </div>
                            @endif

                        </div>

                        <div class="footer">
                        </div>
                    </div>
                @endif


            @endif

        @endif

    @endforeach 
    
    @if(isset($pdfData['Purchases']) && sizeof($pdfData['Purchases']) > 0)
        <?php
            $purchases = array_chunk($pdfData['Purchases'], 6);
        ?>
        @foreach($purchases as $purchaseData)
            <div class="document">
                <div class="header">
                    <div class="img" style="height: 30px;">
                    </div>
                    <div class="title">
                        <div>Finance Application</div>
                    </div>
                    <div class="sub-title">{{$pdfData['Finance Application']}}</div>
                </div>

                <div class="content">
                    <div class="sub-content" style="margin-top: 30px">
                        <div class="title">
                            Purchases
                        </div>
                        <div class="data">
                            <div class="purchase">
                                @foreach($purchaseData as $key => $purchase)
                                    <div class="purchase-title">
                                        <div class="purchase-left-title">
                                            <div>
                                                {{$purchase['Purchase Type']}}
                                            </div>
                                            <div class="sub-title">
                                                {{isset($purchase['Condition']) ? $purchase['Condition'] : ''}}{{isset($purchase['Year']) ? ' - '.$purchase['Year'] : ''}} {{isset($purchase['Make']) ? ' - '.$purchase['Make'] : ''}} {{$purchase['Model']}} {{$purchase['Variant']}} NVIC: {{$purchase['Nvic']}}
                                            </div>
                                        </div>
                                        <div class="purchase-right-title">
                                            <div>
                                                <div class="right">
                                                    Purchase Price: {{$purchase['Purchase Price']}}
                                                </div>
                                            </div>
                                            <div class="sub-title">
                                                <div class="right">
                                                    Cash Deposit: {{$purchase['Cash Deposit']}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <div class="body">
                                    <div class="data-table">
                                        <table style="width: 100%;">
                                            <tr>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">
                                                        Trade Value:
                                                    </div>
                                                    <div class="data-table-field">
                                                        {{$purchase['Trade Value'] ? $purchase['Trade Value'] : '-'}}
                                                    </div>
                                                </td>
                                                <td style="width: 50%;">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">
                                                                    Trade Description:
                                                                </div>
                                                                <div class="data-table-field">
                                                                    {{$purchase['Trade Description'] ? $purchase['Trade Description'] : '-'}}
                                                                </div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">
                                                                    Payout Value:
                                                                </div>
                                                                <div class="data-table-field">
                                                                    {{$purchase['Payout Value'] ? $purchase['Payout Value'] : '-'}}
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">
                                                        Payout To:
                                                    </div>
                                                    <div class="data-table-field">
                                                        {{$purchase['Payout To'] ? $purchase['Payout To'] : '-'}}
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">
                                                        Vendor Details:
                                                    </div>
                                                    <div class="data-table-field">
                                                        {{$purchase['Vendor Details'] ? $purchase['Vendor Details'] : '-'}}
                                                    </div>
                                                </td>
                                                <td style="width: 50%;">
                                                    <div class="data-table-label">
                                                        Vendor Address:
                                                    </div>
                                                    <div class="data-table-field">
                                                        {{isset($purchase['Vendor Address']) ? $purchase['Vendor Address'] : '-'}}
                                                    </div>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">
                                                        Vendor Phone:
                                                    </div>
                                                    <div class="data-table-field">
                                                        {{$purchase['Vendor Phone'] ? $purchase['Vendor Phone'] : '-'}}
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="footer">
                </div>
            </div>
        @endforeach
            
    @endif

    @if(isset($pdfData['Applicants']))
        @foreach($pdfData['Applicants'] as $applicant)

            @foreach($applicant as $key => $data)

                <?php

                                    $current_income = [];
                        $applicant_incomes = [];
                        $incomes = [];

                        if (isset($applicant[$key]['Incomes']) && ! isset($applicant[$key]['Business Details']) && isset($applicant[$key]['Address History']) && count($applicant[$key]['Address History']) < 2) {
                            $current_income = array_splice($applicant[$key]['Incomes'], 0, 1);
                            $incomes = $applicant[$key]['Incomes'];
                        } else {
                            $incomes = $applicant[$key]['Incomes'];
                        }

                        ?>

                @if(isset($applicant[$key]['Detailed Information']) || isset($applicant[$key]['Address History']))
                    <div class="document">

                        <div class="header">

                            <div class="img" style="height: 30px;">
                            </div>
                            <div class="title">
                                <div>Finance Application</div>
                            </div>
                            <div class="sub-title">{{$pdfData['Finance Application']}}</div>

                        </div>

                        <div class="content">
                            @if(isset($applicant[$key]['Detailed Information']))
                            <div class="sub-content">
                                <div class="title">{{isset($key) ? $key : ''}}</div>
                                <div class="data">
                                    <div class="data-table">
                                        <table style="width: 100%;">
                                            <div class="data-table-title">Personal</div>
                                            <tr>
                                                <td style="width: 50%;">
                                                    <div class="data-table-label">Full Name</div>
                                                    <div class="data-table-field">
                                                        {{$applicant[$key]['Detailed Information']['Personal']['First Name'] ? $applicant[$key]['Detailed Information']['Personal']['First Name'] : ''}}
                                                        {{$applicant[$key]['Detailed Information']['Personal']['Middle Name'] ? $applicant[$key]['Detailed Information']['Personal']['Middle Name'] : ''}}
                                                        {{$applicant[$key]['Detailed Information']['Personal']['Last Name'] ? $applicant[$key]['Detailed Information']['Personal']['Last Name'] : ''}}
                                                    </div>
                                                </td>

                                                <td style="width: 50%;">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Date of Birth</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Date Of Birth'] ? $applicant[$key]['Detailed Information']['Personal']['Date Of Birth'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>

                                            </tr>
                                            <tr>
                                                <td style="width: 50%;">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Mobile Number</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Mobile Phone'] ? $applicant[$key]['Detailed Information']['Personal']['Mobile Phone'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Other Phone</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Other Phone'] ? $applicant[$key]['Detailed Information']['Personal']['Other Phone'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td style="width: 50%;">
                                                    <div class="data-table-label">Email Address</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Email'] ? $applicant[$key]['Detailed Information']['Personal']['Email'] : '-'}}</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 50%;">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Gender</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Gender'] ? $applicant[$key]['Detailed Information']['Personal']['Gender'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Marital Status</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Marital Status'] ? $applicant[$key]['Detailed Information']['Personal']['Marital Status'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>

                                                <td style="width: 50%;">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Number of Dependants</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Number Of Dependants'] ? $applicant[$key]['Detailed Information']['Personal']['Number Of Dependants'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Age of Dependants</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Age Of Dependants'] ? $applicant[$key]['Detailed Information']['Personal']['Age Of Dependants'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>

                                            </tr>
                                        </table>
                                        <table style="width: 100%;">
                                            <div class="data-table-title">Identification</div>
                                            <tr>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Drivers License State</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Identification']['Drivers Licence State'] ? $applicant[$key]['Detailed Information']['Identification']['Drivers Licence State'] : '-'}}</div>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Drivers Licence Number</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Identification']['Drivers Licence Number'] ? $applicant[$key]['Detailed Information']['Identification']['Drivers Licence Number'] : '-'}}</div>
                                                </td>
                                                <td style="width: 50%;">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Licence Card Number</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Identification']['Drivers Licence Card Number'] ? $applicant[$key]['Detailed Information']['Identification']['Drivers Licence Card Number'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Expiry Date</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Identification']['Drivers Licence Expiry'] ? $applicant[$key]['Detailed Information']['Identification']['Drivers Licence Expiry'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>

                                            </tr>
                                            <tr>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Medicare Card Number</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Identification']['Medicare Number'] ? $applicant[$key]['Detailed Information']['Identification']['Medicare Number'] : '-'}}</div>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Position on Card</div>
                                                    <div class="data-table-field">{{isset($applicant[$key]['Detailed Information']['Identification']['Medicare Position On Card']) ? $applicant[$key]['Detailed Information']['Identification']['Medicare Position On Card'] : '-'}}</div>
                                                </td>
                                                <td style="width: 50%;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Primary Country of Citizenship</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Identification']['Primary Country Of Citizenship'] ? $applicant[$key]['Detailed Information']['Identification']['Primary Country Of Citizenship'] : '-'}}</div>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Secondary Country of Citizenship</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Identification']['Secondary Country Of Citizenship'] ? $applicant[$key]['Detailed Information']['Identification']['Secondary Country Of Citizenship'] : '-'}}</div>
                                                </td>
                                                <td style="width: 50%;">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Visa Number</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Identification']['Visa'] ? $applicant[$key]['Detailed Information']['Identification']['Visa'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Visa Expiry</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Identification']['Visa Expiry Date'] ? $applicant[$key]['Detailed Information']['Identification']['Visa Expiry Date'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>

                                            </tr>
                                        </table>
                                        <table style="width: 100%;">
                                            <div class="data-table-title">Credit History</div>
                                            <tr>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Credit File Status</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Credit History']['Credit Status'] ? $applicant[$key]['Detailed Information']['Credit History']['Credit Status'] : '-'}}</div>
                                                </td>
                                                <td style="width: 75%;">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Previously Bankrupt?</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Credit History']['Previous Bankrupt'] ? $applicant[$key]['Detailed Information']['Credit History']['Previous Bankrupt'] : '-'}}</div>
                                                </td>
                                                <td style="width: 75%;">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 33%;">
                                                                <div class="data-table-label">Bankruptcy Status</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Credit History']['Bankruptcy Status'] ? $applicant[$key]['Detailed Information']['Credit History']['Bankruptcy Status'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 33%;">
                                                                <div class="data-table-label">Bankruptcy Declared</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Credit History']['Bankruptcy Declared Date'] ? $applicant[$key]['Detailed Information']['Credit History']['Bankruptcy Declared Date'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 33%;">
                                                                <div class="data-table-label">Bankruptcy Discharged</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Credit History']['Bankruptcy Discharge Date'] ? $applicant[$key]['Detailed Information']['Credit History']['Bankruptcy Discharge Date'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>

                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if(isset($applicant[$key]['Business Details']))
                            <div class="sub-content">
                                <div class="title">
                                    <table style="width: 100%">
                                        <tr>
                                            <td style="width: 50%">{{$applicant[$key]['Business Details']['Role Type']}}</td>
                                            <td style="width: 50%; text-align: right; padding-right: 10px;">
                                                {{$applicant[$key]['Business Details']['Business Entity Name'] ? $applicant[$key]['Business Details']['Business Entity Name'] : '-'}}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="data">
                                    <div class="data-table">
                                        <table style="width: 100%;">
                                            <div class="data-table-title">Business Details</div>
                                            <tr>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">ABN</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Business Details']['ABN'] ? $applicant[$key]['Business Details']['ABN'] : '-'}}</div>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">ACN</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Business Details']['ACN'] ? $applicant[$key]['Business Details']['ACN'] : '-'}}</div>
                                                </td>
                                                <td style="width: 50%;">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Date Registered ABN</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Business Details']['Date Registered ABN'] ? $applicant[$key]['Business Details']['Date Registered ABN'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Date Registered GST</div>
                                                                <div class="data-table-field">{{$applicant[$key]['Business Details']['Date Registered GST'] ? $applicant[$key]['Business Details']['Date Registered GST'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Registered Business Name</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Business Details']['Registered Business Name'] ? $applicant[$key]['Business Details']['Registered Business Name'] : '-'}}</div>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Nature of Business</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Business Details']['Nature of Business'] ? $applicant[$key]['Business Details']['Nature of Business'] : '-'}}</div>
                                                </td>
                                                <td style="width: 50%;">
                                                    <div class="data-table-label">Business Address</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Business Details']['Business Address'] ? $applicant[$key]['Business Details']['Business Address'] : '-'}}</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if(isset($applicant[$key]['Incomes']) && isset($applicant[$key]['Business Details']))
                            <div class="sub-content">
                                <div class="sub-content">
                                    <div class="data">
                                        <div class="data-table">
                                            <div class="data-table-title">
                                                <div>Income Details</div>
                                            </div>
                                            @foreach($applicant[$key]['Incomes'] as $income)
                                                <table style="width: 100%;">
                                                    <tr>
                                                        <td style="width: 25%;">
                                                            <div class="data-table-label">Income Veriication Method</div>
                                                            <div class="data-table-field">{{$income['Income Verification Method'] ? $income['Income Verification Method'] : '-'}}</div>
                                                        </td>
                                                        <td style="width: 25%;">
                                                        </td>
                                                        <td style="width: 25%;">
                                                        </td>
                                                        <td style="width: 25%;">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 25%;">
                                                            <div class="data-table-label">Financial Reporting Period</div>
                                                            <div class="data-table-field">{{$income['Financial Reporting Period'] ? $income['Financial Reporting Period'] : '-'}}</div>
                                                        </td>
                                                        <td style="width: 25%;">
                                                            <div class="data-table-label">Annual Revenue</div>
                                                            <div class="data-table-field">{{$income['Annual Revenue'] ? $income['Annual Revenue'] : '-'}}</div>
                                                        </td>
                                                        <td style="width: 25%;">
                                                            <div class="data-table-label">Depreciation and Other Add Backs</div>
                                                            <div class="data-table-field">{{$income['Depreciation and Other Add Backs'] ? $income['Depreciation and Other Add Backs'] : '-'}}</div>
                                                        </td>
                                                        <td style="width: 25%;">
                                                            <div class="data-table-label">Annual Profit Before Tax</div>
                                                            <div class="data-table-field">{{$income['Annual Profit Before Tax'] ? $income['Annual Profit Before Tax'] : '-'}}</div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if(isset($applicant[$key]['Business Details']))
                                @if(isset($pdfData['Assets and Liabilities']['Business']))

                                    <?php

                                                $business_name = $applicant[$key]['Business Details']['Business Entity Name'];

                        ?>

                                    <!-- FLX-8106 -->

                                    @if(isset($pdfData['Assets and Liabilities']['Business']))

                                        <?php
                                $arr = [];

                        foreach ($pdfData['Assets and Liabilities']['Business'] as $value) {
                            foreach ($value['Owners'] as $owners) {
                                array_push($arr, $owners);
                            }
                        }

                        $search = array_search($key, $arr, true);
                        ?>

                                        @if($search !== false)
                                        <div class="sub-content" style="margin-top: 30px;">
                                            <div class="title">
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td style="width: 50%">Assets and Liabilities</td>
                                                        <td style="width: 50%; text-align: right; padding-right: 10px;">
                                                            {{$applicant[$key]['Business Details']['Business Entity Name'] ? $applicant[$key]['Business Details']['Business Entity Name'] : '-'}}
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="data">
                                                <table class="general-pages business">

                                                    <tr>
                                                        <td style="width: 15%; padding: 10px;" class="font-heavy">Type and Description</td>
                                                        <td style="width: 10%; padding: 10px;" class="font-heavy">Owned By</td>
                                                        <td style="width: 10%; padding: 10px;" class="font-heavy">Asset Value</td>
                                                        <td style="width: 10%; padding: 10px;" class="font-heavy">Borrowed Limit</td>
                                                        <td style="width: 10%; padding: 10px;" class="font-heavy">Amount Owing</td>
                                                        <td style="width: 10%; padding: 10px;" class="font-heavy">Monthly Payment</td>
                                                    </tr>

                                                    @foreach($pdfData['Assets and Liabilities']['Business'] as $index => $asset)
                                                        <tr>
                                                            <td>
                                                                @if(isset($asset['Type']))
                                                                        <p class="m-0">{{ $asset['Type'] }}</p>
                                                                        <p class="m-0 font-italic">{{ $asset['Address'] }}</p>
                                                                        <p class="m-0">{{ $asset['Year Make Model'] }}</p>
                                                                        <p class="m-0 font-heavy">{{ $asset['Financial Institution'] }}</p>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                {{ implode(', ', $asset['Owners']) }}
                                                            </td>
                                                            <td>{{isset($asset['Asset Value']) ? '$ '.number_format($asset['Asset Value']) : '-' }}</td>
                                                            <td>{{isset($asset['Credit Limit']) ? '$ '.number_format($asset['Credit Limit']) : '-' }}</td>
                                                            <td>{{isset($asset['Amount Owing']) ? '$ '.number_format($asset['Amount Owing']) : '-' }}</td>
                                                            <td>{{isset($asset['Monthly Payment']) ? '$ '.number_format($asset['Monthly Payment']) : '-' }}</td>
                                                        </tr>
                                                    @endforeach

                                                </table>
                                            </div>
                                            <div class="data-footer">
                                                <table style="width: 100%;">
                                                    <tr>
                                                        <td style="width: 20%;">&nbsp;</td>
                                                        <td style="width: 20%;">
                                                            <div>
                                                                <div class="text-right">
                                                                    <div class="combined-title">Combined <br> Asset Value</div>
                                                                </div>
                                                                <div class="combined-value text-right">
                                                                {{ isset($pdfData['Assets and Liabilities']['Combined Values']['Business']['Combined Asset Values']) ? $pdfData['Assets and Liabilities']['Combined Values']['Business']['Combined Asset Values'] : '-' }}
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td style="width: 20%;">
                                                            <div>
                                                                <div class="text-right">
                                                                    <div class="combined-title">Combined <br> Borrowed Limits </div>
                                                                </div>
                                                                <div class="combined-value text-right">
                                                                    {{ isset($pdfData['Assets and Liabilities']['Combined Values']['Business']['Combined Credit Limits']) ? $pdfData['Assets and Liabilities']['Combined Values']['Business']['Combined Credit Limits'] : '-' }}
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td style="width: 20%;">
                                                            <div>
                                                                <div class="text-right">
                                                                    <div class="combined-title">Combined <br> Amount Owing </div>
                                                                </div>
                                                                <div class="combined-value text-right">
                                                                    {{ isset($pdfData['Assets and Liabilities']['Combined Values']['Business']['Combined Amount Owing']) ? $pdfData['Assets and Liabilities']['Combined Values']['Business']['Combined Amount Owing'] : '-' }}
                                                            </div>
                                                        </td>
                                                        <td style="width: 20%;">
                                                            <div>
                                                                <div class="text-right">
                                                                    <div class="combined-title">Combined <br> Monthly Payment </div>
                                                                </div>
                                                                <div class="combined-value text-right">
                                                                {{ isset($pdfData['Assets and Liabilities']['Combined Values']['Business']['Combined Monthly Payment']) ? $pdfData['Assets and Liabilities']['Combined Values']['Business']['Combined Monthly Payment'] : '-' }}
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                        @endif
                                    @endif

                                @endif
                            @endif



                            @if(isset($applicant[$key]['Address History']) && !isset($applicant[$key]['Business Details']))
                            <div class="sub-content" style="margin-top: 30px">
                                <div class="title">
                                    <table style="width: 100%">
                                        <tr>
                                            <td style="width: 50%">Address History</td>
                                            <td style="width: 50%; text-align: right; padding-right: 10px;">
                                                {{isset($key) ? $key : ''}}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="data">
                                    <table class="loan-pages">
                                        @foreach($applicant[$key]['Address History'] as $address)
                                            <tr>
                                                <td style="width: 30%; position: relative;">
                                                    <div style="position: absolute;left: 10px;top:10px;">
                                                        {{$address['Residential Type']}}
                                                    </div>
                                                </td>
                                                <td style="width: 30%">{{$address['Full Address']}}</td>
                                                <td style="width: 40%; position: relative;">
                                                    <div style="position: absolute;right: 10px;top:10px;">
                                                        {{$address['Start'] ? 'Start: '.$address['Start'] : ''}}{{$address['End'] ? ' - End: '.$address['End'] : ''}}
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>
                            </div>
                            @endif

                            @if(isset($current_income) && sizeof($current_income) > 0 && !isset($applicant[$key]['Business Details']))
                            <div class="sub-content" style="margin-top: 30px">
                                @foreach($current_income as $income)
                                    <div class="sub-content" style="margin-top: 20px;">
                                        <div class="title">
                                            <table style="width: 100%">
                                                <tr>
                                                    <td style="width: 50%">{{$income['Income Situation']}} - {{isset($key) ? $key : ''}}</td>
                                                    <td style="width: 50%; text-align: right; padding-right: 10px;">
                                                        {{isset($income['Income Type']) ? $income['Income Type'] : ''}}
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>

                                        @if($income['Income Type'] == 'No Income')
                                        <div class="data">

                                            <div class="sub-data">
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td style="width: 50%">
                                                            <div class="title-sub">
                                                                <div>
                                                                    Reason for No Income
                                                                </div>
                                                                <div class="text-gray">
                                                                    {{$income['Reason for No Income'] ? $income['Reason for No Income'] : ''}}
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td style="width: 50%: position: relative;">
                                                            <div style="position: absolute; right: 10px; top: 10px">
                                                                <div class="right">Start Date: {{$income['Start Date']}}</div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                            <div class="data-table">
                                                <table style="width: 100%;">
                                                    <tr>
                                                        <td style="width: 100%;">
                                                            <div class="data-table-label">Additional Notes</div>
                                                            <div class="data-table-field">{{$income['Job Status'] ? $income['Job Status'] : '-'}}</div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                        </div>

                                        @elseif($income['Income Type'] == 'Company Director')
                                        <div class="data">

                                            <div class="sub-data">
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td style="width: 50%">
                                                            <div class="title-sub">
                                                            </div>
                                                        </td>
                                                        <td style="width: 50%: position: relative;">
                                                            <div class="right">
                                                                <div style="text-align: right">Start Date: {{$income['Start Date']}}</div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                            <div class="data-table">
                                                <table style="width: 100%;">
                                                    <tr>
                                                        <td style="width: 25%;">
                                                            <div class="data-table-label">Employment Job Status</div>
                                                            <div class="data-table-field">{{$income['Job Status'] ? $income['Job Status'] : '-'}}</div>
                                                        </td>
                                                        <td style="width: 25%;">
                                                            <div class="data-table-label">Business Name</div>
                                                            <div class="data-table-field">{{$income['Business Name'] ? $income['Business Name'] : '-'}}</div>
                                                        </td>
                                                        <td style="width: 50%;">

                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                        </div>

                                        @elseif($income['Income Type'] == 'PAYG Employment')
                                        <div class="data">

                                            <div class="sub-data">
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td style="width: 50%">
                                                            <div class="title-sub">
                                                                @if($income['Income Situation'] == 'Previous')
                                                                    <div>
                                                                        {{$income['Employer Name'] ? $income['Employer Name'] : '-'}}{{$income['Employer ABN'] ? ' - ABN: '.$income['Employer ABN'] : '-'}}
                                                                    </div>
                                                                    <div class="text-gray">
                                                                        {{$income['Employer Address'] ? $income['Employer Address'] : '-'}}
                                                                    </div>
                                                                @else
                                                                    <div>
                                                                        {{$income['Employer Name'] ? $income['Employer Name'] : '-'}}
                                                                    </div>
                                                                    <div class="text-gray">
                                                                        {{$income['Employer ABN'] ? 'ABN: '.$income['Employer ABN'] : '-'}}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </td>
                                                        <td style="width: 50%: position: relative;">
                                                            <div class="right">
                                                                <div style="text-align: right">Start Date: {{$income['Start Date']}}</div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                            @if($income['Income Situation'] == 'Previous Income')
                                                <div class="data-table">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Employment Job Status</div>
                                                                <div class="data-table-field">{{$income['Job Status'] ? $income['Job Status'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Job Title</div>
                                                                <div class="data-table-field">{{$income['Job Title'] ? $income['Job Title'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td style="width: 50%;">
                                                                        </td>
                                                                        <td style="width: 50%;">
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="data-table">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Employer Address</div>
                                                                <div class="data-table-field">{{$income['Employer Address'] ? $income['Employer Address'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Contact Person</div>
                                                                            <div class="data-table-field">{{$income['Contact Person'] ? $income['Contact Person'] : '-'}}</div>
                                                                        </td>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Contact Number</div>
                                                                            <div class="data-table-field">{{$income['Contact Number'] ? $income['Contact Number'] : '-'}}</div>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Employment Job Status</div>
                                                                <div class="data-table-field">{{$income['Job Status'] ? $income['Job Status'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Job Title</div>
                                                                <div class="data-table-field">{{$income['Job Title'] ? $income['Job Title'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">On Probation</div>
                                                                            <div class="data-table-field">{{$income['On Probation'] ? $income['On Probation'] : '-'}}</div>
                                                                        </td>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Gross Annual Income</div>
                                                                            <div class="data-table-field">{{$income['Gross Annual Income'] ? $income['Gross Annual Income'] : '-'}}</div>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Net Standard Pay</div>
                                                                <div class="data-table-field">{{$income['Net Standard Pay'] ? $income['Net Standard Pay'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Income Frequency</div>
                                                                <div class="data-table-field">{{$income['Income Frequency'] ? $income['Income Frequency'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td style="width: 50%;">
                                                                        </td>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Net Monthly Income</div>
                                                                            <div class="data-table-field">{{$income['Net Monthly Income'] ? $income['Net Monthly Income'] : '-'}}</div>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <div class="data-table-title">
                                                        Net Monthly Allowances and Additional Income
                                                    </div>
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Overtime Income</div>
                                                                <div class="data-table-field">{{$income['Overtime Income'] ? $income['Overtime Income'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Bonus Income</div>
                                                                <div class="data-table-field">{{$income['Bonus Income'] ? $income['Bonus Income'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Commission Income</div>
                                                                            <div class="data-table-field">{{$income['Commission Income'] ? $income['Commission Income'] : '-'}}</div>
                                                                        </td>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Allowance Income</div>
                                                                            <div class="data-table-field">{{$income['Allowance Income'] ? $income['Allowance Income'] : '-'}}</div>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @endif

                                        </div>

                                        @elseif($income['Income Type'] == 'Self-Employed')
                                        <div class="data">

                                            <div class="sub-data">
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td style="width: 50%">
                                                            <div class="title-sub">
                                                                <div>
                                                                    {{$income['Business Name'] ? $income['Business Name'] : '-'}}
                                                                </div>
                                                                <div class="text-gray">
                                                                    {{$income['Employer ABN'] ? 'ABN: '.$income['Employer ABN'] : '-'}}
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td style="width: 50%: position: relative;">
                                                            <div class="right">
                                                                <div style="text-align: right">Start Date: {{$income['Start Date']}}</div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                            @if($income['Income Situation'] == 'Previous Income')
                                                <div class="data-table">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Business Address</div>
                                                                <div class="data-table-field">{{$income['Business Address'] ? $income['Business Address'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Nature of Business</div>
                                                                <div class="data-table-field">{{$income['Nature of Business'] ? $income['Nature of Business'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="data-table">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Employer Address</div>
                                                                <div class="data-table-field">{{$income['Employer Address'] ? $income['Employer Address'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">GST Registered</div>
                                                                            <div class="data-table-field">{{$income['GST Registered'] ? $income['GST Registered'] : '-'}}</div>
                                                                        </td>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">GST Registered Date</div>
                                                                            <div class="data-table-field">{{$income['GST Registered Date'] ? $income['GST Registered Date'] : '-'}}</div>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Nature of Business</div>
                                                                <div class="data-table-field">{{$income['Nature of Business'] ? $income['Nature of Business'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Gross Annual Income</div>
                                                                            <div class="data-table-field">{{$income['Gross Annual Income'] ? $income['Gross Annual Income'] : '-'}}</div>
                                                                        </td>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Net Monthly Income</div>
                                                                            <div class="data-table-field">{{$income['Net Monthly Income'] ? $income['Net Monthly Income'] : '-'}}</div>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @endif

                                        </div>

                                        @elseif($income['Income Type'] == 'Rental Income')
                                        <div class="data">

                                            <div class="sub-data">
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td style="width: 50%">
                                                            <div class="title-sub">
                                                                <div>
                                                                    Rental Property Address
                                                                </div>
                                                                <div class="text-gray">
                                                                    {{$income['Rental Property Address'] ? $income['Rental Property Address'] : '-'}}
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td style="width: 50%: position: relative;">
                                                            <div class="right">
                                                                <div style="text-align: right">Start Date: {{$income['Start Date']}}</div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                            @if($income['Income Situation'] == 'Previous Income')
                                                <!-- no data -->
                                            @else
                                                <div class="data-table">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Income Amount</div>
                                                                <div class="data-table-field">{{$income['Income Amount'] ? $income['Income Amount'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Income Frequency</div>
                                                                <div class="data-table-field">{{$income['Income Frequency'] ? $income['Income Frequency'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Net Monthly Income</div>
                                                                <div class="data-table-field">{{$income['Net Monthly Income'] ? $income['Net Monthly Income'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @endif

                                        </div>

                                        @else
                                        <div class="data">

                                            <div class="sub-data">
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td style="width: 50%">
                                                            <div class="title-sub">
                                                                <div>
                                                                    {{$income['Sub Kind Name'] ? $income['Sub Kind Name'] : '-'}}
                                                                </div>
                                                                <div class="text-gray">
                                                                    {{$income['Other Benefits Descriptions'] ? $income['Other Benefits Descriptions'] : '-'}}
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td style="width: 50%: position: relative;">
                                                            <div class="right">
                                                                <div style="text-align: right">Start Date: {{$income['Start Date']}}</div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                            @if($income['Income Situation'] == 'Previous Income')
                                                <div class="data-table">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 100%;">
                                                                <div class="data-table-label">Additional Notes</div>
                                                                <div class="data-table-field">{{$income['Additional Notes'] ? $income['Additional Notes'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="data-table">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Income Amount</div>
                                                                <div class="data-table-field">{{$income['Income Amount'] ? $income['Income Amount'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Income Frequency</div>
                                                                <div class="data-table-field">{{$income['Income Frequency'] ? $income['Income Frequency'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Net Monthly Income</div>
                                                                <div class="data-table-field">{{$income['Net Monthly Income'] ? $income['Net Monthly Income'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 100%;">
                                                                <div class="data-table-label">Additional Notes</div>
                                                                <div class="data-table-field">{{$income['Additional Notes'] ? $income['Additional Notes'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @endif

                                        </div>
                                        @endif

                                    </div>
                                @endforeach
                            </div>
                            @endif

                        </div>

                        <div class="footer">
                        </div>

                    </div>
                @endif

                <?php

                    if (isset($incomes) && count($incomes) > 0) {
                        $applicant_incomes = array_chunk($incomes, 4);
                    }

                        ?>

                @if(isset($applicant[$key]['Incomes']) && !isset($applicant[$key]['Business Details']))
                    @foreach($applicant_incomes as $app_income)

                        <div class="document">

                            <div class="header">

                                <div class="img" style="height: 30px;">
                                </div>
                                <div class="title">
                                    <div>Finance Application</div>
                                </div>
                                <div class="sub-title">{{$pdfData['Finance Application']}}</div>

                            </div>

                            <div class="content" style="margin-top: -30px;">
                                @foreach($app_income as $incomes)
                                    <div class="sub-content" style="margin-top: 30px;">
                                        <div class="title">
                                            <table style="width: 100%">
                                                <tr>
                                                    <td style="width: 50%">{{$incomes['Income Situation']}} - {{isset($key) ? $key : ''}}</td>
                                                    <td style="width: 50%; text-align: right; padding-right: 10px;">
                                                        {{isset($incomes['Income Type']) ? $incomes['Income Type'] : ''}}
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>

                                        @if($incomes['Income Type'] == 'No Income')
                                        <div class="data">

                                            <div class="sub-data">
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td style="width: 50%">
                                                            <div class="title-sub">
                                                                <div>
                                                                    Reason for No Income
                                                                </div>
                                                                <div class="text-gray">
                                                                    {{$incomes['Reason for No Income'] ? $incomes['Reason for No Income'] : ''}}
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td style="width: 50%: position: relative;">
                                                            <div class="right">
                                                                <div style="text-align: right">Start Date: {{$incomes['Start Date']}}</div>
                                                                <div class="text-gray" style="text-align: right">{{$incomes['Income Situation'] == 'Previous Income' ? 'End Date: '.$incomes['End Date'] : '-'}}</div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                            <div class="data-table">
                                                <table style="width: 100%;">
                                                    <tr>
                                                        <td style="width: 100%;">
                                                            <div class="data-table-label">Additional Notes</div>
                                                            <div class="data-table-field">{{$incomes['Job Status'] ? $incomes['Job Status'] : '-'}}</div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                        </div>

                                        @elseif($incomes['Income Type'] == 'Company Director')
                                        <div class="data">

                                            <div class="sub-data">
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td style="width: 50%">
                                                            <div class="title-sub">
                                                            </div>
                                                        </td>
                                                        <td style="width: 50%: position: relative;">
                                                            <div class="right">
                                                                <div style="text-align: right">Start Date: {{$incomes['Start Date']}}</div>
                                                                <div class="text-gray" style="text-align: right">{{$incomes['Income Situation'] == 'Previous Income' ? 'End Date: '.$incomes['End Date'] : '-'}}</div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                            <div class="data-table">
                                                <table style="width: 100%;">
                                                    <tr>
                                                        <td style="width: 25%;">
                                                            <div class="data-table-label">Employment Job Status</div>
                                                            <div class="data-table-field">{{$income['Job Status'] ? $income['Job Status'] : '-'}}</div>
                                                        </td>
                                                        <td style="width: 25%;">
                                                            <div class="data-table-label">Business Name</div>
                                                            <div class="data-table-field">{{$income['Business Name'] ? $income['Business Name'] : '-'}}</div>
                                                        </td>
                                                        <td style="width: 50%;">

                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                        </div>

                                        @elseif($incomes['Income Type'] == 'PAYG Employment')
                                        <div class="data">

                                            <div class="sub-data">
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td style="width: 50%">
                                                            <div class="title-sub">
                                                                @if($incomes['Income Situation'] == 'Previous Income')
                                                                    <div>
                                                                        {{$incomes['Employer Name'] ? $incomes['Employer Name'] : '-'}}{{$incomes['Employer ABN'] ? ' - ABN: '.$incomes['Employer ABN'] : '-'}}
                                                                    </div>
                                                                    <div class="text-gray">
                                                                        {{$incomes['Employer Address'] ? $incomes['Employer Address'] : '-'}}
                                                                    </div>
                                                                @else
                                                                    <div>
                                                                        {{$incomes['Employer Name'] ? $incomes['Employer Name'] : '-'}}
                                                                    </div>
                                                                    <div class="text-gray">
                                                                        {{$incomes['Employer ABN'] ? 'ABN: '.$incomes['Employer ABN'] : '-'}}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </td>
                                                        <td style="width: 50%: position: relative;">
                                                            <div class="right">
                                                                <div style="text-align: right">Start Date: {{$incomes['Start Date']}}</div>
                                                                <div class="text-gray" style="text-align: right">{{$incomes['Income Situation'] == 'Previous Income' ? 'End Date: '.$incomes['End Date'] : '-'}}</div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                            @if($incomes['Income Situation'] == 'Previous Income')
                                                <div class="data-table">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Employment Job Status</div>
                                                                <div class="data-table-field">{{$incomes['Job Status'] ? $incomes['Job Status'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Job Title</div>
                                                                <div class="data-table-field">{{$incomes['Job Title'] ? $incomes['Job Title'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td style="width: 50%;">
                                                                        </td>
                                                                        <td style="width: 50%;">
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="data-table">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Employer Address</div>
                                                                <div class="data-table-field">{{$incomes['Employer Address'] ? $incomes['Employer Address'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Contact Person</div>
                                                                            <div class="data-table-field">{{$incomes['Contact Person'] ? $incomes['Contact Person'] : '-'}}</div>
                                                                        </td>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Contact Number</div>
                                                                            <div class="data-table-field">{{$incomes['Contact Number'] ? $incomes['Contact Number'] : '-'}}</div>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Employment Job Status</div>
                                                                <div class="data-table-field">{{$incomes['Job Status'] ? $incomes['Job Status'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Job Title</div>
                                                                <div class="data-table-field">{{$incomes['Job Title'] ? $incomes['Job Title'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">On Probation</div>
                                                                            <div class="data-table-field">{{$incomes['On Probation'] ? $incomes['On Probation'] : '-'}}</div>
                                                                        </td>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Gross Annual Income</div>
                                                                            <div class="data-table-field">{{$incomes['Gross Annual Income'] ? $incomes['Gross Annual Income'] : '-'}}</div>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Net Standard Pay</div>
                                                                <div class="data-table-field">{{$incomes['Net Standard Pay'] ? $incomes['Net Standard Pay'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Income Frequency</div>
                                                                <div class="data-table-field">{{$incomes['Income Frequency'] ? $incomes['Income Frequency'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td style="width: 50%;">
                                                                        </td>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Net Monthly Income</div>
                                                                            <div class="data-table-field">{{$incomes['Net Monthly Income'] ? $incomes['Net Monthly Income'] : '-'}}</div>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <div class="data-table-title">
                                                        Net Monthly Allowances and Additional Income
                                                    </div>
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Overtime Income</div>
                                                                <div class="data-table-field">{{$incomes['Overtime Income'] ? $incomes['Overtime Income'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Bonus Income</div>
                                                                <div class="data-table-field">{{$incomes['Bonus Income'] ? $incomes['Bonus Income'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Commission Income</div>
                                                                            <div class="data-table-field">{{$incomes['Commission Income'] ? $incomes['Commission Income'] : '-'}}</div>
                                                                        </td>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Allowance Income</div>
                                                                            <div class="data-table-field">{{$incomes['Allowance Income'] ? $incomes['Allowance Income'] : '-'}}</div>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @endif

                                        </div>

                                        @elseif($incomes['Income Type'] == 'Self-Employed')
                                        <div class="data">

                                            <div class="sub-data">
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td style="width: 50%">
                                                            <div class="title-sub">
                                                                <div>
                                                                    {{$incomes['Business Name'] ? $incomes['Business Name'] : '-'}}
                                                                </div>
                                                                <div class="text-gray">
                                                                    {{$incomes['Employer ABN'] ? 'ABN: '.$incomes['Employer ABN'] : '-'}}
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td style="width: 50%: position: relative;">
                                                            <div class="right">
                                                                <div style="text-align: right">Start Date: {{$incomes['Start Date']}}</div>
                                                                <div class="text-gray" style="text-align: right">{{$incomes['Income Situation'] == 'Previous Income' ? 'End Date: '.$incomes['End Date'] : '-'}}</div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                            @if($incomes['Income Situation'] == 'Previous Income')
                                                <div class="data-table">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Business Address</div>
                                                                <div class="data-table-field">{{$incomes['Business Address'] ? $incomes['Business Address'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Nature of Business</div>
                                                                <div class="data-table-field">{{$incomes['Nature of Business'] ? $incomes['Nature of Business'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="data-table">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Employer Address</div>
                                                                <div class="data-table-field">{{$incomes['Employer Address'] ? $incomes['Employer Address'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">GST Registered</div>
                                                                            <div class="data-table-field">{{$incomes['GST Registered'] ? $incomes['GST Registered'] : '-'}}</div>
                                                                        </td>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">GST Registered Date</div>
                                                                            <div class="data-table-field">{{$incomes['GST Registered Date'] ? $incomes['GST Registered Date'] : '-'}}</div>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div class="data-table-label">Nature of Business</div>
                                                                <div class="data-table-field">{{$incomes['Nature of Business'] ? $incomes['Nature of Business'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 50%;">
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Gross Annual Income</div>
                                                                            <div class="data-table-field">{{$incomes['Gross Annual Income'] ? $incomes['Gross Annual Income'] : '-'}}</div>
                                                                        </td>
                                                                        <td style="width: 50%;">
                                                                            <div class="data-table-label">Net Monthly Income</div>
                                                                            <div class="data-table-field">{{$incomes['Net Monthly Income'] ? $incomes['Net Monthly Income'] : '-'}}</div>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @endif

                                        </div>

                                        @elseif($incomes['Income Type'] == 'Rental Income')
                                        <div class="data">

                                            <div class="sub-data">
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td style="width: 50%">
                                                            <div class="title-sub">
                                                                <div>
                                                                    Rental Property Address
                                                                </div>
                                                                <div class="text-gray">
                                                                    {{$incomes['Rental Property Address'] ? $incomes['Rental Property Address'] : '-'}}
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td style="width: 50%: position: relative;">
                                                            <div class="right">
                                                                <div style="text-align: right">Start Date: {{$incomes['Start Date']}}</div>
                                                                <div class="text-gray" style="text-align: right">{{$incomes['Income Situation'] == 'Previous Income' ? 'End Date: '.$incomes['End Date'] : '-'}}</div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                            @if($incomes['Income Situation'] == 'Previous Income')
                                                <!-- no data -->
                                            @else
                                                <div class="data-table">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Income Amount</div>
                                                                <div class="data-table-field">{{$incomes['Income Amount'] ? $incomes['Income Amount'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Income Frequency</div>
                                                                <div class="data-table-field">{{$incomes['Income Frequency'] ? $incomes['Income Frequency'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Net Monthly Income</div>
                                                                <div class="data-table-field">{{$incomes['Net Monthly Income'] ? $incomes['Net Monthly Income'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @endif

                                        </div>

                                        @else
                                        <div class="data">

                                            <div class="sub-data">
                                                <table style="width: 100%">
                                                    <tr>
                                                        <td style="width: 50%">
                                                            <div class="title-sub">
                                                                <div>
                                                                    {{$incomes['Sub Kind Name'] ? $incomes['Sub Kind Name'] : '-'}}
                                                                </div>
                                                                <div class="text-gray">
                                                                    {{$incomes['Other Benefits Descriptions'] ? $incomes['Other Benefits Descriptions'] : '-'}}
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td style="width: 50%: position: relative;">
                                                            <div class="right">
                                                                <div style="text-align: right">Start Date: {{$incomes['Start Date']}}</div>
                                                                <div class="text-gray" style="text-align: right">{{$incomes['Income Situation'] == 'Previous Income' ? 'End Date: '.$incomes['End Date'] : '-'}}</div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                            @if($incomes['Income Situation'] == 'Previous Income')
                                                <div class="data-table">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 100%;">
                                                                <div class="data-table-label">Additional Notes</div>
                                                                <div class="data-table-field">{{$incomes['Additional Notes'] ? $incomes['Additional Notes'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="data-table">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Income Amount</div>
                                                                <div class="data-table-field">{{$incomes['Income Amount'] ? $incomes['Income Amount'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Income Frequency</div>
                                                                <div class="data-table-field">{{$incomes['Income Frequency'] ? $incomes['Income Frequency'] : '-'}}</div>
                                                            </td>
                                                            <td style="width: 25%;">
                                                            </td>
                                                            <td style="width: 25%;">
                                                                <div class="data-table-label">Net Monthly Income</div>
                                                                <div class="data-table-field">{{$incomes['Net Monthly Income'] ? $incomes['Net Monthly Income'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 100%;">
                                                                <div class="data-table-label">Additional Notes</div>
                                                                <div class="data-table-field">{{$incomes['Additional Notes'] ? $incomes['Additional Notes'] : '-'}}</div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            @endif

                                        </div>
                                        @endif

                                    </div>
                                @endforeach
                            </div>

                            <div class="footer">
                            </div>

                        </div>

                    @endforeach
                @endif


            @endforeach

        @endforeach
    @endif

    @if(isset($pdfData['Assets and Liabilities']['Person']) || isset($pdfData['General Household Expenses']))
        
        <?php

            $all_obj = [];

                        if (isset($pdfData['Assets and Liabilities']['Person'])) {
                            $title['Title'] = 'Assets and Liabilities';
                            array_push($all_obj, $title);

                            foreach ($pdfData['Assets and Liabilities']['Person'] as $asset) {
                                $obj['Id'] = $asset['Id'];
                                $obj['Type'] = $asset['Type'];
                                $obj['Owners'] = $asset['Owners'];
                                $obj['Asset Value'] = $asset['Asset Value'];
                                $obj['Amount Owing'] = $asset['Amount Owing'];
                                $obj['Address'] = $asset['Address'];
                                $obj['Object-Type'] = 'Assets and Liabilities';

                                $obj['Financial Institution'] = $asset['Financial Institution'];
                                $obj['Monthly Payment'] = $asset['Monthly Payment'];
                                $obj['Credit Limit'] = $asset['Credit Limit'];
                                $obj['Year Make Model'] = $asset['Year Make Model'];

                                array_push($all_obj, $obj);
                            }

                            $combine['Combined Asset Value'] = $pdfData['Assets and Liabilities']['Combined Values']['Person']['Combined Asset Values'];
                            $combine['Combined Credit Limits'] = $pdfData['Assets and Liabilities']['Combined Values']['Person']['Combined Credit Limits'];
                            $combine['Combined Amount Owing'] = $pdfData['Assets and Liabilities']['Combined Values']['Person']['Combined Amount Owing'];
                            $combine['Combined Monthly Payment'] = $pdfData['Assets and Liabilities']['Combined Values']['Person']['Combined Monthly Payment'];
                            $combine['identify'] = 'assets-and-liabilities';

                            array_push($all_obj, $combine);
                        }

                        if (isset($pdfData['General Household Expenses']['Data']) && count($pdfData['General Household Expenses']['Data']) > 0) {
                            $title['Title'] = 'General Household Expenses';
                            array_push($all_obj, $title);

                            foreach ($pdfData['General Household Expenses']['Data'] as $expenses) {
                                $obj['Type'] = $expenses['Type'];
                                $obj['Owners'] = $expenses['Owners'];
                                $obj['Object-Type'] = 'Expenses';
                                $obj['Amount'] = $expenses['Amount'];

                                array_push($all_obj, $obj);
                            }

                            $combine['Combined-Expenses'] = $pdfData['General Household Expenses']['Combined General Monthly Expenses'];
                            $combine['identify'] = 'expense';

                            array_push($all_obj, $combine);
                        }

                        $chunk_array = array_chunk($all_obj, 16);

                        ?>

        @foreach($chunk_array as $all)
        <div class="document">

            <div class="header">

                <div class="img" style="height: 30px;">
                </div>
                <div class="title">
                    <div>Finance Application</div>
                </div>
                <div class="sub-title">{{$pdfData['Finance Application']}}</div>

            </div>

            <div class="content">
                <div class="sub-content">
                    <div class="data-table-bg">
                        <table class="general-pages">
                            @for($i = 0; $i < sizeof($all); $i++)
                                @if(isset($all[$i]['Title']))
                                    @if($all[$i]['Title'] == 'Assets and Liabilities')
                                        <div class="title">Assets and Liabilities</div>
                                        <tr>
                                            <table style="width: 100%">
                                                <tr>
                                                    <td style="width: 100%">
                                                        <table style="width: 100%; font-weight: bold">
                                                            <tr>
                                                                <td style="width: 15%; padding: 10px;">Type and Description</td>
                                                                <td style="width: 10%; padding: 10px;">Owned By</td>
                                                                <td style="width: 10%; padding: 10px;">Asset Value</td>
                                                                <td style="width: 10%; padding: 10px;">Borrowed Limit</td>
                                                                <td style="width: 10%; padding: 10px;">Amount Owing</td>
                                                                <td style="width: 10%; padding: 10px;">Monthly Payment</td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>
                                        </tr>
                                    @elseif($all[$i]['Title'] == 'General Household Expenses')
                                        <div class="title" style="margin-top: 30px;">General Household Expenses</div>
                                        <tr>
                                            <td style="width: 100%">
                                                <table style="width: 100%; font-weight: bold">
                                                    <tr>
                                                        <td style="width: 30%; padding: 10px;">Expense Type</td>
                                                        <td style="width: 50%; padding: 10px;">Owners</td>
                                                        <td style="width: 20%; padding: 10px; text-align:right;">Monthly Payment</td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    @endif
                                @else
                                    @if(isset($all[$i]['Object-Type']) && $all[$i]['Object-Type'] == 'Assets and Liabilities')
                                        <tr>
                                            <table style="width: 100%; table-layout: fixed;">
                                                <tr>
                                                    <td style="width: 15%; padding: 10px;">
                                                        <div>
                                                            @if(isset($all[$i]['Type']))
                                                                    <p class="m-0">{{ $all[$i]['Type'] }}</p>
                                                                    <p class="m-0 font-italic">{{ $all[$i]['Address'] }}</p>
                                                                    <p class="m-0">{{ $all[$i]['Year Make Model'] }}</p>
                                                                    <p class="m-0 font-heavy">{{ $all[$i]['Financial Institution'] }}</p>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%; padding: 10px;">
                                                        <div>
                                                            {{isset($all[$i]['Owners']) ? $all[$i]['Owners'] : '-'}}
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%; padding: 10px;"> 
                                                        <div>
                                                            <div>{{isset($all[$i]['Asset Value']) ? '$ '.number_format($all[$i]['Asset Value']) : '-'}}</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%; padding: 10px;">
                                                        <div>
                                                            {{isset($all[$i]['Credit Limit']) ? '$ '.number_format($all[$i]['Credit Limit']) : '-'}}
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%; padding: 10px;">
                                                        <div>
                                                            {{isset($all[$i]['Amount Owing']) ? '$ '.number_format($all[$i]['Amount Owing']) : '-'}}
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%; padding: 10px;">
                                                        <div>
                                                            {{isset($all[$i]['Monthly Payment']) ? '$ '.number_format($all[$i]['Monthly Payment']) : '-'}}
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </tr>

                                    @elseif(isset($all[$i]['Object-Type']) && $all[$i]['Object-Type'] == 'Expenses')
                                        <tr class="tab">
                                            <table style="width: 100%; table-layout: fixed;">
                                                <tr>
                                                    <td style="width: 30%; padding: 10px;">
                                                        <div>
                                                            {{isset($all[$i]['Type']) ? $all[$i]['Type'] : '-'}}
                                                        </div>
                                                    </td>
                                                    <td style="width: 50%; padding: 10px;">
                                                        <div>
                                                            {{isset($all[$i]['Owners']) ? $all[$i]['Owners'] : '-'}}
                                                        </div>
                                                    </td>
                                                    <td style="width: 20%;padding: 10px;text-align:right;">
                                                        <div>
                                                            {{isset($all[$i]['Amount']) ? $all[$i]['Amount'] : '$0'}}
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </tr>
                                    @endif
                                
                                @endif

                                @if(isset($all[$i]['identify']) && $all[$i]['identify'] == 'assets-and-liabilities')

                                    <div class="data-footer">
                                        <table style="width: 100%;">
                                            <tr>
                                                <td style="width: 20%;">&nbsp;</td>
                                                <td style="width: 20%;">
                                                    <div>
                                                        <div class="text-right">
                                                            <div class="combined-title">Combined <br/>Asset Value</div>
                                                        </div>
                                                        <div class="text-right combined-value">
                                                        {{ isset($all[$i]['Combined Asset Value']) ? $all[$i]['Combined Asset Value'] : '-' }}
                                                        </div>
                                                    </div>
                                                </td>
                                                <td style="width: 20%;">
                                                    <div>
                                                        <div class="text-right">
                                                            <div class="combined-title">Combined <br/>Borrowed Limits</div>
                                                        </div>
                                                        <div class="text-right combined-value">
                                                            {{ isset($all[$i]['Combined Credit Limits']) ? $all[$i]['Combined Credit Limits'] : '-' }}
                                                        </div>
                                                    </div>
                                                </td>
                                                <td style="width: 20%;">
                                                    <div>
                                                        <div class="text-right">
                                                            <div class="combined-title">Combined <br/>Amount Owing</div>
                                                        </div>
                                                        <div class="text-right combined-value">
                                                            {{ isset($all[$i]['Combined Amount Owing']) ? $all[$i]['Combined Amount Owing'] : '-' }}
                                                    </div>
                                                </td>
                                                <td style="width: 20%;">
                                                    <div>
                                                        <div class="text-right">
                                                            <div class="combined-title">Combined <br/>Monthly Payment</div>
                                                        </div>
                                                        <div class="text-right combined-value">
                                                        {{ isset($all[$i]['Combined Monthly Payment']) ? $all[$i]['Combined Monthly Payment'] : '-' }}
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>

                                @elseif(isset($all[$i]['identify']) && $all[$i]['identify'] == 'expense')
                                    <div class="data-footer">
                                        <table style="width: 100%;">
                                            <tr>
                                                <td style="width: 20%;"></td>
                                                <td style="width: 80%;">
                                                    <div class="text-right">
                                                        <div class="combined-title">
                                                            Combined General Monthly Expenses
                                                        </div>
                                                        <div class="combined-value text-right">
                                                            {{$all[$i]['Combined-Expenses']}}
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                @endif
                            @endfor
                        </table>
                    </div>
                </div>
            </div>

            <div class="footer">

            </div>
                

        </div>
        @endforeach

    @endif
    
</body>

</html>
