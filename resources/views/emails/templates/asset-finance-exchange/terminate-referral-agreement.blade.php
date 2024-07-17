@extends('emails.templates.asset-finance-exchange.shared.layout')

@section('content')
<img class="image" src="https://nodifi.cloud/assets/img/asset-finance-exchange-dark.png">

<div class="box">
    <h3>Referral Agreement Terminated</h3>
    <p>This email is being sent to inform you that your agreement with {{ $referralHubName }} has been terminated.</p>
    <p>
        You can view the terminated agreement at the link below.
    </p>
</div>

<div class="box">
    <a class="button" href="{{ $urlRedirect }}">
        View Agreement
    </a>
</div>
@endsection
