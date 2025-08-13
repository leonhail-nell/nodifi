<!DOCTYPE html>
<html lang=en>
    <head>
        <title>Individual Application</title>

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

        @if($displayBusinessSummary)
            <x-applications.application-for-business-summary :application="$application" />
        @else
            <x-applications.application-for-individual-summary :application="$application" />
        @endif

        <x-applications.lender-notes :application="$application" />

        <div class="page-break"></div>

        <x-applications.securities :application="$application" />

        <div class="page-break"></div>

        @if($isCommercialIndividual)
            @if ($displayReferences)
                <div class="avoid-break">
                    <div class="section-header mb-4">
                        <p>Details</p>
                        <h1>References</h1>
                    </div>

                    <x-applications.references :application="$application" />
                </div>
            @endif

            <div class="mb-4 new-page">
                <div class="section-header mb-0">
                    <p>Details</p>
                    <h1>{{ $applicant->display_name ?: '-' }}</h1>
                </div>

                <x-applications.person-details
                    :person="$applicant"
                    :incomes="$applicant->incomes->isNotEmpty()"
                    :assets-and-liabilities="$applicant->assets->isNotEmpty() || $applicant->liabilities->isNotEmpty()"
                    :general-expenses="$displayExpenses"
                />
            </div>

            @if ($displayStructures)
                <div class="new-page">
                     <div class="section-header">
                        <p>Overview</p>
                        <h1>Business Structure</h1>
                    </div>

                    @foreach ($structures as $structure)
                        @if (filled($structures->firstWhere('id', $structure->id)))
                            <x-applications.business-structure
                                :part="$structure"
                            />
                        @endif
                    @endforeach
                </div>

                <div class="page-break"></div>
            @endif
        
            @if($showGuarantorBusinesses)
                @foreach ($guarantorBusinesses as $business)
                      <div class="new-page">
                          <x-applications.business-details
                              :business="$business"
                              :show-income="$business->incomes->isNotEmpty()"
                              :show-assets-and-liabilities="$business->assets->isNotEmpty() || $business->liabilities->isNotEmpty()"
                          />
                      </div>
                @endforeach
            @endif
        
            @if($showGuarantorAndRelatedPeople)
                @foreach ($guarantorAndRelatedPeople as $person)
                    <div class="mb-4 new-page">
                        <div class="section-header mb-0">
                            <p>Details</p>
                            <h1>{{ $person->display_name ?: '-' }}</h1>
                        </div>

                        <x-applications.person-details
                            :person="$person"
                            :incomes="$person->incomes->isNotEmpty()"
                            :assets-and-liabilities="$person->assets->isNotEmpty() || $person->liabilities->isNotEmpty()"
                            :general-expenses="$person->expenses->isNotEmpty()"
                        />
                    </div>
                @endforeach
            @endif
        @else
            @foreach ($people as $person)
                <div class="mb-4 new-page">
                    <div class="section-header mb-0">
                        <p>Details</p>
                        <h1>{{ $person->display_name ?: '-' }}</h1>
                    </div>
                    <x-applications.person-details
                        :person="$person"
                        :incomes="$person->incomes->isNotEmpty()"
                        :assets-and-liabilities="false"
                        :general-expenses="false"
                    />
                </div>
            @endforeach

            @if ($displayAssetsAndLiabilities)
                <div class="mb-4 avoid-break">
                    <div class="section-header mb-4">
                        <p>Details</p>
                        <h1>Assets &amp; Liabilities</h1>
                    </div>

                    <x-applications.assets-and-liabilities
                        :assets="$assets"
                        :liabilities="$liabilities"
                        :display-owners="true"
                    />
                </div>
            @endif

            @if ($displayExpenses)
                <div class="mb-4 avoid-break">
                    <div class="section-header mb-4">
                        <p>Details</p>
                        <h1>Monthly Household Living Expenses</h1>
                    </div>

                    <x-applications.expenses :person="$applicant" />
                </div>
            @endif

            @if ($displayReferences)
                <div class="avoid-break">
                    <div class="section-header mb-4">
                        <p>Details</p>
                        <h1>References</h1>
                    </div>

                    <x-applications.references :application="$application" />
                </div>
            @endif
        @endif
    </body>
</html>
