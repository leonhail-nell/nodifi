
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Completed Flow Email</title>

        <!-- Fonts -->

        <!-- Styles -->
        @include('style')

    </head>
    <body>

		<div class="email">
            <div class="container">
                <h2>{{ $body['title'] }} - Sales Support</h2>
                <div>
                    <p><b>NAME: </b> {{ $body['applicant-details']['name'] }} </p>
                    <p><b>PHONE: </b> {{ $body['applicant-details']['phone'] }} </p>
                    <p><b>EMAIL: </b> {{ $body['applicant-details']['email'] }} </p>
                </div>
            </div>
        </div>

    </body>
</html>
