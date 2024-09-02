@extends('emails.templates.asset-finance-exchange.shared.layout')

@section('content')
<img style="width:200px;" src="https://nodifi.cloud/assets/img/asset-finance-exchange-dark.png">

<div style="margin-top: 12px; margin-bottom: 12px;">
    <h3 style="
        font-size: 24px;
        font-weight: 600;
        line-height: 28px;
        font-style: normal;">
        New Referral Agreement
    </h3>

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
        Hi {{ $firstName }},
    </p> 

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
        A new referral agreement with {{ $groupName }} has been created. You can view the details of the agreement within NodifiCRM.
    </p>
</div>
@endsection
