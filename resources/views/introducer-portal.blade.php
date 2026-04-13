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
        "datadogApplicationId": "3ced6d31-d024-49aa-bed6-3c5a40610bc4",
        "datadogClientToken": "pub224caaa4a339d4a5afb8fa537e6c81c3",
        "datadogProxyUrl": "/dd",
        "datadogService": "introducer-portal"
    }
    </script>

    <script nonce="{{ app('csp-nonce') }}">
        window.appConfig = JSON.parse(document.getElementById('__APP_CONFIG__').textContent);
    </script>

    @viteReactRefresh

    @vite('src/main.tsx', 'introducer-portal')
</head>

<body>
    <div id="root"></div>
</body>

</html>
