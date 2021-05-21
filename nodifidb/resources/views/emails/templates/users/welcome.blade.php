@extends('emails.layouts.layout1')

@section('content')

<h1 class="h1">Welcome to {{ ucfirst($body['tenant']); }}</h1>
<p>We have activated your user account.<p>
<p>To begin, please click the "Get Started" button below, then once you land on the login page, click the "Forgot Password" link and follow the prompts to set up your account.<p>

<div class="links">
	<div class="btn-wrapper btn-wrapper-primary">
		<a href={{ $body['url'] }}>
			Get Started
		</a>
	</div>
</div>

@endsection