<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name') }} - Authorization</title>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const authButton = document.getElementById('approve');
            if (authButton) {
                authButton.click();
            }
        });
    </script>
</head>

<body>
    <form method="post" action="{{ route('passport.authorizations.approve') }}">
        @csrf

        <input type="hidden" name="state" value="{{ $request->state }}">
        <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
        <input type="hidden" name="auth_token" value="{{ $authToken }}">
        <button id="approve" type="submit">Authorize</button>
    </form>
</body>

</html>
