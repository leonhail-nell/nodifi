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
        "authUrl": "https://{{ request()->host() }}",
        "apiUrl": "https://{{ request()->host() }}/api/v2",
        "appName": "Nodifi",
        "datadogEnv": "{{app()->environment()}}",
        "datadogApplicationId": "4721e2a5-7db4-431f-b08b-dc367ccc675f",
        "datadogClientToken": "pubb3bf8dfda1f3aca4e1a4c10f698afae7",
        "datadogService": "inertia-frontend",
        "features": {
            "primaryScenario": @json(config('features.primary_scenario', false))
        }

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

    @if (App::isProduction() && Auth::user() && Auth::user()->isMyCrmUser())
        <script>
            (function(apiKey) {
                (function(p, e, n, d, o) {
                    var v, w, x, y, z;
                    o = p[d] = p[d] || {};
                    o._q = o._q || [];
                    v = ['initialize', 'identify', 'updateOptions', 'pageLoad', 'track'];
                    for (w = 0, x = v.length; w < x; ++w)(function(m) {
                        o[m] = o[m] || function() {
                            o._q[m === v[0] ? 'unshift' : 'push']([m].concat([].slice.call(arguments, 0)));
                        };
                    })(v[w]);
                    y = e.createElement(n);
                    y.async = !0;
                    y.src = 'https://cdn.eu.pendo.io/agent/static/' + apiKey + '/pendo.js';
                    z = e.getElementsByTagName(n)[0];
                    z.parentNode.insertBefore(y, z);
                })(window, document, 'script', 'pendo');

                pendo.initialize({
                    visitor: {
                        id: {{ Auth::user()->mycrm_id }}
                    },
                    account: {
                        id: {{ Auth::user()->defaultGroup?->mycrm_id }}
                    },
                });
            })('ecefe866-1d9e-4a27-70f0-411e72fdf6e4');
        </script>
    @endif
</body>

</html>
