<!DOCTYPE html>
<html lang="en">
    <head>
        @include('emails.templates.asset-finance-exchange.shared.head-elements')
        @yield('head')
    </head>
    <body style="
        color: black;
        font-family: 'Inter', 'Helvetica', 'Arial', 'Verdana', sans-serif;
        line-height: 24px;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;">
         <div style="
            padding: 30px;
            background-repeat: repeat; 
            position: absolute; 
            top: 0; 
            left: 0; 
            right: 0; 
            bottom: 0; 
            background: url('https://nodifi.cloud/assets/img/afx-background-graphic-email.jpg'); 
            z-index: -1;">
            <div style="
                margin: auto;
                width: 500px;
                height: auto;
                border-top: solid 6px #031110;
                border-radius: 8px;
                box-shadow: 0px 12px 32px -6px rgba(0, 0, 0, 0.16);
                background: #ffffff;
                padding-top: 64px;
                padding-bottom: 60px;
                padding-left: 48px;
                padding-right: 48px;
                gap: 40px;
                display: block;
            ">
                @yield('content')
                <div style="
                    opacity: 60%;
                    margin-top: 30px;
                    font-size: 14px;
                ">
                    <a href="mailto:contact@assetfinanceexchange.com.au" target="_blank" style="
                        text-decoration: none;
                        color: black;
                        opacity: 60%;
                    ">
                        contact@assetfinanceexchange.com.au
                    </a>
                </div>
            </div>
        </div>
    </body>
</html>
