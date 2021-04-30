
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Welcome Email</title>

        <!-- Fonts -->

        <!-- Styles -->
        @include('style')

    </head>
    <body>

		<div class="email">
            <div class="container">
                <h2 class="h2">Welcome blade - this is a test</h2>
                <div>
                    <p><b>FIRST NAME: </b> {{ $body['first_name'] }} </p>
                    <p><b>LAST NAME: </b> {{ $body['last_name'] }} </p>
                </div>
            </div>
        </div>

    </body>
</html>
