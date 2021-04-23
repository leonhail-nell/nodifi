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
	                                              
		<h1 style="margin-bottom: 30px;">Reset Your Password </h1>
		<p>Hello. You are receiving this email because we received a password reset request for your account. The link will expire in 48 hours.</p>

		<div style="margin-bottom: 60px;">
			
			<p><b>Name: </b> {{ $body['user-details']['username'] }} </p>
		    <p><b>Email: </b> {{ $body['user-details']['email'] }} </p>
		    
		    @if(!isset($body['reset-url'])) 
			    
		    	<p><b>Reset Token: </b> {{ $body['token'] }} </p>
		    	
		    @else
		    
		    	<a style="margin-top:30px; font-size:14px;font-family:Helvetica,Arial,sans-serif;font-weight:bold;color:#ffffff;text-decoration:none;background-color:{{$primary}};border-top:10px solid {{$primary}};border-bottom:10px solid {{$primary}};border-left:25px solid {{$primary}};border-right:25px solid {{$primary}};border-radius:6px;display:inline-block"
			    href={{ $body['reset-url']."?token=".$body['token'] }}>
				    Reset Password
				</a>
		    	
		    @endif
		    
		</div>

		@if( $body['tenant'] != 'nodifi' ) 
			<div style="vertical-align: middle;">
				<small style="display: inline-block;vertical-align: middle;margin-right: 3px">Powered by</small>
				<img src="{{ URL::to('/assets/tenant/nodifi/img/logo.svg') }}" style="width:60px; display: inline-block">
			</div>
		@endif
	
	</div>
	
</div>

