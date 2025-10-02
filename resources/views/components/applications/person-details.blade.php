<!-- START person-details -->
<div class="page-break">
    @if ($personalDetails)
        <div class="row">
            <div class="col-3 mt-2">
                <div class="strong one-line">DOB</div>
                <div class="one-line">{{ $dateOfBirth }}</div>
            </div>

            <div class="col-3 mt-2">
                <div class="strong one-line">Phone</div>
                <div class="one-line">{{ $phone }}</div>
            </div>

            <div class="col-3 mt-2">
                <div class="strong one-line">Other Phone</div>
                <div class="one-line">{{ $otherPhone }}</div>
            </div>

            <div class="col-3 mt-2">
                <div class="strong one-line">Gender</div>
                <div class="one-line">{{ $gender }}</div>
            </div>
        </div>

        <div class="row">
            <div class="col-3 mt-2">
                <div class="strong one-line">Marital Status</div>
                <div class="one-line">{{ $maritalStatus }}</div>
            </div>

            <div class="col-3 mt-2">
                <div class="strong one-line">Age of Dependants</div>
                <div class="one-line">{{ $ageOfDependants }}</div>
            </div>

            <div class="col-3 mt-2">
                <div class="strong one-line">Email</div>
                <div class="one-line">{{ $email }}</div>
            </div>
            
            <div class="col-3 mt-2">
                <div class="strong one-line">Previous Name</div>
                <div class="one-line">{{ $otherFullname }}</div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 mt-4">
                <h3 class="mt-0 mb-0">Citizenship Information</h3>
            </div>
        </div>

        <div class="row">
            <div class="col-3 mt-2">
                <div class="strong one-line">Primary Citizenship</div>
                <div class="one-line">{{ $primaryCitizenship }}</div>
            </div>

            <div class="col-3 mt-2">
                <div class="strong one-line">Secondary Citizenship</div>
                <div class="one-line">{{ $secondaryCitizenship }}</div>
            </div>

            <div class="col-3 mt-2">
                <div class="strong one-line">Visa</div>
                <div class="one-line">{{ $visa }}</div>
            </div>

            <div class="col-3 mt-2">
                <div class="strong one-line">Visa Expiry Date</div>
                <div class="one-line">{{ $visaExpiryDate }}</div>
            </div>
        </div>
    @endif

    @if ($idInformation)
        @if ($isDriversLicencePopulated || $isMedicarePopulated || $isPassportPopulated || $isProofOfAgeCardPopulated)
            <div class="row">
                <div class="col-12 mt-4">
                    <h3 class="mt-0 mb-0">ID Information</h3>
                </div>
            </div>
        @endif

        @if ($isDriversLicencePopulated)
            <div class="row">
                <div class="col-12 mt-2">
                    <h4 class="font-semibold mt-0 mb-0">Driver's Licence</h4>
                </div>
            </div>

            <div class="row">
                <div class="col-3 mt-1">
                    <div class="strong one-line">Licence Number</div>
                    <div class="one-line">{{ $driversLicenceNumber }}</div>
                </div>

                <div class="col-3 mt-1">
                    <div class="strong one-line">Expiry Date</div>
                    <div class="one-line">{{ $driversLicenceExpiryDate }}</div>
                </div>

                <div class="col-3 mt-1">
                    <div class="strong one-line">Issuing State</div>
                    <div class="one-line">{{ $driversLicenceIssuingState }}</div>
                </div>

                <div class="col-3 mt-1">
                    <div class="strong one-line">Card Number</div>
                    <div class="one-line">{{ $driversLicenceCardNumber }}</div>
                </div>
            </div>
        @endif

        @if ($isMedicarePopulated)
            <div class="row">
                <div class="col-12 mt-2">
                    <h4 class="font-semibold mt-0 mb-0">Medicare Card</h4>
                </div>
            </div>

            <div class="row">
                <div class="col-3 mt-1">
                    <div class="strong one-line">Medicare Number</div>
                    <div class="one-line">{{ $medicareNumber }}</div>
                </div>

                <div class="col-3 mt-1">
                    <div class="strong one-line">Position on Card</div>
                    <div class="one-line">{{ $medicarePositionOnCard }}</div>
                </div>

                <div class="col-3 mt-1">
                    <div class="strong one-line">Expiry Date</div>
                    <div class="one-line">{{ $medicareExpiryDate }}</div>
                </div>

                <div class="col-3 mt-1">
                    <div class="strong one-line">Colour of Card</div>
                    <div class="one-line">{{ $medicareColourOfCard }}</div>
                </div>
            </div>
        @endif

        @if ($isPassportPopulated)
            <div class="row">
                <div class="col-12 mt-2">
                    <h4 class="font-semibold mt-0 mb-0">Passport</h4>
                </div>
            </div>

            <div class="row">
                <div class="col-3 mt-1">
                    <div class="strong one-line">Passport Number</div>
                    <div class="one-line">{{ $passportNumber }}</div>
                </div>

                <div class="col-3 mt-1">
                    <div class="strong one-line">County of Issue</div>
                    <div class="one-line">{{ $passportCountryOfIssue }}</div>
                </div>

                <div class="col-3 mt-1">
                    <div class="strong one-line">Issue Date</div>
                    <div class="one-line">{{ $passportIssueDate }}</div>
                </div>

                <div class="col-3 mt-1">
                    <div class="strong one-line">Expiry Date</div>
                    <div class="one-line">{{ $passportExpiryDate }}</div>
                </div>
            </div>
        @endif

        @if ($isProofOfAgeCardPopulated)
            <div class="row">
                <div class="col-12 mt-2">
                    <h4 class="font-semibold mt-0 mb-0">Proof of Age Card</h4>
                </div>
            </div>

            <div class="row">
                <div class="col-3 mt-1">
                    <div class="strong one-line">Card Number</div>
                    <div class="one-line">{{ $proofOfAgeCardNumber }}</div>
                </div>

                <div class="col-9 mt-1">
                    <div class="strong one-line">Issuing State</div>
                    <div class="one-line">{{ $proofOfAgeCardIssuingState }}</div>
                </div>
            </div>
        @endif
    @endif

    @if ($creditInformation)
        <div class="row">
            <div class="col-12 mt-4">
                <h3 class="mt-0 mb-0">Credit Information</h3>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-3">
                <div class="strong one-line">Comprehensive Score</div>
                <div class="one-line">{{ $comprehensiveCreditScore }}</div>
            </div>

            <div class="col-3">
                <div class="strong one-line">One Score</div>
                <div class="one-line">{{ $oneScore }}</div>
            </div>

            <div class="col-3">
                <div class="strong one-line">Negative Data Score</div>
                <div class="one-line">{{ $negativeDataScore }}</div>
            </div>

            <div class="col-3">
                <div class="strong one-line">Veda 1.1 Score</div>
                <div class="one-line">{{ $vedaOneToOneScore }}</div>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-3">
                <div class="strong one-line">Credit Defaults</div>
                <div class="one-line">{{ $creditDefaults }}</div>
            </div>

            <div class="col-3">
                <div class="strong one-line">Previously Bankrupt</div>
                <div class="one-line">{{ $previouslyBankrupt }}</div>
            </div>

            <div class="col-3">
                <div class="strong one-line">Bankruptcy Declared Date</div>
                <div class="one-line">{{ $bankruptcyDeclaredDate }}</div>
            </div>

            <div class="col-3">
                <div class="strong one-line">Bankruptcy Discharged Date</div>
                <div class="one-line">{{ $bankruptcyDischargedDate }}</div>
            </div>
        </div>
    @endif

    @if ($addressHistory)
        <div class="row">
            <div class="col-12 mt-4">
                <h3 class="mt-0 mb-0">Address History</h3>
            </div>
        </div>

        <div class="row">
            <div class="col-12 mt-2">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Address</th>
                            <th>Dates</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($addresses as $address)
                            <tr>
                                <td>{{ $address->occupancy_situation ?? '-' }}</td>
                                <td>{{ $address->address?->fullAddress() ?? '-' }}</td>
                                <td>
                                    {{ $address->start_date?->format('d/m/Y') ?? 'Unknown' }}
                                    -
                                    {{ $address->isCurrent() ? 'Current' : ($address->end_date?->format('d/m/Y') ?? 'Unknown') }}
                                </td>
                            </tr>
                        @endforeach

                        @if (count($addresses) === 0)
                            <tr>
                                <td colspan="3" class="text-center">No Address History Added.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($incomes)
        <div class="mt-4">
            <x-applications.incomes :person="$person" />
        </div>
    @endif

    @if ($assetsAndLiabilities)
        <div class="mt-4 avoid-break">
            <h3 class="mt-0 mb-3">Assets &amp; Liabilities</h3>

            <x-applications.assets-and-liabilities :assets="$person->assets" :liabilities="$person->liabilities" />
        </div>
    @endif

    @if ($generalExpenses)
        <div class="mt-4 avoid-break">
            <h3 class="mt-0 mb-3">Monthly Household Living Expenses</h3>

            <x-applications.expenses :person="$person" />
        </div>
    @endif
</div>
<!-- END person-details -->
