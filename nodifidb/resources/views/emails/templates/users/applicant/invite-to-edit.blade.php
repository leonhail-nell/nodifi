
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Invite Email</title>

        <!-- Fonts -->

        <!-- Styles -->
        @include('style')
		@include(isset($body['tenant']) && $body['tenant'] != 'nodifi' ? 'tenant.'.$body['tenant'].'.style' : 'tenant.nodifi.style')

    </head>
    <body>
		<div class="email invite-email">
			
			<div class="container">
				
				<div class="header">
					<img src="{{ URL::to('/assets/tenant/'.$body['tenant'].'/img/logo.png') }}" class="logo">
				</div>
				
				<div class="body">	
													
					<h1 class="h1">Welcome to {{ ucwords($body['tenant']) }}</h1>
					<h2 class="h2">Your Finance Application is Ready to Begin</h2>
					<p>Hello. You have been invited to contribute to your {{ ucwords($body['tenant']) }} finance application.<p>
					<h3 class="h3">Your Account Details</h3>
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
							<div class="btn-wrapper btn-wrapper-primary">
								<a href={{ $body['url'] }}>
									Go to My Application
								</a>
							</div>
						
						@endif
						
					</div>
				
				</div>
				
				<div class="footer">
				
					@if($body['tenant'] != 'nodifi') 
						<div>
							<img src="{{ URL::to('/assets/img/nodifi-logo-powered-by.svg') }}" alt="" class="logo-powered-by">
						</div>
					@endif
				
				</div>

			</div>
			
		</div>
    </body>
</html>
