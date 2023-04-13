@extends('emails.layouts.layout1')

@section('content')

<h1 class="h1">Applicant Contribution Submitted</h1>
<p>Hi, {{ $body['applicant']['name'] }} has completed their application and it is now waiting for your review.<p>
<h3 class="h3">Applicant Details</h3>
<p>
	Name: <strong>{{ $body['applicant']['name'] }}</strong>
	<br>
	Username: <strong>{{ $body['applicant']['username'] }}</strong>
	<br>
	Email: <strong>{{ $body['applicant']['email'] }}</strong>
</p>
<div class="links">
	<div class="btn-wrapper btn-wrapper-primary">
		<a href={{ $body['url'] }}>
			Go to Application
		</a>
	</div>
</div>

@endsection
