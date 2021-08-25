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
    <!-- page 1 -->
    <div class="document">
        <div class="header">
            <div>
                <div class="title">Applicant</div>
                <div class="app-id">#092323232</div>
            </div>
            
            <p class="sub-title">John Smith</p>
        </div>
        <div class="content">

            <div class="sub-content">

                <div class="sub-content-title">
                    Loan Requirements
                </div>
                <table class="table-content">
                    @foreach($pdfData['John Smith']['Loan Requirements'] as $key => $loan)
                        <tr>
                            <td>
                                <table style="width: 100%">
                                    <tr>
                                        <td style="width: 40%">{{$key}}</td><td class="td-data">{{$loan}}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endforeach
                </table>
                    
            </div>

            <div class="sub-content">
                
                <div class="sub-content-title">
                    Preferences & Priorities
                </div>

                <table class="table-content">
                    @foreach($pdfData['John Smith']['Preferences & Priorities'] as $key => $preference) 
                        <tr>
                            <td>
                                <table style="width: 100%">
                                    <tr>
                                        <td style="width: 40%">{{$key}}</td><td class="td-data">{{$preference}}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endforeach
                </table>

            </div>
            
            <div class="sub-content">

                <div class="sub-content-title">
                    Asset Information
                </div>
                <table class="table-content">
                    @foreach($pdfData['John Smith']['Asset Information'] as $key => $asset)
                        <tr>
                            <td>
                                <table style="width: 100%">
                                    <tr>
                                        <td style="width: 40%">{{$key}}</td><td class="td-data">{{$asset}}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endforeach
                </table>

            </div>
            
        </div>
        
    </div>

    <!-- page 2 -->
    <div class="document">
        <div class="header">
            <div class="title">
                <div>Applicant</div>
                <div class="app-id">#092323232</div>
            </div>
            
            <p class="sub-title">John Smith</p>
        </div>
        <div class="content">

            <div class="sub-content">

                <div class="sub-content-title">
                    Personal Details
                </div>
                <table class="table-content">
                    @foreach($pdfData['John Smith']['Personal Details'] as $key => $personal)
                        <tr>
                            <td>
                                <table style="width: 100%">
                                    <tr>
                                        <td style="width: 40%">{{$key}}</td><td class="td-data">{{$personal}}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endforeach
                </table>
                    
            </div>

            <div class="sub-content">
                
                <div class="sub-content-title">
                    Citizen Information
                </div>

                <table class="table-content">
                    @foreach($pdfData['John Smith']['Citizen Information'] as $key => $citizen) 
                        <tr>
                            <td>
                                <table style="width: 100%">
                                    <tr>
                                        <td style="width: 40%">{{$key}}</td><td class="td-data">{{$citizen}}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endforeach
                </table>

            </div>
            
            <div class="sub-content">

                <div class="sub-content-title">
                    ID Information
                </div>
                <table class="table-content">
                    @foreach($pdfData['John Smith']['ID Information'] as $key => $id)
                        <tr>
                            <td>
                                <table style="width: 100%">
                                    <tr>
                                        <td style="width: 40%">{{$key}}</td><td class="td-data">{{$id}}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endforeach
                </table>

            </div>

            <div class="sub-content">

                <div class="sub-content-title">
                    Credit Information
                </div>
                <table class="table-content">
                    @foreach($pdfData['John Smith']['Credit Information'] as $key => $credit)
                        <tr>
                            <td>
                                <table style="width: 100%">
                                    <tr>
                                        <td style="width: 40%">{{$key}}</td><td class="td-data">{{$credit}}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endforeach
                </table>

            </div>
            
        </div>
        
        <!-- {{print_r($pdfData['John Smith']['ID Information'])}} -->
    </div>

    <!-- page 3 -->
    <div class="document">
        <div class="header">
            <div class="title">
                <div>Applicant</div>
                <div class="app-id">#092323232</div>
            </div>
            
            <p class="sub-title">John Smith</p>
        </div>
        <div class="content">

            <div class="sub-content">

                <div class="sub-content-title">
                    Address History
                </div>
                <table class="table-content">
                    @foreach($pdfData['John Smith']['Address History'] as $key => $address)
                        <tr>
                            <td>
                                <table style="width: 100%">
                                    <tr>
                                        <td style="width: 40%">{{$key}}</td><td class="td-data">{{$address}}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endforeach
                </table>
                    
            </div>

            <div class="sub-content">
                
                <div class="sub-content-title">
                    Income History
                </div>

                <table class="table-content">
                    @foreach($pdfData['John Smith']['Income History'] as $key => $income) 
                        <tr>
                            <td>
                                <table style="width: 100%">
                                    <tr>
                                        <td style="width: 40%">{{$key}}</td><td class="td-data">{{$income}}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endforeach
                </table>

            </div>
            
        </div>
        
        <!-- {{print_r($pdfData['John Smith']['Financial Summary'])}} -->
    </div>
    <!-- page 4 -->
    <div class="document">
        <div class="header">
            <div class="title">
                <div>Applicant</div>
                <div class="app-id">#092323232</div>
            </div>
            
            <p class="sub-title">John Smith</p>
        </div>

        <div class="content">
            @foreach($pdfData['John Smith']['Financial Summary'] as $key => $summaries)
                <div class="sub-content">
                    
                    <div class="sub-content-title">
                        {{$key}}
                    </div>

                    <table class="table-content">
                        @foreach($summaries as $key => $summary)
                            <tr>
                                <td>
                                    <table style="width: 100%">
                                        <tr>
                                            @if($key == 'Asset')
                                                <td style="width: 50%">{{$key}}</td>
                                            @else
                                                <td style="width: 25%">{{$key}}</td>
                                            @endif
                                            
                                            @if($summary == 'N/A')
                                                <td class="td-data">
                                                    {{$summary}}
                                                </td>
                                            @else
                                                @foreach($summary as $sum)
                                                    <td class="td-data" style="width: 25%;">
                                                        {{$sum}}
                                                    </td>
                                                @endforeach
                                            @endif
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        @endforeach
                    </table>

                </div>
            @endforeach
        </div>

    </div>

    <!-- page 5 -->
    <div class="document">
        <div class="header">
            <div class="title">
                <div>Applicant</div>
                <div class="app-id">#092323232</div>
            </div>
            
            <p class="sub-title">John Smith</p>
        </div>

        <div class="content">
            
            <div class="sub-content">

                <div class="sub-content-title">
                    Reference
                </div>
                <table class="table-content">
                    @foreach($pdfData['John Smith']['Reference'] as $key => $referece)
                        <tr>
                            <td>
                                <table style="width: 100%">
                                    <tr>
                                        <td style="width: 40%">{{$key}}</td><td class="td-data">{{$referece}}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endforeach
                </table>

            </div>

        </div>

    </div>

    <!-- page 6 -->
    <div class="document">
        <div class="header">
            <div class="title">
                <div>Applicant</div>
                <div class="app-id">#092323232</div>
            </div>
            
            <p class="sub-title">John Smith</p>
        </div>
        <div class="content">

            <div class="sub-content">

                <div class="sub-content-title">
                    Lender Notes
                </div>
                <table class="table-content">
                    @foreach($pdfData['John Smith']['Lender Notes'] as $key => $lender)
                        <tr>
                            <td>
                                <table style="width: 100%">
                                    <tr>
                                        <td style="width: 40%">{{$key}}</td><td class="td-data">{{$lender}}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endforeach
                </table>
                    
            </div>
            
            <div class="sub-content">

                <div class="sub-content-title">
                    Vehicle
                </div>
                <table class="table-content">
                    @foreach($pdfData['John Smith']['Vehicle'] as $key => $vehicle)
                        <tr>
                            <td>
                                <table style="width: 100%">
                                    <tr>
                                        <td style="width: 40%">{{$key}}</td><td class="td-data">{{$vehicle}}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endforeach
                </table>

            </div>
            
        </div>

        <div class="footer">
            <img src="{{ url('assets/tenant/nodifi/img/logo.png') }}" width="100">
            <div class="info">
                <table>
                    <tr>
                        <td style="width: 50%;">1300 989 483</td><td>962 South Road,</td>
                    </tr>
                    <tr>
                        <td style="width: 50%;">info@nodifi.com.au</td><td>Edwardstown SA 5039</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- {{print_r($pdfData['John Smith']['Lender Notes'])}} -->
    </div>
</body>

</html>