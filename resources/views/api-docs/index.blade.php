@php
	$tenant_url = $data['tenant-url'];
	$api_url = $data['api-url'];
@endphp

<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="robots" content="noindex, nofollow">

	<title>Nodifi - API Docs</title>

	<!-- Bootstrap core CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">

	<link href="https://fonts.googleapis.com/css2?family=Hind+Madurai:wght@300;400;500;600;700&display=swap" rel="stylesheet">

	@include('api-docs.style')

	<!-- Custom styles for this template -->

</head>

<body>

	<nav class="navbar navbar-light sticky-top flex-md-nowrap p-0 shadow-sm">
		<a class="navbar-brand col-md-3 col-lg-2 mr-0 px-3" href="#" alt="Nodifi">
			<div class="logo"></div>
		</a>

		@if (config('app.env') != 'local')
			<div class="col-md-3 col-lg-2 px-3">
				<form action="{{ url('logout') }}" method="POST">
					{{ csrf_field() }}
					<button type="submit" class="btn submit-btn-tertiary">Logout</button>
				</form>
			</div>
		@endif

	</nav>

<div class="container-fluid">
  <div class="row">
    <nav id="sidebarMenu" class="col-md-3 col-lg-3 d-md-block bg-dark sidebar collapse min-vh-100 position-fixed">
      <div class="py-3">
	    <div class="sidebar-content overflow-auto vh-100 no-gutters px-3">

		    @foreach($data['menu'] as $menuBlock)

			    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
		          <span>{{ $menuBlock['heading'] }}</span>
		          <a class="d-flex align-items-center text-muted" href="#" aria-label="Add a new report">
		            <span data-feather="plus-circle"></span>
		          </a>
		        </h6>

		        <ul class="nav flex-column">
					@foreach($menuBlock['items'] as $menuItem)
						@if (isset($menuItem['heading']))
							<li class="nav-item">
								<strong>
									<span class="nav-link text-muted">
										{{ $menuItem['heading'] }}
									</span>
								</strong>
							</li>
							 <ul class="sub-nav">
								@foreach ($menuItem['items'] as $subItem)
									<li class="nav-item {{ $subItem['class'] }}">
										<a class="nav-link" href="{{ $subItem['url'] }}">
											{{ $subItem['label'] }}
										</a>
									</li>
								@endforeach
							 </ul>
						@else
							<li class="nav-item {{ $menuItem['class'] }}">
								<a class="nav-link" href="{{ $menuItem['url'] }}">
								{{ $menuItem['label'] }}
								</a>
							</li>
						@endif
						
				    @endforeach
		        </ul>

		    @endforeach

	    </div>

      </div>
    </nav>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-9 px-md-5">

		<h1>Nodifi API<span class="version">1.0.0</span></h1>

		@include($data['page'], ['data' => $data])

		<div class="page-incrementer mb-5">
			<a class="btn btn-tertiary {{ $data['prev-page']['btn-class'] }}" href="{{ $data['prev-page']['url'] }}">Back</a>
			<a class="btn btn-primary {{ $data['next-page']['btn-class'] }}" href="{{ $data['next-page']['url'] }}">Next</a>
		</div>

    </main>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>

</html>
