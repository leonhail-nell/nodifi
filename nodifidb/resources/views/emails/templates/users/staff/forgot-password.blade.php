<h2> EVENT: {{ $body['title'] }} - Staff</h2>
<div>
    <p><b>NAME: </b> {{ $body['user-details']['username'] }} </p>
    <p><b>EMAIL: </b> {{ $body['user-details']['email'] }} </p>
    <p><b>TOKEN: </b> {{ $body['token'] }} </p>
    
    <a href={{ $body['url']."/".$body['token']."/".$body['user-details']['email'] }}>RESET PASSWORD</a>
    
</div>