<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <!--  -->
    <link rel="stylesheet" type="text/css" href="{{ Config::get('app.url') . '/assets/css/app.css' }}" />
    <link rel="stylesheet" type="text/css" href="{{ Config::get('app.url') . '/assets/css/morris-submission-pdf.css' }}" />


</head>

<body class="morris">
    <table class="tb">
    <thead>
        <tr>
            <td class="text-center">
                <div class="header">
                    <table width="100%" height="100%">
                        <tr>
                            <td width="20%">
                                <img src="{{ Config::get('app.url') . '/assets/lender/img/lender-logo-morris-new.png' }}" alt="">
                            </td>
                            <td width="60%">
                                <h4 class="title">Submission Cover Sheet</h4>
                            </td>
                            <td width="20%">
                                <img class="nodifi-logo" src="{{ Config::get('app.url') . '/assets/img/nodifi-logo-powered-by.png' }}" alt="">
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </thead>
    <tbody>
        <!-- TR for looping -->
        <tr>
            <td>
                <div >
                    <table>
                        <tr>
                            <td>
                                <div class="information-box content">
                                    <table>
                                        <tr>
                                            <td width="30%"><h4>Introducer: <span>{{ $pdfData['broker_name'] }}</span></h4></td>
                                            <td width="70%"></td>
                                        </tr>
                                        <tr>
                                            <td width="30%"><h4>Phone: <span>{{ $pdfData['broker_phone'] }}</span></h4></td>
                                            <td width="70%"><h4>Email: <span>{{ $pdfData['broker_email'] }}</span></h4></td>
                                        </tr>
                                    </table>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="content app-details">
                                    <table>
                                        <tr>
                                            <td width="30%"><h4 class="blue">Applicant</h4></td>
                                            <td width="70%"><h3 class="applicant">{{ $pdfData['applicant']['business_legal_name'] }}</h3></td>
                                        </tr>
                                        <tr>
                                            <td width="30%"><h4 class="blue">Asset</h4></td>
                                            <td width="70%">
                                                {{ $pdfData['formatted_asset'] }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="30%">Supplier</td>
                                            <td width="70%">
                                                {{ $pdfData['formatted_loan'] }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="30%">Finance Amount</td>
                                            <td width="70%">
                                            {{ $pdfData['actual_total_amount_financed'] }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="content">
                                    <h4 class="blue">Employment</h4>
                                    <table>
                                        <tr>
                                            <td width="25%">Employment Status</td>
                                            <td width="75%">{{ $pdfData['income']['employment_job_status'] }}</td>
                                        </tr>
                                    </table>
                                    <table>
                                        <tr>
                                            <td width="25%">ABN No</td>
                                            <td width="25%">{{ $pdfData['applicant']['abn_number'] }}</td>
                                            <td width="25%">Registration Date </td>
                                            <td width="25%">{{ $pdfData['applicant']['date_registered_abn'] ? $pdfData['applicant']['date_registered_abn']->format('d/m/Y') : ' - ' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="content">
                                    <h5>Business Description</h5>
                                    <p class="description"><i>Industry experience details, What do they do?</i></p>

                                    <div>
                                        <p>{{$pdfData['business_description']}}</p>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="content">
                                    <h5>Source of Business</h5>
                                    <p class="description"><i>How does the customer source work? Who do they contract to? Are these contracts in place?</i></p>

                                    <div class="content-value">
                                        <p>{{$pdfData['source_of_business']}}</p>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="content">
                                    <h4 class="blue">Opportunity</h4>
                                    <h5>Loan Purpose</h5>
                                    <p class="description"><i>What is the finance to be used for? What will be the benefit to the client? Is this the replacement/additional asset?</i></p>

                                    <div class="content-value">
                                        <p>{{$pdfData['loan_purpose']}}</p>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <div class="content">
                                    <h4 class="blue">Understanding</h4>
                                    <h5>Credit History </h5>
                                    <p class="description"><i>Are there any issues we need to know about? If so, please explain reasons behind adverse and current status?</i></p>

                                    <div class="content-value">
                                        <p>{{$pdfData['credit_history']}}</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </tbody>
    <tfoot>
        <tr>
            <td class="text-right">
                <div class="footer">
                    <table width="100%" height="100%">
                        <tr>
                            <td>This cover sheet has been produced using the <span>Nodifi</span> Platform</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </tfoot>
    </table>
</body>

</html>
