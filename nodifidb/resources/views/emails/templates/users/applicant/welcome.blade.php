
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
                <h2>{{ $body['title'] }} - Applicant</h2>
                <div>
                    <p><b>NAME: </b> {{ $body['user-details']['username'] }} </p>
                    <p><b>EMAIL: </b> {{ $body['user-details']['email'] }} </p>
                </div>
            </div>
        </div>

    </body>
</html>
