
@extends('emails.layouts.layout1')

@section('content')

<p>Hey Team,</p>
<br>
<p>Please find attached submission for {{ $body['calculationAppName'] }} submitted by {{ $body['brokerName'] }}, {{ $body['brokerEmail'] }}, {{ $body['brokerPhone'] }}</p>
<br>
<p>Regards,</p>
<p>{{ $body['brokerName'] }}</p>

@endsection
