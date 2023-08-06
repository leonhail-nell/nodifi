@extends('emails.layouts.layout1')

@php
$frontendUrl = getNodifiCloudUrl();
@endphp

@section('content')

<div>
    <p>Hi {{ $body['brokerName'] }},</p>

    <p>Congrats! A new lead has been captured from NodifiCX. You can view it in MyApps.<p>

    <a href="{{ $frontendUrl }}/nodifi/my-apps/draft">
        Go to MyApps
    </a>
</div>

@endsection
