@extends('emails.templates.asset-finance-exchange.shared.layout')

@section('content')
<img style="width:200px;" src="https://nodifi.cloud/assets/img/asset-finance-exchange-dark.png">

<div style="margin-top: 12px; margin-bottom: 12px;">
    <h3 style="
        font-size: 24px;
        font-weight: 600;
        line-height: 28px;
        font-style: normal;">
        Referral Agreement for Approval
    </h3>

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
        {{ $requestedByName }} has sent you a referral agreement to review and sign off.
    </p>

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
        Please review the agreement with <strong>{{ $referralHubName }}</strong> available at the link below.
    </p>
</div>

@include(
    'emails.templates.asset-finance-exchange.components.button', [
        'url' =>  $urlRedirect, 
        'label' => 'View Agreement'
])
@endsection
