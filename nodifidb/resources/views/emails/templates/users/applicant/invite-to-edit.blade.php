
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Invite Email</title>

        <!-- Fonts -->

        <!-- Styles -->
		@include(isset($body['tenant']) && $body['tenant'] != 'nodifi' ? 'tenant.'.$body['tenant'].'.style' : 'tenant.nodifi.style')

    </head>
    <body>
		<div class="invite-email">
			
			<div class="invite-email-container">
			
				<img src="{{ URL::to('/assets/tenant/'.$body['tenant'].'/img/logo.png') }}" class="invite-email-img">
														
				<h1 class="invite-email-header">Welcome to {{ ucwords($body['tenant']) }}</h1>
				<h2>Your Finance Application is Ready to Begin</h2>
				<p>Hello. You have been invited to contribute to your {{ ucwords($body['tenant']) }} finance application.<p>
				<h3>Your Account Details</h3>
				<p>
					Username: <strong>{{ $body['applicant-details']['username'] }}</strong>
					<br>
					Email: <strong>{{ $body['applicant-details']['email'] }}</strong>
				</p>
				<p>Please click the button below to get started. The link will expire in 48 hours.</p>
				<div class="links">
					
					
					@if(!isset($body['url'])) 
						
						<p><b>App GUID: </b> {{ $body['guid'] }} </p>
						<p><b>Reset Token: </b> {{ $body['token'] }} </p>
						
					@else
					
						<a
							class="invite-email-btn"
							href={{ $body['url'] }}
						>
							Go to My Application
						</a>
						
					@endif
					
				</div>
				
				@if($body['tenant'] != 'nodifi') 
					<div>
						<img src="{{ URL::to('/assets/img/nodifi-logo-powered-by.svg') }}" alt="" class="invite-email-footer">
					</div>
				@endif

			</div>
			
		</div>
    </body>
</html>
