<h2>{{ $body['title'] }}</h2>
<div>
    <p><b>APPLICATION: </b> <a href="#"> {{ $body['app-url'] }} </a></p>
</div>

<div>
    <p>Welcome! You've been invited to contribute to this finance application.</p>
    <p> Confirming your email is {{ $body['applicant-details']['email'] }}.</p>
</div>

<div>
    <p>Know your login? <a href="#">[Login here]</a> </p>
</div>

<div>
    <p>Don't know your password? <a href="#">[Reset password]</a> </p>
</div>