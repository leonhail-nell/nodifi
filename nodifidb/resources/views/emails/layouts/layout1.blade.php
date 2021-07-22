@php
	$tenantSubDomain = getCurrentTenantSubDomain();
@endphp

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Email</title>

        <!-- Styles -->
        @include('style')
		@include("tenant.$tenantSubDomain.style")

    </head>
    <body>
		<div class="email invite-email">

			<div class="container">

				<div class="header">
					<img src="{{ URL::to("/assets/tenant/$tenantSubDomain/img/logo.png") }}" class="logo">
				</div>

				<div class="body">
					@yield('content')
				</div>

				@if($tenantSubDomain != 'nodifi')
					<div class="footer">
							<div>
								<img src="{{ URL::to('/assets/img/nodifi-logo-powered-by.png') }}" alt="" class="logo-powered-by">
							</div>
					</div>
				@endif

			</div>

		</div>
    </body>
</html>