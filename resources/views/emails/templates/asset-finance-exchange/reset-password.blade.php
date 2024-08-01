@extends('emails.templates.asset-finance-exchange.shared.layout')

@section('content')
<img class="image" src="{{ URL::to("/assets/img/asset-finance-exchange-dark.png") }}">

<div class="box">
    <h3>Reset Account Password</h3>
    <p>Hi {{ $body['name'] }}</p>
    <p>
        You are receiving this email as we received a password reset request for your Asset Finance Exchange account.
    </p>
    <p>You can use the link below to set your new password.</p>
</div>

<div class="box">
    <a class="button" href="{{ $body['url'] }}">
        Reset Password
    </a>
</div>

<div class="box">
    <p class="link" >
        <a href="{{ $body['url'] }}" class="no-decoration">{{ $body['url'] }}</a>
    </p>
    <p class="small">
        If you did not request your password to be reset you can ignore this email and your password will not be changed.
    </p>
</div>
@endsection
