<!DOCTYPE html>
<html class="h-full">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <link rel="stylesheet" href="https://cdn01.boxcdn.net/platform/elements/17.1.0/en-US/explorer.css" />
    <script type="text/javascript" src="https://cdn01.boxcdn.net/platform/elements/17.1.0/en-US/explorer.js"></script>


    @if (isset($page['props']['afx']) && $page['props']['afx'])
        <link rel="icon" type="image/svg+xml" href="/assets/img/favicon/afx-favicon.svg">
        <link rel="alternate icon" href="/assets/img/favicon/afx-favicon.ico">
        <link rel="apple-touch-icon" href="/assets/img/favicon/afx-apple-touch-icon.png">
        <link rel="mask-icon" href="/assets/img/favicon/afx-favicon.svg" color="#201547">
    @else
        <link rel="icon" type="image/svg+xml" href="/assets/img/favicon/favicon.svg">
        <link rel="alternate icon" href="/assets/img/favicon/favicon.ico">
        <link rel="apple-touch-icon" href="/assets/img/favicon/apple-touch-icon.png">
        <link rel="mask-icon" href="assets/img/favicon/safari-pinned-tab.svg" color="#201547">
    @endif

    <script type="application/json" id="__APP_CONFIG__">
    {
        "oauthDomain": "{{ config('app.bundle_config.oauth_domain') }}",
        "oauthClientId": "{{ config('app.bundle_config.oauth_client_id') }}",
        "apiUrl": "{{ config('app.bundle_config.api_url') }}"
    }
    </script>

    <script>
        window.appConfig = JSON.parse(document.getElementById('__APP_CONFIG__').textContent);
    </script>

    @tenantVite('src/app.ts', 'nodifi-inertia')

    @inertiaHead
</head>

<body>
    @inertia
</body>

</html>
