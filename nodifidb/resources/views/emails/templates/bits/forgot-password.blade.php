
<div style="font-family: Helvetica,Arial,sans-serif; color: black;">
	<img src="{{ URL::to('/assets/tenant/'.$body['tenant'].'/img/logo.svg') }}" style="width:200px; margin-bottom: 30px;">
	<h1 style="margin-bottom: 30px;">Reset Your Password </h1>
	<p>Hi. You are receiving this email because we received a password reset request for your account. The link will expire in 48 hours.</p>
	<div>
		
	    <p><b>Name: </b> {{ $body['user-details']['username'] }} </p>
	    <p><b>Email: </b> {{ $body['user-details']['email'] }} </p>
	    
	    @if(!isset($body['reset-url'])) 
		    
	    	<p><b>Reset Token: </b> {{ $body['token'] }} </p>
	    	
	    @else
	    
	    	<a style="margin-top:30px; margin-bottom: 30px; font-size:14px;font-family:Helvetica,Arial,sans-serif;font-weight:bold;color:#ffffff;text-decoration:none;background-color:#00a2ff;border-top:10px solid #00a2ff;border-bottom:10px solid #00a2ff;border-left:25px solid #00a2ff;border-right:25px solid #00a2ff;border-radius:6px;display:inline-block"
		    href={{ $body['reset-url']."?token=".$body['token'] }}>
			    Reset Password
			</a>
	    	
	    @endif
	    
	</div>
</div>

