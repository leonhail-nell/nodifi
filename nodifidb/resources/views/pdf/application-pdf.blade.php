<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <!--  -->
    <link rel="stylesheet" type="text/css" href="{{ Config::get('app.url') . '/assets/css/app.css' }}" />
    <link rel="stylesheet" type="text/css" href="{{ Config::get('app.url') . '/assets/css/app-pdf.css' }}" />

</head>

<body>
    @foreach($pdfData as $key => $data)

        @if($key == 'Loan Requirements')
            @if(isset($pdfData['Loan Requirements']))
                <div class="document">

                    <div class="header">

                        <div class="img">
                            <img src="{{ url('assets/tenant/nodifi/img/logo.png') }}" width="140">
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

                            if(isset($pdfData['Key People'])) {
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
                                                <li>
                                                    <div class="box">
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
                                                </li>
                                                
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if(isset($pdfData['Purchases']))
                            <?php $purchase_index = 1; ?>
                            <div class="sub-content" style="margin-top: 30px">
                                <div class="title">
                                    Purchases
                                </div>
                                <div class="data">
                                    <div class="purchase">
                                    @foreach($pdfData['Purchases'] as $purchase)
                                        <div class="purchase-title">
                                            <div class="purchase-left-title">
                                                <div>
                                                    {{$purchase_index}}. {{$purchase['Purchase Type']}}
                                                </div>
                                                <div class="sub-title">
                                                    {{isset($purchase['Condition']) ? $purchase['Condition'] : ''}}{{isset($purchase['Year']) ? ' - '.$purchase['Year'] : ''}} {{isset($purchase['Make']) ? ' - '.$purchase['Make'] : ''}} {{$purchase['Model']}} {{$purchase['Variant']}} NVIC: {{$purchase['Nvic']}}
                                                </div>
                                            </div>
                                            <div class="purchase-right-title">
                                                <div>
                                                    Purchase Price: {{$purchase['Purchase Price']}}
                                                </div>
                                                <div class="sub-title">
                                                    Cash Deposit: {{$purchase['Cash Deposit']}}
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
                                        <?php $purchase_index++ ?>
                                    @endforeach
                                    </div>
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
                                                <td>{{$reference['reference_type']}} {{$reference['reference_business_name'] ? ' - '.$reference['reference_business_name'] : ''}} {{$reference['reference_name'] ? ' - '.$reference['reference_name'] : ''}} {{$reference['address'] ? ' - '.$reference['address'] : ''}}</td>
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

                @if(isset($pdfData['Business Structure']))
                    <div class="document">
                        <div class="header">

                            <div class="img">
                                <img src="{{ url('assets/tenant/nodifi/img/logo.png') }}" width="140">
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
                                                    <td>{{$reference['reference_type']}} {{$reference['reference_business_name'] ? ' - '.$reference['reference_business_name'] : ''}} {{$reference['reference_name'] ? ' - '.$reference['reference_name'] : ''}} {{$reference['address'] ? ' - '.$reference['address'] : ''}}</td>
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

    @if(isset($pdfData['Applicants']))
        @foreach($pdfData['Applicants'] as $applicant)

            @foreach($applicant as $key => $data)
                @if(isset($applicant[$key]['Detailed Information']) || isset($applicant[$key]['Address History']))
                    <div class="document">

                        <div class="header">

                            <div class="img">
                                <img src="{{ url('assets/tenant/nodifi/img/logo.png') }}" width="140">
                            </div>
                            <div class="title">
                                <div>Finance Application</div>
                            </div>
                            <div class="sub-title">{{$pdfData['Finance Application']}}</div>

                        </div>

                        <div class="content">
                            @if(isset($applicant[$key]['Detailed Information']))
                            <div class="sub-content">
                                <div class="title">Detailed Information {{isset($key) ? ' - '.$key : ''}}</div>
                                <div class="data">
                                    <div class="data-table">
                                        <table style="width: 100%;">
                                            <div class="data-table-title">Personal</div>
                                            <tr>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">First Name</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['First Name'] ? $applicant[$key]['Detailed Information']['Personal']['First Name'] : '-'}}</div>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Middle Name</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Middle Name'] ? $applicant[$key]['Detailed Information']['Personal']['Middle Name'] : '-'}}</div>
                                                </td>
                                                <td style="width: 50%;">
                                                    <table style="width: 100%;">
                                                        <tr>
                                                            <td style="width: 50%;">
                                                                <div>
                                                                    <div class="data-table-label">Last Name</div>
                                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Last Name'] ? $applicant[$key]['Detailed Information']['Personal']['Last Name'] : '-'}}</div>
                                                                </div>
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
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Mobile Number</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Mobile Phone'] ? $applicant[$key]['Detailed Information']['Personal']['Mobile Phone'] : '-'}}</div>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Other Phone</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Other Phone'] ? $applicant[$key]['Detailed Information']['Personal']['Other Phone'] : '-'}}</div>
                                                </td>
                                                <td style="width: 50%;">
                                                    <div class="data-table-label">Email Address</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Email'] ? $applicant[$key]['Detailed Information']['Personal']['Email'] : '-'}}</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Gender</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Gender'] ? $applicant[$key]['Detailed Information']['Personal']['Gender'] : '-'}}</div>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div class="data-table-label">Marital Status</div>
                                                    <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Personal']['Marital Status'] ? $applicant[$key]['Detailed Information']['Personal']['Marital Status'] : '-'}}</div>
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
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Identification']['Visa Expiry Date'] ? $applicant[$key]['Detailed Information']['Identification']['Visa Expiry Date'] : '-'}}</div>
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
                                                    <div class="data-table-field">{{isset($applicant[$key]['Detailed Information']['Identification']['Position on Card']) ? $applicant[$key]['Detailed Information']['Identification']['Position on Card'] : '-'}}</div>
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
                                                                <div class="data-table-field">{{$applicant[$key]['Detailed Information']['Credit History']['Bankruptcy Discharged Date'] ? $applicant[$key]['Detailed Information']['Credit History']['Bankruptcy Discharged Date'] : '-'}}</div>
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

                            @if(isset($applicant[$key]['Address History']))
                            <div class="sub-content" style="margin-top: 30px">
                                <div class="title">Address History {{isset($key) ? ' - '.$key : ''}}</div>
                                <div class="data">
                                    <table class="loan-pages">
                                        @foreach($applicant[$key]['Address History'] as $address)
                                            <tr>
                                                <td>{{$address['Full Address']}}</td>
                                                <td>{{$address['Residential Type']}}</td>
                                                <td>{{$address['Start'] ? 'Start: '.$address['Start'] : ''}}{{$address['End'] ? ' - End: '.$address['End'] : ''}}</td>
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

                <?php 

                    if(isset($applicant[$key]['Incomes'])) {

                        $applicant_incomes = array_chunk($applicant[$key]['Incomes'], 3);
                        
                    }
                
                ?>
                @if(isset($applicant[$key]['Incomes']))
                    @foreach($applicant_incomes as $app_income)

                        <div class="document">

                            <div class="header">

                                <div class="img">
                                    <img src="{{ url('assets/tenant/nodifi/img/logo.png') }}" width="140">
                                </div>
                                <div class="title">
                                    <div>Finance Application</div>
                                </div>
                                <div class="sub-title">{{$pdfData['Finance Application']}}</div>

                            </div>

                            <div class="content" style="margin-top: -20px;">
                                @foreach($app_income as $incomes)
                                    <div class="sub-content" style="margin-top: 20px;">
                                        <div class="title">
                                            <div>{{$incomes['Income Situation']}}</div>
                                            <div class="right">
                                                {{isset($incomes['Income Type']) ? $incomes['Income Type'].' - ' : ''}}{{isset($incomes['Income Start Date']) ? 'Start Date: '.$incomes['Income Start Date'] : ''}}{{isset($incomes['Income End Date']) ? ' - End: '.$incomes['Income End Date'] : ''}}
                                            </div>
                                        </div>
                                        <div class="data">

                                            <div class="sub-data">{{$incomes['Employer Name'] ? $incomes['Employer Name'].' -' : ''}}{{$incomes['Employer ABN'] ? ' ABN: '.$incomes['Employer ABN'] : ''}}</div>
                                            <div class="sub-data float-right">Contact Person: {{$incomes['Emnployer Contact Person']}}</div>
                                            <div class="sub-data">{{$incomes['Data']['Employer Address']}}</div>
                                            <div class="sub-data float-right">Contact Number: {{$incomes['Employer Contact Number']}}</div>

                                            <div class="data-table" style="margin-top: 10px;">
                                                <table style="width: 100%;">
                                                    <tr>
                                                        <td style="width: 25%;">
                                                            <div class="data-table-label">Employment Job Status</div>
                                                            <div class="data-table-field">{{$incomes['Data']['Employment Job Status'] ? $incomes['Data']['Employment Job Status'] : '-'}}</div>
                                                        </td>
                                                        <td style="width: 25%;">
                                                            <div class="data-table-label">Job Title</div>
                                                            <div class="data-table-field">{{$incomes['Data']['Job Title'] ? $incomes['Data']['Job Title'] : '-'}}</div>
                                                        </td>
                                                        <td style="width: 50%;">
                                                            <table style="width: 100%;">
                                                                <tr>
                                                                    <td style="width: 50%;">
                                                                    </td>
                                                                    <td style="width: 50%;">
                                                                        <div class="data-table-label">Gross Annual Income</div>
                                                                        <div class="data-table-field">{{$incomes['Data']['Gross Annual Income'] ? $incomes['Data']['Gross Annual Income'] : '-'}}</div>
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
                                                            <div class="data-table-field">{{$incomes['Data']['Net Standard Pay'] ? $incomes['Data']['Net Standard Pay'] : '-'}}</div>
                                                        </td>
                                                        <td style="width: 25%;">
                                                            <div class="data-table-label">Income Frequency</div>
                                                            <div class="data-table-field">{{$incomes['Data']['Income Period'] ? $incomes['Data']['Income Period'] : '-'}}</div>
                                                        </td>
                                                        <td style="width: 50%;">
                                                            <table style="width: 100%;">
                                                                <tr>
                                                                    <td style="width: 50%;">
                                                                    </td>
                                                                    <td style="width: 50%;">
                                                                        <div class="data-table-label">Net Monthly Income</div>
                                                                        <div class="data-table-field">{{$incomes['Data']['Net Monthly Amount'] ? $incomes['Data']['Net Monthly Amount'] : '-'}}</div>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                </table>
                                                <table style="width: 100%;">
                                                    <tr>
                                                        <td style="width: 25%;">
                                                            <div class="data-table-label">Overtime Pay (monthly net)</div>
                                                            <div class="data-table-field">{{$incomes['Data']['Overtime Pay Monthly Net'] ? $incomes['Data']['Overtime Pay Monthly Net'] : '-'}}</div>
                                                        </td>
                                                        <td style="width: 25%;">
                                                            <div class="data-table-label">Bonus (monthly net)</div>
                                                            <div class="data-table-field">{{$incomes['Data']['Bonus Monthly Net'] ? $incomes['Data']['Bonus Monthly Net'] : '-'}}</div>
                                                        </td>
                                                        <td style="width: 50%;">
                                                            <table style="width: 100%;">
                                                                <tr>
                                                                    <td style="width: 50%;">
                                                                        <div class="data-table-label">Commission (monthly net)</div>
                                                                        <div class="data-table-field">{{$incomes['Data']['Commission Monthly Net'] ? $incomes['Data']['Commission Monthly Net'] : '-'}}</div>
                                                                    </td>
                                                                    <td style="width: 50%;">
                                                                        <div class="data-table-label">Work Allowance (monthly net)</div>
                                                                        <div class="data-table-field">{{$incomes['Data']['Work Allowance Net Monthly'] ? $incomes['Data']['Work Allowance Net Monthly'] : '-'}}</div>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                        </div>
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

    @if(isset($pdfData['Assets']) || isset($pdfData['Liabilities']))
        <div class="document">

            <div class="header">

                <div class="img">
                    <img src="{{ url('assets/tenant/nodifi/img/logo.png') }}" width="140">
                </div>
                <div class="title">
                    <div>FINANCE APPLICATION</div>
                </div>
                <div class="sub-title">{{$pdfData['Finance Application']}}</div>

            </div>

            <div class="content">
                
                @if(isset($pdfData['Assets']))
                    <div class="sub-content">
                        <div class="title">
                            <div>Assets</div>
                        </div>
                        <div class="data">
                            <table class="general-pages">

                                <tr>
                                    <td style="width: 10%">ID</td>
                                    <td style="width: 10%">Link</td>
                                    <td style="width: 55%">Asset Type and Description</td>
                                    <td style="width: 20%">Owners</td>
                                    <td style="width: 15%">Value</td>
                                </tr>
                                            
                                @foreach($pdfData['Assets']['Data'] as $key => $asset)
                                    <tr>
                                        <td class="td-text">{{$asset['Id']}}</td>
                                        <td class="td-text">{{$asset['Link']}}</td>
                                        <td class="td-text">
                                            <div>{{$asset['Type']}}</div>
                                            <div>{{$asset['Address']}}</div>
                                        </td class="td-text">
                                        <td class="td-text">{{$asset['Address']}}</td>
                                        <td class="td-text">{{$asset['Amount']}}</td>
                                    </tr>
                                @endforeach
                                
                            </table>
                        </div>
                        <div class="data-footer">
                            <table style="width: 100%;">
                                <tr>
                                    <td style="width: 70%;"></td>
                                    <td style="width: 30%;">
                                        <div class="right">
                                            <div>
                                                Combined Asset Value:
                                            </div>
                                            <div class="right">
                                                {{$pdfData['Assets']['Combined Asset Value']}}
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                @endif

                @if(isset($pdfData['Liabilities']))
                    <div class="sub-content" style="margin-top: 30px;">
                        <div class="title">
                            <div>Liabilities</div>
                        </div>
                        <div class="data">
                            <table class="general-pages">

                                <tr>
                                    <td style="width: 5%">ID</td>
                                    <td style="width: 10%">Link</td>
                                    <td style="width: 30%">Asset Type and Description</td>
                                    <td style="width: 20%">Owners</td>
                                    <td style="width: 10%">Credit Limit</td>
                                    <td style="width: 10%">Amount Owning</td>
                                    <td style="width: 10%">Monthly Payment</td>
                                </tr>

                                @foreach($pdfData['Liabilities']['Data'] as $key => $liability)
                                    <tr>
                                        <td class="td-text">{{$liability['Id']}}</td>
                                        <td class="td-text">{{$liability['Link']}}</td>
                                        <td class="td-text">
                                            <div>{{$liability['Type']}}</div>
                                            <div>{{$liability['Type']}}</div>
                                        </td class="td-text">
                                        <td class="td-text">{{$liability['Owners']}}</td>
                                        <td class="td-text">{{$liability['Credit Limit']}}</td>
                                        <td class="td-text">{{$liability['Amount']}}</td>
                                        <td class="td-text">{{$liability['Monthly Payment']}}</td>
                                    </tr>
                                @endforeach
                                
                            </table>
                        </div>
                        <div class="data-footer">
                            <table style="width: 100%;">
                                <tr>
                                    <td style="width: 27%;">
                                        <div>
                                            Combined Credit Limits: 
                                        </div>
                                        <div>
                                            {{$pdfData['Liabilities']['Combined Liabilities']['Combined Credit Limits']}}
                                        </div>
                                    </td>
                                    <td style="width: 35%; text-align: center;">
                                        <div>
                                            Combined Liabilities: 
                                        </div>
                                        <div>
                                            {{$pdfData['Liabilities']['Combined Liabilities']['Combined Liabilities']}}
                                        </div>
                                    </td>
                                    <td style="width: 33%;">
                                        <div class="right">
                                            <div>
                                                Combined Monthly Payment:
                                            </div>
                                            <div class="right">
                                                {{$pdfData['Liabilities']['Combined Liabilities']['Combined Monthly Payment']}}
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            <div class="footer">
            </div>

        </div>
    @endif

    @if(isset($pdfData['General Expenses']))
        <div class="document">

            <div class="header">

                <div class="img">
                    <img src="{{ url('assets/tenant/nodifi/img/logo.png') }}" width="140">
                </div>
                <div class="title">
                    <div>Finance Application</div>
                </div>
                <div class="sub-title">{{$pdfData['Finance Application']}}</div>

            </div>

            <div class="content">

                <div class="sub-content">
                    <div class="title">
                        <table>
                            <tr>
                                <td style="width: 100%;">General Expenses</td>
                            </tr>
                        </table>
                    </div>
                    <div class="data">
                        <table class="general-pages">

                            <tr>
                                <td style="width: 30%">Expense Type</td>
                                <td style="width: 50%">Owners</td>
                                <td style="width: 20%">Monthly Payment</td>
                            </tr>

                            @foreach($pdfData['General Expenses']['Data'] as $key => $asset)
                                    <tr>
                                        @foreach($asset as $key => $data)
                                            <td class="td-text">{{$data}}</td>
                                        @endforeach
                                    </tr>
                            @endforeach
                            
                        </table>
                    </div>
                    <div class="data-footer">
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 65%;"></td>
                                <td style="width: 35%;">
                                    <div class="right">
                                        <div>
                                            Combined Monthly Payment:
                                        </div>
                                        <div class="right">
                                            {{$pdfData['General Expenses']['Combined Monthly Payment']}}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

            </div>

            <div class="footer">
            </div>

        </div>
    @endif

</body>

</html>