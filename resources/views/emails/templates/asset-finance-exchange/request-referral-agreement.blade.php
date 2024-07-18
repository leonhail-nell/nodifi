@extends('emails.templates.asset-finance-exchange.shared.layout')

@section('content')
<img class="image" src="https://nodifi.cloud/assets/img/asset-finance-exchange-dark.png">

<div class="box">
    <h3>Referral Agreement Request</h3>
    <p>{{ $requestedByName }} would like you to create a referral agreement with <strong>{{ $referralHubName }}</strong>.</p>
    <p>
        Please sign into MyCRM to view the asset finance exchange marketplace.
    </p>
</div>

<div class="box">
    <a class="button" href="{{ $urlRedirect }}">
        Go To MyCRM
    </a>
</div>
@endsection
