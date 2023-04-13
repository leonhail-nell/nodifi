<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Nodifi - Email Tester</title>

	<!-- Bootstrap core CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
	
	<style>
		
		body {
			margin-top: 40px;
			background: #f6f8fb;
		}
		.content {
			padding: 40px;
			border-radius: 20px;
			background: #fff;	
		}
		.header {
			margin-bottom: 40px;
		}
		.logo {
			max-width: 200px;
		}
		h1,h2,h3 {
			margin-bottom: 20px;
		}
		p {
			margin-bottom: 20px;
		}
		
	</style>
	
    </head>
    <body>
		<div class="container" >
	  		<div class="row">
	  			<div class="col-12">
						
		            <div class="content">
			            
						<div class="header">
							<img src="{{ URL::to('/assets/tenant/'.$tenant.'/img/logo.png') }}" class="logo">
						</div>
			            
					    <h1>Email Tester</h1>
					    <p>
						    You testing from the <strong>{{ $tenant }}</strong> tenant.
							<br>
						    Emails will be sent to: <strong>{{ $to }}</strong> (change this via the query string).
					    </p>
					    
					    <h3>Templates</h3>
					    <p>
						    Choose a template to test. These correspond to the email blade files and directories in Laravel.
					    </p>
					    <ul>
						    <li>
						    	users
						    	<ul>
							    	<li>
								    	applicant
								    	<ul>
											<li><a href="?template=users.applicant.welcome&to={{ $to }}" target="_blank">welcome</a></li>
											<li><a href="?template=users.applicant.invite-to-edit&to={{ $to }}" target="_blank">invite-to-edit</a></li>
											<li><a href="?template=users.applicant.completed-flow&to={{ $to }}" target="_blank">completed-flow</a></li>
								    	</ul>
							    	</li>
						    	</ul>
						    </li>
					    </ul>
					    
					    <h3>Trouble Shooting</h3>
					    <ul>
						    <li>Is the tenant configured in config/mail.php?</li>
						    <li>Does the tenant have all the public asset files it needs? (check other tenants for reference)</li>
						    <li>Has the tenants style.blade.php been added in resources?</li>
					    </ul>
					    
		            </div>
		            
	  			</div>
	  		</div>
		</div>
    </body>
</html>

