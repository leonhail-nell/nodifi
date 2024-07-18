@extends('emails.templates.asset-finance-exchange.shared.layout')

@section('content')
<img class="image" src="https://nodifi.cloud/assets/img/asset-finance-exchange-dark.png">

<div class="box">
    <h3>Referral Agreement for Approval</h3>
    <p>{{ $requestedByName }} has sent you a referral agreement to review and sign off.</p>
    <p>
        Please review the agreement with <strong>{{ $referralHubName }}</strong> available at the link below.
    </p>
</div>

<div class="box">
    <a class="button" href="{{ $urlRedirect }}">
        View Agreement
    </a>
</div>
@endsection
