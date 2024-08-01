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
                    <a href="mailto:contact@assetfinanceexchange.com.au" target="_blank" class="no-decoration">
                        contact@assetfinanceexchange.com.au
                    </a>
                </div>
            </div>
        </div>
    </body>
</html>
