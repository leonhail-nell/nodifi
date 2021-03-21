<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">

        <!-- Styles -->
        <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Nunito', sans-serif;
                font-weight: 200;
                height: 100vh;
                margin: 0;
                margin-top: 50px;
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

            .links > a {
                color: #636b6f;
                padding: 0 25px;
                font-size: 13px;
                font-weight: 600;
                letter-spacing: .1rem;
                text-decoration: none;
                text-transform: uppercase;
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
	        button,
	        .button {
		        cursor: pointer;
		        height: 36px;
	            padding-left: 12px;
	            padding-right: 12px;
	            border: none;
	            border-radius: 5px;
	            font-weight: bold;
	        }
	        button.blue,
	        .button.blue {
		        color: white;
		        background: #3564ff;
	        }
	        button.blue:hover,
	        .button.blue:hover {
		        background: #4772ff;
	        }
	        button.red,
	        .button.red {
		        color: white;
		        background: #ff394a;
	        }
	        button.red:hover,
	        .button.red:hover {
		        background: #ff4a59;
	        }
	        span.warning {
		        color:#ff394a;
		        font-weight: bold;
	        }
	        a {
				text-decoration: none;
				color: #3564ff;
				font-weight: bold;
	        }
	        a:hover {
				text-decoration: none;
		        color: #4772ff;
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
        <div>

            <div class="content">
                <div class="heading">
	                <table>
		                <tr>
			                <td>
			                    <h1>{{ config('app.name') }}
				                    <span class="base-domain">{{ config('tenancy.central_domain') }}</span>
				                    <span class="badge">{{ config('app.env') }}</span>
				                </h1>
			                </td>
			                <td style="text-align: right;">
				                <a style="font-size: 18px; font-weight:bold;" href="docs" >Docs</a>
				                <!-- &nbsp;&nbsp;|&nbsp;&nbsp; -->
				                <!-- <a style="font-size: 18px; font-weight:bold;" href="api/docs/v1" >API Docs</a> -->
			                </td>

                      @if (config('app.env') != 'local')
                        <td style="text-align: right;">
                          <form action="{{ url('logout') }}" method="POST">
                            {{ csrf_field() }}
                            <button type="submit" class="btn submit-btn-tertiary">Logout</button>
                          </form>
                        </td>
                      @endif

		                </tr>
	                </table>
                </div>
                <div class="title m-b-md">
                    Tenant List
                </div>

                <table>
                  <thead>
                    <th>Site</th>
                    <th>UUID</th>
                    <th colspan="4">Safe Actions</th>

                    @if (config('app.env') != 'production')
                      <th> <!-- spacer --> </th>
                      <th colspan="2">Irreversible Actions</th>
                    @endif
                  </thead>
                  <tbody>

                    @foreach($tenants as $tenant)
                    <tr>
                      <td><a href="//{{ $tenant->domains[0] }}" target="_blank"><?php echo str_replace('.'.$_SERVER['SERVER_NAME'], '', $tenant->domains[0]) ?></a></td>
                      <td>{{ $tenant->data['id'] }}</td>
                      <td>
                        <form action="{{ url('tenant-admin/migrate') }}" method="POST">
                          @csrf
                          <input type="hidden" name="tenant_uuid" value="{{ $tenant->data['id'] }}" />
                          <button type="submit" class="blue">Migrate</button>
                        </form>
                      </td>
                      <td>
                        <form action="{{ url('tenant-admin/seed') }}" method="POST">
                          @csrf
                          <input type="hidden" name="tenant_uuid" value="{{ $tenant->data['id'] }}" />
                          <button type="submit" class="blue">Seed</button>
                        </form>
                      </td>
                      <td>
                        <form action="{{ url('tenant-admin/setup-flex') }}" method="POST">
                          @csrf
                          <input type="hidden" name="tenant_uuid" value="{{ $tenant->data['id'] }}" />
                          <button type="submit" class="blue">Flex</button>
                        </form>
                      </td>
                      <td>
                        <form action="{{ url('tenant-admin/seed-quotable-app') }}" method="POST">
                          @csrf
                          <input type="hidden" name="tenant_uuid" value="{{ $tenant->data['id'] }}" />
                          <button type="submit" class="blue">Quotable</button>
                        </form>
                      </td>
                      <td style="width:60px;">
                      </td>

                      @if (config('app.env') != 'production')
                        <td>
                          <form action="{{ url('tenant-admin/refresh') }}" method="POST">
                            @csrf
                            <input type="hidden" name="tenant_uuid" value="{{ $tenant->data['id'] }}" />
                            <button type="submit" class="red">Refresh</button>
                          </form>
                        </td>
                        <td>
                          <form action="{{ url('tenant-admin/delete') }}" method="POST">
                            @csrf
                            <input type="hidden" name="tenant_uuid" value="{{ $tenant->data['id'] }}" />
                            <button type="submit" class="red">Delete</button>
                          </form>
                        </td>
                      @endif
                    </tr>
                    @endforeach

                  </tbody>
                </table>

                <hr />

                <form action="{{ url('tenant-admin/add') }}" method="POST">
                  @csrf
                  <input type="text" name="tenant_name" />&nbsp;&nbsp;.<?php echo $_SERVER['SERVER_NAME'] ?>&nbsp;&nbsp;&nbsp;
                  <button type="submit" class="blue" >Add Tenant</button>
                </form>

                <h3 style="margin-top: 50px;">Help</h3>
                <table>
	                <tr>
		                <th>Action</th>
		                <th>Description</th>
	                </tr>
	                <tr>
		                <td>Migrate</td>
		                <td>Runs migrate on tenant (won't delete any existing data).</td>
		            </td>
	                <tr>
		                <td>Seed</td>
		                <td>Runs default database seeder on tenant (including the local user seeder).</td>
		            </td>
	                <tr>
		                <td>Flex</td>
		                <td>Seeds the base tables for Flex. Seeds the first flow and generates the config for this flow.</td>
		            </td>
	                <tr>
		                <td>Quotable</td>
		                <td>Runs seeder that creates and populates 2 new applications with enough attached resources to produce a quote.</td>
		            </td>
	                <tr>
		                <td>Refresh</td>
		                <td>Drops all tables for tenant then runs all of the above commands (except for Quotable). <span class="warning">WARNING:</span> this will delete all of your tenants data.</td>
		            </td>
	                <tr>
		                <td>Delete</td>
		                <td>Deletes tenant and tenant database. <span class="warning">WARNING:</span> this is irreversable.</td>
		            </td>
                </table>


            </div>
        </div>
    </body>
</html>
