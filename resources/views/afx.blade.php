<!DOCTYPE html>
<html class="h-full">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

    <link rel="icon" type="image/svg+xml" href="/assets/img/favicon/afx-favicon.svg">
    <link rel="alternate icon" href="/assets/img/favicon/afx-favicon.ico">
    <link rel="apple-touch-icon" href="/assets/img/favicon/afx-apple-touch-icon.png">
    <link rel="mask-icon" href="/assets/img/favicon/afx-favicon.svg" color="#201547">

    <script type="application/json" id="__APP_CONFIG__" nonce="{{ app('csp-nonce') }}">
    {
        "authUrl": "https://{{ request()->host() }}",
        "apiUrl": "https://{{ request()->host() }}/api/v2",
        "appName": "Asset Finance Exchange",
        "datadogEnv": "{{app()->environment()}}",
        "datadogVersion": "{{ env('DD_VERSION') }}",
        "datadogApplicationId": "90f4d9c7-404c-4cc1-b7ff-3ecbac076e56",
        "datadogClientToken": "pubbf3b74b276647c5fc2e5c22d6d11c78b",
        "datadogProxyUrl": "/dd",
        "datadogService": "asset-finance-exchange"
    }
    </script>

    <script nonce="{{ app('csp-nonce') }}">
        window.appConfig = JSON.parse(document.getElementById('__APP_CONFIG__').textContent);
    </script>

    @viteReactRefresh

    @vite('src/main.tsx', 'asset-finance-exchange')
</head>

<body>
    <div id="root"></div>
</body>

</html>
