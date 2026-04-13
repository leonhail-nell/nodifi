
<!DOCTYPE html>
<html class="h-full">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

    <title>{{ config('app.bundle_config.app_name') }}</title>

    <link rel="icon" type="image/svg+xml" href="/assets/img/favicon/favicon.svg">
    <link rel="alternate icon" href="/assets/img/favicon/favicon.ico">
    <link rel="apple-touch-icon" href="/assets/img/favicon/apple-touch-icon.png">
    <link rel="mask-icon" href="/assets/img/favicon/favicon.svg" color="#201547">

    <script type="application/json" id="__APP_CONFIG__" nonce="{{ app('csp-nonce') }}">
    {
        "authUrl": "https://{{ request()->host() }}",
        "apiUrl": "https://{{ request()->host() }}/api/v2",
        "appName": "Portal",
        "datadogEnv": "{{app()->environment()}}",
        "datadogVersion": "{{ env('DD_VERSION') }}",
        "datadogApplicationId": "96843165-9a6d-4d51-b7e0-353485daaee5",
        "datadogClientToken": "pubfd316a9fa502d658afe2c5d9c1549962",
        "datadogProxyUrl": "/dd",
        "datadogService": "customer-portal"
    }
    </script>

    <script nonce="{{ app('csp-nonce') }}">
        window.appConfig = JSON.parse(document.getElementById('__APP_CONFIG__').textContent);
    </script>

    @viteReactRefresh

    @vite('src/main.tsx', 'customer-portal')
</head>

<body>
    <div id="root"></div>
</body>

</html>
