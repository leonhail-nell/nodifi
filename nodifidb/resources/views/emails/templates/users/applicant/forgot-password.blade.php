<h2> EVENT: {{ $body['title'] }} - Applicant</h2>
<div>
    <p><b>NAME: </b> {{ $body['user-details']['username'] }} </p>
    <p><b>EMAIL: </b> {{ $body['user-details']['email'] }} </p>
    <p><b>TOKEN: </b> {{ $body['token'] }} </p>
    
    <a href={{ $body['url'] }}>RESET PASSWORD</a>
    
</div>