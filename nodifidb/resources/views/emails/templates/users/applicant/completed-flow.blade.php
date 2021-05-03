
@extends('emails.layouts.layout1')

@section('content')

<h1 class="h1">Flow Completed for {{ ucwords($body['tenant']) }}</h1>
<h3 class="h3">Applicant Details</h3>
<p>
	Name: <strong>{{ $body['applicant-details']['name'] }}</strong>
	<br>
	Phone: <strong>{{ $body['applicant-details']['phone'] }}</strong>
	<br>
	Email: <strong>{{ $body['applicant-details']['email'] }}</strong>
</p>
                
@endsection
