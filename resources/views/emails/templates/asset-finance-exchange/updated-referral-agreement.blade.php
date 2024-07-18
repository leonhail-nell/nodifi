@extends('emails.templates.asset-finance-exchange.shared.layout')

@section('content')
<img class="image" src="https://nodifi.cloud/assets/img/asset-finance-exchange-dark.png">

<div class="box">
    <h3>Referral Agreement Updated</h3>
    <p>Hi {{ $requestedByName }}</p>
    <p>This email is being sent to inform <strong>{{ $referralHubName }}</strong> has sent you an updated referral agreement.</p>
    <p>
        Your existing agreement is no longer active and you will be unable to submit new referrals to {{ $referralHubName }} until the new agreement has been approved.
    </p>
    <p> All existing referrals will continue to be processed under the active agreement when they were submitted.</p>
<div class="box">
    <a class="button" href="{{ $urlRedirect }}">
        View Agreement
    </a>
</div>
@endsection
