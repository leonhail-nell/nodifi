<!DOCTYPE html>
<html class="h-full">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <link rel="stylesheet" href="https://cdn01.boxcdn.net/platform/elements/17.1.0/en-US/explorer.css" />
    <script type="text/javascript" src="https://cdn01.boxcdn.net/platform/elements/17.1.0/en-US/explorer.js"></script>

    @if (
        \Illuminate\Support\Lottery::odds(1, 20)->choose()
        && ! app()->environment('production')
    )
        <link rel="icon" type="image/svg+xml" href="/assets/img/favicon/simsy.png">
    @else
        <link rel="icon" type="image/svg+xml" href="/assets/img/favicon/favicon.svg">
        <link rel="alternate icon" href="/assets/img/favicon/favicon.ico">
        <link rel="apple-touch-icon" href="/assets/img/favicon/apple-touch-icon.png">
        <link rel="mask-icon" href="safari-pinned-tab.svg" color="#201547">
    @endif

    @tenantVite('js/app.ts')
    @inertiaHead
  </head>
  <body>
    @inertia
  </body>
</html>
