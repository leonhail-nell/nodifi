@extends('emails.templates.asset-finance-exchange.shared.layout')

@section('content')
<img style="width:200px;" src="https://nodifi.cloud/assets/img/asset-finance-exchange-dark.svg">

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
        A new referral agreement has been created.
    </p>

    <div>
        <h2>Agreement Details:</h2>
        <strong>Group:</strong> {{ $groupName }} <br/>
        <strong>Email:</strong> {{ $groupEmail }} <br/>
        <strong>Phone:</strong> {{ $groupPhone }} <br/>

        <strong>Executed By:</strong> {{ $executedBy }} <br/>
        <strong>Executed At:</strong> {{ $executedAt }} <br/>
    </div>

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
       To see the full details of the agreement, please view within NodifiCRM.
    </p>
</div>
@endsection
