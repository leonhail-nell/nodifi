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
    <body>
        <x-header title="Finance Application" :logo="$logoPath" />

        <x-applications.group-details :application="$application" />

        <hr class="mt-4 mb-4"/>

        @if ($config->applicationSummary)
            <x-applications.application-for-business-summary :application="$application" />

            <x-applications.lender-notes :application="$application" />

            <div class="page-break"></div>
        @endif

        @if ($config->securities)
            <x-applications.securities :application="$application" />

            <div class="page-break"></div>
        @endif

        @if ($config->structures->isNotEmpty())
            <div class="section-header page-break">
                <p>Overview</p>
                <h1>Business Structure</h1>
            </div>
        @endif

        @foreach ($structures as $structure)
            @if (filled($config->structures->firstWhere('id', $structure->id)))
                <x-applications.business-structure
                    :part="$structure"
                />
            @endif
        @endforeach

        @if ($config->structures->isNotEmpty())
            <div class="page-break"></div>
        @endif

        @foreach ($businesses as $business)
            @if (filled($businessConfig = $config->businesses->firstWhere('id', $business->id)))
                <div class="new-page">
                    <x-applications.business-details
                        :business="$business"
                        :show-income="$businessConfig->income"
                        :show-assets-and-liabilities="$businessConfig->assetsAndLiabilities"
                    />
                </div>
            @endif
        @endforeach

        @if ($hasReferences && $config->references)
            <div class="avoid-break">
                <div class="section-header new-page mb-4">
                    <p>Details</p>
                    <h1>References</h1>
                </div>

                <x-applications.references :application="$application" />
            </div>
        @endif

        @foreach ($people as $person)
            @if (filled($personConfig = $config->people->firstWhere('id', $person->id)))
                <div class="section-header mb-0 new-page">
                    <p>Details</p>
                    <h1>{{ $person->display_name ?: '-' }}</h1>
                </div>

                <x-applications.person-details
                    :person="$person"
                    :credit-information="$personConfig->creditDetails"
                    :address-history="$personConfig->addressHistory"
                    :assets-and-liabilities="$personConfig->assetsAndLiabilities"
                    :incomes="$personConfig->income"
                    :general-expenses="$personConfig->expenses"
                />
            @endif
        @endforeach
    </body>
</html>
