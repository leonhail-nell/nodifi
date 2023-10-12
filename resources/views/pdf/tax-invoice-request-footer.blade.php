<!DOCTYPE html>
<html>
    <head>
        @include('pdf.shared.head-elements')

        <script>
            // Replaces page number placeholders on load. see:
            // https://wkhtmltopdf.org/usage/wkhtmltopdf.txt
            function subst() {
                var vars = {};
                var query_strings_from_url = document.location.search.substring(1).split('&');
                for (var query_string in query_strings_from_url) {
                    if (query_strings_from_url.hasOwnProperty(query_string)) {
                        var temp_var = query_strings_from_url[query_string].split('=', 2);
                        vars[temp_var[0]] = decodeURI(temp_var[1]);
                    }
                }
                var css_selector_classes = ['page', 'frompage', 'topage'];
                for (var css_class in css_selector_classes) {
                    if (css_selector_classes.hasOwnProperty(css_class)) {
                        var element = document.getElementsByClassName(css_selector_classes[css_class]);
                        for (var j = 0; j < element.length; ++j) {
                            element[j].textContent = vars[css_selector_classes[css_class]];
                        }
                    }
                }
            }
        </script>
    </head>

    <body style="padding: 0 32px 0 32px; height: 72px;" onload="subst()">
        <table class="height-full">
            <tr>
                <td class="text-middle">
                    <img class="width-auto" style="height: 24px;" src="{{ $logoPath }}" />
                </td>
                <td class="text-middle">
                    <p class="color-black font-bold text-right">Tax Invoice Request</p>
                    <p class="color-black font-normal text-right">Page <span class="page"></span> of <span class="topage"></span></p>
                </td>
            </tr>
        </table>
    </body>
</html>
