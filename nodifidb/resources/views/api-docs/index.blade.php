<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Dashboard Template · Bootstrap</title>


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
	</nav>

	<div class="container-fluid">
		<div class="row">
			<nav id="sidebarMenu" class="col-md-3 col-lg-3 d-md-block bg-dark sidebar collapse min-vh-100 position-fixed">
				<div class="py-3">
					<div class="sidebar-content overflow-auto vh-100 no-gutters px-3">
						<h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
							<span>Getting Started</span>
							<a class="d-flex align-items-center text-muted" href="#" aria-label="Add a new report">
								<span data-feather="plus-circle"></span>
							</a>
						</h6>
						<ul class="nav flex-column">
							<li class="nav-item">
								<a class="nav-link active" href="{{ $data['path'] }}/introduction">
									Introduction
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/authentication">
									Authentication
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resources">
									Resources
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/relationships">
									Relationships
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/filtering">
									Filtering
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/sorting">
									Sorting
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/pagination">
									Pagination
								</a>
							</li>
						</ul>

						<h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
							<span>Resources</span>
							<a class="d-flex align-items-center text-muted" href="#" aria-label="Add a new report">
								<span data-feather="plus-circle"></span>
							</a>
						</h6>

						<ul class="nav flex-column mb-2">
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-addresses">
									Addresses
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-applications">
									Applications
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-assets">
									Assets
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-businesses">
									Businesses
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-expenses">
									Expenses
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-groups">
									Groups
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-incomes">
									Incomes
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-kinds">
									Kinds
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-liabilities">
									Liabilities
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-loans">
									Loans
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-occupancies">
									Occupancies
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-parts">
									Parts
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-people">
									People
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-purchases">
									Purchases
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-references">
									References
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="/api/docs/v1/resource-users">
									Users
								</a>
							</li>
						</ul>

					</div>

				</div>
			</nav>

			<main role="main" class="col-md-9 ml-sm-auto col-lg-9 px-md-5">

				<h1>Nodifi API<span class="version">1.0.0</span></h1>

				@include($data['page'], ['data' => $data])

			</main>
		</div>
	</div>

	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>

</html>