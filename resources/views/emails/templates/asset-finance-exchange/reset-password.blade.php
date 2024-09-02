@extends('emails.templates.asset-finance-exchange.shared.layout')

@section('content')
<img style="width:200px;" src="https://nodifi.cloud/assets/img/asset-finance-exchange-dark.png">

<div style="margin-top: 12px; margin-bottom: 12px;">
    <h3 style="
        font-size: 24px;
        font-weight: 600;
        line-height: 28px;
        font-style: normal;">
        Reset Account Password
    </h3>

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
        Hi {{ $body['name'] }},
    </p>

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
        You are receiving this email as we received a password reset request for your Asset Finance Exchange account.
    </p>

    <p style="
        overflow-wrap: break-word;
        margin-top: 12px;
        margin-bottom: 12px;">
        You can use the link below to set your new password.
    </p>
</div>

@include('emails.templates.asset-finance-exchange.components.button', [
    'url' => $body['url'], 
    'label' => 'Reset Password'
])

<div style="margin-top: 12px; margin-bottom: 12px;">
    <p style="opacity: 60%;" >
        <a href="{{ $body['url'] }}" style="
            text-decoration: none;
            color: black;
            opacity: 60%;
        ">{{ $body['url'] }}</a>
    </p>

    <p style="font-size: 12px; line-height: 18px;">
        If you did not request your password to be reset you can ignore this email and your password will not be changed.
    </p>
</div>
@endsection
