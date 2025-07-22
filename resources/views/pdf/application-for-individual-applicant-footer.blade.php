<!DOCTYPE html>
<html lang=en>
    <head>
        <style>
            .logo > img{
                height: 25px;
                width: auto;
            }
        </style>
    </head>

    <body>
        <table  style="width: 100%; padding-left: 50px; padding-right: 50px;">
            <tbody>
                <tr>
                    <td style="text-align: left;">
                        @if ($logoPath)
                            <div class="logo">
                                <img src="@inlinedImage($logoPath)" />
                            </div>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        <p class="page-count" style="font-weight: bold;font-size: 9px; line-height: 14px; margin: 0; font-family: 'Segoe UI', Roboto, 'Helvetica Neue', 'Noto Sans', 'Liberation Sans', Arial, sans-serif;">Page @pageNumber of @totalPages</p>
                        <p class="page-count" style="font-size: 9px; line-height: 14px; margin: 0; font-family: 'Segoe UI', Roboto, 'Helvetica Neue', 'Noto Sans', 'Liberation Sans', Arial, sans-serif;">{{ $licenseeName }} | ABN {{ $licenseeAbn }} | {{ $generatedAt }} | Application ID: {{ $application->id }}</p>
                    </td>
                </tr>
            </tbody>
        </table>
    </body>
</html>
