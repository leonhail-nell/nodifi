
@extends('emails.layouts.layout1')

@section('content')

<h1 class="h1">Welcome to {{ ucwords($body['tenant']) }}</h1>
<h2 class="h2">Your Finance Application is Ready to Begin</h2>
<p>Hello. You have been invited to contribute to your {{ ucwords($body['tenant']) }} finance application.<p>
<h3 class="h3">Your Account Details</h3>
<p>
	Username: <strong>{{ $body['applicant-details']['username'] }}</strong>
	<br>
	Email: <strong>{{ $body['applicant-details']['email'] }}</strong>
</p>
<div class="links">

	@if(!isset($body['urlRedirect']))

		<p><b>App GUID: </b> {{ $body['guid'] }} </p>
		<p><b>Reset Token: </b> {{ $body['token'] }} </p>

	@else
		<p>Please click the button below to get started. The link will expire in 48 hours.</p>

		<div class="btn-wrapper btn-wrapper-primary">
			<a href={{ $body['urlRedirect'] }}>
				Go to My Application
			</a>
		</div>

	@endif

</div>

@endsection
