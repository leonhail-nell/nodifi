<?php 

	// Default Nodifi

	$primary = '#201547';
	$secondary = '#00a2ff';
	$accent = '#685bc7';


	if($body['tenant'] == 'iselect1'){

		$primary = '#ff7f00';
		$secondary = '#464646';
		$accent = '#323030';

	}

	if($body['tenant'] == 'onlineloans'){

		$primary = '#4e69d9';
		$secondary = '#2bc2d1';
		$accent = '#323030';

	}

	if($body['tenant'] == 'loanmarket'){

		$primary = '#201547';
		$secondary = '#00a2ff';
		$accent = '#685bc7';

	}

?>

<div style="font-family: Helvetica,Arial,sans-serif; color: black; background: #f6f8fb; padding: 30px; font-size:15px;">
	
	<div style="border-radius: 16px; background: #fff; padding: 40px;">
	
		<img src="{{ URL::to('/assets/tenant/'.$body['tenant'].'/img/logo.png') }}" style="width:200px; margin-bottom: 26px;">
	                                              
		<h1 style="margin-bottom: 10px;">Welcome to {{ ucwords($body['tenant']) }}</h1>
		<h2>Your Finance Application is Ready to Begin</h2>
		<p>Hello. You have been invited to contribute to your {{ ucwords($body['tenant']) }} finance application.<p>
		<h3>Your Account Details</h3>
		<p>
			Username: <strong>{{ $body['applicant-details']['username'] }}</strong>
			<br>
			Email: <strong>{{ $body['applicant-details']['email'] }}</strong>
		</p>
		<p>Please click the button below to get started. The link will expire in 48 hours.</p>
		<div>
			
			
		    @if(!isset($body['url'])) 
			    
		    	<p><b>App GUID: </b> {{ $body['guid'] }} </p>
		    	<p><b>Reset Token: </b> {{ $body['token'] }} </p>
		    	
		    @else
		    
		    	<a style="margin-top:30px; font-size:14px;font-family:Helvetica,Arial,sans-serif;font-weight:bold;color:#ffffff;text-decoration:none;background-color:{{$primary}};border-top:10px solid {{$primary}};border-bottom:10px solid {{$primary}};border-left:25px solid {{$primary}};border-right:25px solid {{$primary}};border-radius:6px;display:inline-block"
			    href={{ $body['url'] }}>
				    Go to My Application
				</a>
		    	
		    @endif
		    
		</div>

		@if($body['tenant'] != 'nodifi') 
			<div>
				<img src="{{ URL::to('/assets/img/nodifi-logo-powered-by.svg') }}" alt="" width="100">
			</div>
		@endif

	</div>
	
</div>
