<h2> Reset Your Password </h2>
<div>
    <p><b> {{ $body['organisation'] }} Accounts with email: </b></p>
    <p>{{ $body['email'] }} </p>
    
    <p><b> Please follow the link for the account you wish to reset: </b></p>
    
    @foreach ( $body['users'] as $data)
    
        <p><b>NAME: </b> {{ $data['user-details']['username'] }} </p>
        
        @if (!$data['reset-url'])
            <p><b>TOKEN: </b> {{ $data['token'] }} </p>
        @else
            <a href="{{ $data['reset-url'].'?token='.$data['token'].'&email='.$data['user-details']['email'].'&username='.$data['user-details']['username'] }}">RESET PASSWORD</a>
        @endif
        
    @endforeach
    
    
    
</div>