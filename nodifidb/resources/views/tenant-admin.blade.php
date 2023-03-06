<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Nodifi</title>

	<!-- Bootstrap core CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">

	<link href="https://fonts.googleapis.com/css2?family=Hind+Madurai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	
	@include('tenant-admin-style')
	
        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">

        <!-- Styles -->
        <style>
            html, body {
                background-color: #fff;
                color: #111;
                height: 100vh;
                margin: 0;
            }

            .full-height {
                height: 100vh;
            }

            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }

            .position-ref {
                position: relative;
            }

            .top-right {
                position: absolute;
                right: 10px;
                top: 18px;
            }

            .content {
                max-width: 1100px;
                margin: 0 auto;
                margin-bottom: 100px;
                margin-top: 50px;
            }
            h1 {
                font-size: 50px;
            }
            .base-domain {
                font-size: 30px;
                font-weight: normal;
            }
            .badge {
                font-size: 18px;
                border-radius: 5px;
                display: inline-block;
                padding: 6px 12px;
                font-weight: bold;
	            background: #f1f3f7;
            }
            .title {
                font-size: 30px;
            }

            .m-b-md {
                margin-bottom: 30px;
            }

            table {
              width: 100%;
			    border-spacing: 0;
			    border-collapse: collapse;
            }

            th {
              text-align: left;
            }
            tr:nth-child(even) {
	            background: #f1f3f7;
	        }
	        td,th {
		        padding: 10px 10px;
	        }
	        hr {
				height: 2px;
	            background-color: #cdd0da;
	            border: none;
	            margin: 10px 0 20px;
	        }
	        span.warning {
		        color:#fd5457;
		        font-weight: bold;
	        }
	        a {
				text-decoration: none;
				font-weight: bold;
	        }
	        a:hover {
				text-decoration: none;
	        }
	        input {
	            border: solid 2px #cdd0da;
	            border-radius: 5px;
	            height: 32px;
	            padding-left: 10px;
	            padding-right: 10px;
	        }


        </style>
    </head>
    <body>
	    
		<nav class="navbar navbar-light sticky-top flex-md-nowrap p-0 shadow-sm">
			<a class="navbar-brand col-md-3 col-lg-2 mr-0 px-3" href="#" alt="Nodifi">
				<div class="logo"></div>
			</a>
		</nav>
	    
		<div class="container-fluid">
	  		<div class="row">
	
	            <div class="content">
		            
	                <div class="heading">
		                <table>
			                <tr>
				                <td>
				                    <h1>{{ config('app.name') }}
					                    <span class="base-domain">{{ Arr::last(config('tenancy.central_domains')) }}</span>
					                    <span class="badge">{{ app()->environment() }}</span>
					                </h1>
				                </td>
				                <td style="text-align: right;">
					                <a style="font-size: 18px; font-weight:bold;" href="docs" >Docs</a>
					                <!-- &nbsp;&nbsp;|&nbsp;&nbsp; -->
					                <!-- <a style="font-size: 18px; font-weight:bold;" href="api/docs/v1" >API Docs</a> -->
				                </td>
	
	                      @auth
	                        <td style="text-align: right;">
	                          <form action="{{ url('logout') }}" method="POST">
	                            {{ csrf_field() }}
	                            <button type="submit" class="btn submit-btn-tertiary">Logout</button>
	                          </form>
	                        </td>
	                      @endauth
	
			                </tr>
		                </table>
	                </div>

	                @if (session()->has('message'))
	                  <div class="alert alert-success">
	                    {!! session('message') !!}
	                  </div>
                @elseif ($errors->any())
                    <div class="alert alert-danger">
                        <p>There was one or more errors with your submission:</p>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
	                @endif

	                <div class="title m-b-md">
	                    Tenant List 
	                </div>
	
	                <table>
	                  <thead>
	                    <th>Site</th>
	                    <th>UUID</th>
	                    <th colspan="4">Safe Actions</th>
	
	                    @unless(NodifiData::isInProduction())
	                      <th> <!-- spacer --> </th>
	                      <th colspan="2">Irreversible Actions</th>
	                    @endunless
	                  </thead>
	                  <tbody>
	
	                    @foreach($tenants as $tenant)
	                    <tr>
                          <td><a href="//{{ $tenant->domains->first()?->domain }}" target="_blank"><?php echo str_replace('.'.Request::getHost(), '', $tenant->domains->first()?->domain) ?></a></td>
	                      <td>{{ $tenant->id }}</td>
	                      <td>
	                        <form action="{{ url('tenant-admin/migrate') }}" method="POST">
	                          @csrf
	                          <input type="hidden" name="tenant_uuid" value="{{ $tenant->id }}" />
	                          <button type="submit" class="btn btn-primary">Migrate</button>
	                        </form>
	                      </td>
	                      <td>
	                        <form action="{{ url('tenant-admin/seed') }}" method="POST">
	                          @csrf
	                          <input type="hidden" name="tenant_uuid" value="{{ $tenant->id }}" />
	                          <button type="submit" class="btn btn-primary">Seed</button>
	                        </form>
	                      </td>
	                      <td>
	                        <form action="{{ url('tenant-admin/setup-flex') }}" method="POST">
	                          @csrf
	                          <input type="hidden" name="tenant_uuid" value="{{ $tenant->id }}" />
	                          <button type="submit" class="btn btn-primary">Flex</button>
	                        </form>
	                      </td>
	                      <td>
	                        <form action="{{ url('tenant-admin/seed-quotable-app') }}" method="POST">
	                          @csrf
	                          <input type="hidden" name="tenant_uuid" value="{{ $tenant->id }}" />
	                          <button type="submit" class="btn btn-primary">Quotable</button>
	                        </form>
	                      </td>
	                      <td style="width:60px;">
	                      </td>
	
	                      @unless(NodifiData::isInProduction())
	                        <td>
	                          <form action="{{ url('tenant-admin/refresh') }}" method="POST">
	                            @csrf
                              <input type="hidden" name="tenant_uuid" value="{{ $tenant->id }}" />
	                            <button type="submit" class="btn btn-danger">Refresh</button>
	                          </form>
	                        </td>
	                        <td>
	                          <form action="{{ url('tenant-admin/delete') }}" method="POST">
	                            @csrf
	                            <input type="hidden" name="tenant_uuid" value="{{ $tenant->id }}" />
	                            <button type="submit" class="btn btn-danger">Delete</button>
	                          </form>
	                        </td>
	                      @endunless
	                    </tr>
	                    @endforeach
	
	                  </tbody>
	                </table>
	
	                <hr />
	
	                <form action="{{ url('tenant-admin/add') }}" method="POST">
	                  @csrf
	                  <input type="text" name="tenant_name" />&nbsp;&nbsp;.{{ Request::getHost() }}&nbsp;&nbsp;&nbsp;
	                  <button type="submit" class="btn btn-primary" >Add Tenant</button>
	                </form>
	
	                <h3 style="margin-top: 50px;">Help</h3>
	                <table style="padding-bottom: 100px;">
		                <tr>
			                <th>Action</th>
			                <th>Description</th>
		                </tr>
		                <tr>
			                <td>Migrate</td>
			                <td>Runs migrate on tenant (won't delete any existing data).</td>
		                </tr>
		                <tr>
			                <td>Seed</td>
			                <td>Runs default database seeder on tenant (including the local user seeder).</td>
		                </tr>
		                <tr>
			                <td>Flex</td>
			                <td>Seeds the base tables for Flex. Seeds the first flow and generates the config for this flow.</td>
		                </tr>
		                <tr>
			                <td>Quotable</td>
			                <td>Runs seeder that creates and populates 2 new applications with enough attached resources to produce a quote.</td>
		                </tr>
		                @unless(NodifiData::isInProduction())
		                  <tr>
			                  <td>Refresh</td>
			                  <td>Drops all tables for tenant then runs all of the above commands (except for Quotable). <span class="warning">WARNING:</span> this will delete all of your tenants data.</td>
		                  </tr>
		                  <tr>
			                  <td>Delete</td>
			                  <td>Deletes tenant and tenant database. <span class="warning">WARNING:</span> this is irreversable.</td>
		                  </tr>
		                @endunless
	                </table>
	
	            </div>
	        </div>
	    </div>
    </body>
</html>
