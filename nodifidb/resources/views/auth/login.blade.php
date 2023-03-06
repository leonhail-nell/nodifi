<?php 

	$bgcolor = '';

	if(isset(tenant()->domains))
		$bgcolor = '#f6f8fb';
	else
		$bgcolor = '#201547';
	
?>
<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="robots" content="noindex, nofollow">

    <title>Login</title>

	<!-- Bootstrap core CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">

	<link href="https://fonts.googleapis.com/css2?family=Hind+Madurai:wght@300;400;500;600;700&display=swap" rel="stylesheet">

	@include('style')

    <style type="text/css">
/*
        .box {
            width: 600px;
            margin: auto;
            border: 1px solid  #ccc;
        }
*/
		body {
			background: <?php echo $bgcolor; ?>;
		}
		.well {
			background: white;
			border-radius: 8px;
		}
    </style>
</head>
<body>


    <div class="container my-4">

		<div class="row">

			<div class="col-12">

				<div class="well p-5 mt-5  mx-auto" style="max-width: 400px;">

					<div class="logo mx-auto mb-5 mt-4" style="height:30px; width:180px;">
						<img src="{{ url('assets/tenant/nodifi/img/logo.png') }}" width="180">
					</div>

			        <p align="center" style="margin-bottom: 0px;">Please login to continue</p><br />

                   @if ($errors->any())
			            @foreach($errors->all() as $error)
			                <div class="alert alert-danger">
			                    {{ $error }}
			                </div>
			            @endforeach
			        @endif

			        <form method="post" action="{{ url('login') }}">
			            {{ csrf_field() }}
			            <div class="form-group">
			                <label>Username</label>
			                <input type="text" name="username" class="form-control" />
			            </div>
			            <div class="form-group">
			                <label>Password</label>
			                <input type="password" name="password" class="form-control" />
			            </div>
			            <div class="form-group text-center pt-2">
			                <input type="submit" name="login" class="btn btn-primary" value="Login" />
			            </div>
			        </form>

				</div>

			</div>

		</div>

    </div>

</body>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>

</html>
