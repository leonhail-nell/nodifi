<!DOCTYPE html>
<html lang="en">
    <head>
        @include('emails.templates.asset-finance-exchange.shared.head-elements')
        @yield('head')
    </head>
    <body>
        <div class="background">
            <div class="content-wrapper">
                @yield('content')
                <div class="footer">
                    assetfinance.exchange • contact@assetfinanceexchange.com.au • 1800 000 000
                </div>
            </div>
        </div>
    </body>
</html>
