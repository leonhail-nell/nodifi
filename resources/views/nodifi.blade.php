<!DOCTYPE html>
<html class="h-full">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

    <link rel="icon" type="image/svg+xml" href="/assets/img/favicon/favicon.svg">
    <link rel="alternate icon" href="/assets/img/favicon/favicon.ico">
    <link rel="apple-touch-icon" href="/assets/img/favicon/apple-touch-icon.png">
    <link rel="mask-icon" href="assets/img/favicon/safari-pinned-tab.svg" color="#201547">

    <script type="application/json" id="__APP_CONFIG__">
    {
        "authUrl": "https://{{ request()->host() }}",
        "apiUrl": "https://{{ request()->host() }}/api/v2",
        "appName": "Nodifi Portal",
        "datadogEnv": "{{app()->environment()}}",
        "datadogApplicationId": "aceb9b1b-8de6-4a4c-b0f6-af4b13f3e91c",
        "datadogClientToken": "pub379bda9e626fda74239ac4f775a6bf10",
        "datadogService": "nodifi",
        "feature": {
          "enableWindowToken": {{config('features.enable_window_token.enabled', false) ? "true" : "false"}}
        }
    }
    </script>
    <script>
        window.appConfig = JSON.parse(document.getElementById('__APP_CONFIG__').textContent);
    </script>

    @viteReactRefresh

    @tenantVite('src/main.tsx', 'nodifi-portal')
</head>

<body>
    <div id="root"></div>
</body>

</html>
