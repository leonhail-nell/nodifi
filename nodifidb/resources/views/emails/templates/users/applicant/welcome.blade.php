
@extends('emails.layouts.layout1')

@section('content')

<h1 class="h1">Welcome to {{ ucwords($body['tenant']) }}</h1>
<h3 class="h3">Your Account Details</h3>
<p>              
	Username: <strong>{{ $body['user-details']['username'] }}</strong>
	<br>
	Email: <strong>{{ $body['user-details']['email'] }}</strong>
</p>
                
@endsection
