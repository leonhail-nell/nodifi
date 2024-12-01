<section id="toc-people" class="people-details">
    <div class="section-header">
        <p>Details</p>
        <h2 class="h1">People</h2>
    </div>

    @foreach($peopleDetails as $details)
        @php
            $person = $people->find($details->id);
        @endphp

        @continue(blank($person))

        <div class="page-break">
            <div class="avoid-break">
                <p class="h3">{{ $person->display_name }}</p>

                @if ($details->personalDetails)
                    <dl class="row mb-4">
                        <dt class="col-3 mb-2">Email</dt>
                        <dd class="col-9 mb-2">{{ $person->email ?: '-' }}</dd>

                        <div class="clear"></div>

                        <dt class="col-3 mb-2">Mobile Number</dt>
                        <dd class="col-3 mb-2">{{ $person->mobile_phone ?: '-' }}</dd>

                        <dt class="col-3 mb-2">Other Phone</dt>
                        <dd class="col-3 mb-2">{{ $person->other_phone ?: '-' }}</dd>

                        <div class="clear"></div>

                        <dt class="col-3 mb-2">DOB</dt>
                        <dd class="col-3 mb-2">{{ $person->date_of_birth?->format('Y/m/d') ?: '-' }}</dd>

                        <dt class="col-3 mb-2">Age of Dependants</dt>
                        <dd class="col-3 mb-2">{{ $person->age_of_dependants ?: '-' }}</dd>

                        <div class="clear"></div>

                        <dt class="col-3 mb-2">Gender</dt>
                        <dd class="col-3 mb-2">{{ $person->gender }}</dd>

                        <dt class="col-3 mb-2">Primary Citizenship</dt>
                        <dd class="col-3 mb-2">{{ $person->primary_country_of_citizenship ?: '-' }}</dd>

                        <div class="clear"></div>

                        <dt class="col-3 mb-2">Marital Status</dt>
                        <dd class="col-3 mb-2">{{ $person->marital_status ?: '-' }}</dd>

                        <dt class="col-3 mb-2">Secondary Citizenship</dt>
                        <dd class="col-3 mb-2">{{ $person->secondary_country_of_citizenship ?: '-' }}</dd>

                        <div class="clear"></div>

                        <dt class="col-3 mb-2">Visa</dt>
                        <dd class="col-3 mb-2">{{ $person->visa ?: '-' }}</dd>

                        <dt class="col-3 mb-2">Visa Expiry Date</dt>
                        <dd class="col-3 mb-2">{{ $person->visa_expiry_date?->format('Y/m/d') ?: '-' }}</dd>
                    </dl><!-- /.row -->
                @endif

                @if ($details->idInformation)
                    <p class="h3">ID Information</p>

                    <div class="mb-3 avoid-break">
                        <p class="h4">Drivers Licence</p>

                        <dl class="row">
                            <dt class="col-3 mb-2">Licence Number</dt>
                            <dd class="col-3 mb-2">{{ $person->drivers_licence_number ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Expiry Date</dt>
                            <dd class="col-3 mb-2">{{ $person->drivers_licence_expiry?->format('Y/m/d') ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Issuing State</dt>
                            <dd class="col-3 mb-2">{{ $person->drivers_licence_state ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Card Number</dt>
                            <dd class="col-3 mb-2">{{ $person->drivers_licence_card_number ?: '-'}}</dd>
                        </dl><!-- /.row -->
                    </div><!-- /.mb-4 -->

                    <div class="mb-3 avoid-break">
                        <p class="h4">Medicare</p>

                        <dl class="row">
                            <dt class="col-3 mb-2">Medicare Number</dt>
                            <dd class="col-3 mb-2">{{ $person->medicare_number ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Position on Card</dt>
                            <dd class="col-3 mb-2">{{ $person->medicare_position_on_card ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Expiry Date</dt>
                            <dd class="col-3 mb-2">{{ $person->medicare_expiry?->format('Y/m/d') ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Colour of Card</dt>
                            <dd class="col-3 mb-2">{{ $person->medicare_colour_of_card ?: '-' }}</dd>
                        </dl><!-- /.row -->
                    </div><!-- /.mb-4 -->

                    <div class="mb-3 avoid-break">
                        <p class="h4">Passport</p>

                        <dl class="row">
                            <dt class="col-3 mb-2">Passport Number</dt>
                            <dd class="col-3 mb-2">{{ $person->passport_number ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Country of Issue</dt>
                            <dd class="col-3 mb-2">{{ $person->passport_country_of_issue ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Issue Date</dt>
                            <dd class="col-3 mb-2">{{ $person->passport_issue_date?->format('Y/m/d') ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Expiry Date</dt>
                            <dd class="col-3 mb-2">{{ $person->passport_expiry?->format('Y/m/d') ?: '-' }}</dd>
                        </dl><!-- /.row -->
                    </div><!-- /.avoid-break -->

                    <div class="mb-3 avoid-break">
                        <p class="h4">Proof of Age Card</p>

                        <dl class="row">
                            <dt class="col-3 mb-2">Card Number</dt>
                            <dd class="col-3 mb-2">{{ $person->proof_of_age_card_number ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Issuing State</dt>
                            <dd class="col-3 mb-2">{{ $person->proof_of_age_card_state ?: '-' }}</dd>
                        </dl><!-- /.row -->
                    </div>
                @endif

                @if ($details->creditInformation)
                    <p class="h3">Credit Information</p>

                    <div class="mb-3">
                        <dl class="row">
                            <dt class="col-3 mb-2">Comprehensive Score</dt>
                            <dd class="col-3 mb-2">{{ $person->comprehensive_credit_score ?: '-' }}</dd>

                            <dt class="col-3 mb-2">One Score</dt>
                            <dd class="col-3 mb-2">{{ $person->one_score ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Negative Data Score</dt>
                            <dd class="col-3 mb-2">{{ $person->negative_data_score ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Veda 1.1 Score</dt>
                            <dd class="col-3 mb-2">{{ $person->one_to_one_score ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Credit Defaults</dt>
                            <dd class="col-3 mb-2">{{ $person->credit_status ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Previously Bankrupt</dt>
                            <dd class="col-3 mb-2">{{ $person->bankruptcy_status ?: 'No' }}</dd>

                            <dt class="col-3 mb-2">Bankruptcy Declared Date</dt>
                            <dd class="col-3 mb-2">{{ $person->bankruptcy_declared_date?->format('Y/m/d') ?: '-' }}</dd>

                            <dt class="col-3 mb-2">Bankruptcy Discharged Date</dt>
                            <dd class="col-3 mb-2">{{ $person->bankruptcy_discharge_date?->format('Y/m/d') ?: '-' }}</dd>
                        </dl><!-- /.row -->
                    </div>
                @endif

                @if ($details->addressHistory && $person->occupancies->isNotEmpty())
                    <div class="mb-3">
                        <p class="h3">Address History</p>

                        <table class="table">
                            <tr>
                                <th style="width:25%">Type</th>
                                <th style="width:53%">Address</th>
                                <th style="width:22%">Dates</th>
                            </tr>

                            @foreach($person->occupancies as $occupancy)
                                <tr>
                                    <td>{{ $occupancy->residential_situation ?: '' }}</td>
                                    <td>{{ $occupancy?->address?->fullAddress() ?: '-' }}</td>
                                    <td>{{ $occupancy->occupancy_situation ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                @endif
            </div>

            @if ($details->incomes)
                <x-applications.incomes :person="$person" />
            @endif

            @if ($details->assetsAndLiabilities)
                <x-applications.assets-and-liabilities :assets="$person->assets" :liabilities="$person->liabilities" />
            @endif

            @if ($details->generalExpenses)
                <x-applications.expenses :person="$person" />
            @endif
        </div>
    @endforeach
</section><!-- /.people-details -->
