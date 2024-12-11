<!DOCTYPE html>
<html lang=en>
    <head>
        <title>Application</title>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.48.0/apexcharts.min.css" />
        <link href="{{ url('assets/css/pdf.css') }}" rel="stylesheet">
        <link href="{{ url('assets/fonts/inter/inter.css') }}" rel="stylesheet">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.48.0/apexcharts.min.js"></script>
        <script src="{{ url('assets/js/ApexTree.min.js') }}"></script>
    </head>
    <body class="text-sm">
        <x-header title="Finance Application" :logo="$logoPath" />

        <x-applications.group-details :application="$application" />

        <hr class="mt-4 mb-4"/>

        <x-applications.application-for-business-summary :application="$application" />

        <x-applications.lender-notes :application="$application" />

        <div class="page-break"></div>

        <x-applications.securities :application="$application" />

        <div class="page-break"></div>

        <x-applications.business-structure :application="$application" />

        <div class="page-break"></div>

        @foreach ($businesses as $business)
            <x-applications.business-details :business="$business" />
        @endforeach

        <div class="page-break"></div>

        @foreach ($people as $person)
            <div class="mb-4">
                <div class="row">
                    <div class="col-12">
                        <div class="section-header mb-0">
                            <p>Details</p>
                            <h1>{{ $person->display_name ?: '-' }}</h1>
                        </div>
                    </div>
                </div>

                <x-applications.person-details :person="$person" />
            </div>
        @endforeach
    </body>
</html>
