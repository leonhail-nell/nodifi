<h2> Reset Your Password </h2>
<div>
	
    <p><b>Name: </b> {{ $body['user-details']['username'] }} </p>
    <p><b>Email: </b> {{ $body['user-details']['email'] }} </p>
    
    @if(!isset($body['reset-url'])) 
	    
    	<p><b>Reset Token: </b> {{ $body['token'] }} </p>
    	
    @else
    
    	<a href={{ $body['reset-url']."?token=".$body['token'] }}>Reset Password</a>
    	
    @endif
    
</div>