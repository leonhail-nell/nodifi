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
                margin-bottom: 50px;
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
                max-width: 1000px;
                margin: 0 auto;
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
	            margin: 10px 0;
	        }
            
        </style>
    </head>
    <body>
        <div>

            <div class="content">
                <div class="title m-b-md">
                    Tenant List
                </div>
                
                <table>
                  <thead>
                    <th>Site</th>
                    <th>UUID</th>
                    <th colspan="3">Safe Actions</th>
                    <th> <!-- spacer --> </th>
                    <th colspan="2">Irreversable Actions</th>
                  </thead>
                  <tbody>

                    @foreach($tenants as $tenant)
                    <tr>
                      <td>{{ $tenant->domains[0] }}</td>
                      <td>{{ $tenant->data['id'] }}</td>
                      <td>
                        <form action="{{ url('tenant-admin/migrate') }}" method="POST">
                          @csrf
                          <input type="hidden" name="tenant_uuid" value="{{ $tenant->data['id'] }}" />
                          <button type="submit">Migrate</button>
                        </form>
                      </td>
                      <td>
                        <form action="{{ url('tenant-admin/seed') }}" method="POST">
                          @csrf
                          <input type="hidden" name="tenant_uuid" value="{{ $tenant->data['id'] }}" />
                          <button type="submit">Seed</button>
                        </form>
                      </td>
                      <td>
                        <form action="{{ url('tenant-admin/setup-flex') }}" method="POST">
                          @csrf
                          <input type="hidden" name="tenant_uuid" value="{{ $tenant->data['id'] }}" />
                          <button type="submit">Flex</button>
                        </form>
                      </td>
                      <td style="width:60px;">
                      </td>
                      <td>
                        <form action="{{ url('tenant-admin/refresh') }}" method="POST">
                          @csrf
                          <input type="hidden" name="tenant_uuid" value="{{ $tenant->data['id'] }}" />
                          <button type="submit">Refresh</button>
                        </form>
                      </td>
                      <td>
                        <form action="{{ url('tenant-admin/delete') }}" method="POST">
                          @csrf
                          <input type="hidden" name="tenant_uuid" value="{{ $tenant->data['id'] }}" />
                          <button type="submit">Delete</button>
                        </form>
                      </td>
                    </tr>
                    @endforeach
                    
                  </tbody>
                </table>
                
                <hr />
                
                <form action="{{ url('tenant-admin/add') }}" method="POST">
                  @csrf
                  <input type="text" name="tenant_name" />
                  <button type="submit">Add</button>
                </form>
                
                <hr />
                
                <h3>Help</h3>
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
		                <td>Refresh</td>
		                <td>Drops all tables for tenant then runs all of the above commands. <span style="color:red; font-weight: bold;">WARNING:</span> this will delete all of your tenants data.</td>
		            </td>
	                <tr>
		                <td>Delete</td>
		                <td>Deletes tenant and tenant database. <span style="color:red; font-weight: bold;">WARNING:</span> this is irreversable.</td>
		            </td>
                </table>
                
                
            </div>
        </div>
    </body>
</html>
