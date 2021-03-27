<h2> Reset Your Password </h2>
<div>
    <p><b>NAME: </b> {{ $body['user-details']['username'] }} </p>
    <p><b>EMAIL: </b> {{ $body['user-details']['email'] }} </p>
    <p><b>TOKEN: </b> {{ $body['token'] }} </p>
    
    <a href={{ $body['reset-url']."/".$body['token']."/".$body['user-details']['email'] }}>RESET PASSWORD</a>
    
</div>