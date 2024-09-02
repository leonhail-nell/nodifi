@extends('emails.templates.asset-finance-exchange.shared.layout')

@section('content')
<img style="width:200px;" src="https://nodifi.cloud/assets/img/asset-finance-exchange-dark.png">

<div style="margin-top: 12px; margin-bottom: 12px;">
    <h3 style="
        font-size: 24px;
        font-weight: 600;
        line-height: 28px;
        font-style: normal;">
       Referral Agreement Terminated
    </h3>

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
        This email is being sent to inform you that your agreement with {{ $referralHubName }} has been terminated.
    </p>

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
        You can view the terminated agreement at the link below.
    </p>
</div>

@include(
    'emails.templates.asset-finance-exchange.components.button', [
        'url' =>  $urlRedirect, 
        'label' => 'View Agreement'
])
@endsection
