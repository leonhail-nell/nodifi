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
            }
            
            th {
              text-align: left;
            }
            
        </style>
    </head>
    <body>
        <div>

            <div class="content">
                <div class="title m-b-md">
                    Tenant List
                </div>
                
                <hr />
                
                <table>
                  <thead>
                    <th>Site</th>
                    <th>UUID</th>
                    <th>Actions</th>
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
                
            </div>
        </div>
    </body>
</html>
