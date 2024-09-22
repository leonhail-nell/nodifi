@extends('emails.templates.asset-finance-exchange.shared.layout')

@section('content')
<img style="width:200px;" src="https://nodifi.cloud/assets/img/asset-finance-exchange-dark.svg">

<div style="margin-top: 12px; margin-bottom: 12px;">
    <h3 style="
        font-size: 24px;
        font-weight: 600;
        line-height: 28px;
        font-style: normal;">
       Referral Agreement Request
    </h3>

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
        {{ $requestedByName }} would like you to create a referral agreement with <strong>{{ $referralHubName }}</strong>.
    </p>
       
    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
        Please sign into MyCRM to view the asset finance exchange marketplace.
    </p>
</div>

@include(
    'emails.templates.asset-finance-exchange.components.button', [
        'url' =>  $urlRedirect, 
        'label' => 'Go To MyCRM'
])
@endsection
