<section id="toc-proposed-facilities" class="proposed-facilities avoid-break">
    <div class="section-header">
        <p>Lending</p>
        <h1>Proposed Facilities</h1>
    </div>

    {!! $scenario->description !!}

    @foreach($scenario->commercialScenarioEntities as $entity)
        <p class="h2">{{ $entity->business->name }}</p>

        <table class="table table-sm">
            <tr>
                <th style="width: 6%">Facility</th>
                <th style="width: 13%">Product</th>
                <th style="width: 13%">Lender</th>
                <th style="width: 14%" class="text-right">Existing Loan</th>
                <th style="width: 14%" class="text-right">Existing Repayment</th>
                <th style="width: 14%" class="text-right">Proposed Loan</th>
                <th style="width: 14%" class="text-right">Proposed Repayment</th>
                <th style="width: 12%">Secured By</th>
            </tr>

            @foreach($entity->facilities as $facility)
                <tr>
                    <td>{{ $facility->key }}</td>
                    <td>{{ $facility->product->value }}</td>
                    <td>{{ $facility->lender }}</td>
                    <td class="text-right">{{ $facility->existingLoan?->toDollars() ?: '-' }}</td>
                    <td class="text-right">{{ $facility->existingRepayment?->toDollars() ?: '-' }}</td>
                    <td class="text-right">{{ $facility->proposedLoan?->toDollars() ?: '-' }}</td>
                    <td class="text-right">{{ $facility->proposedRepayment?->toDollars() ?: '-' }}</td>
                    <td>{{ collect($facility->securedBy)->join(', ') }}</td>
                </tr>
            @endforeach
        </table><!-- /.table -->

        <p class="h3">Securities</p>

        <table class="table">
            @foreach($entity->securities as $security)
                <tr>
                    <td>{{ $security->key }}</td>
                    <td>{{ $security->description }}</td>
                </tr>
            @endforeach
        </table>
    @endforeach

    @if ($displayServicing)
        <p class="h2">Debt Servicing Exercise</p>

        <p class="h3">Existing Servicing Ratios</p>

        <table class="table">
            <tr>
                <th>&nbsp;</th>

                @foreach ($debtServicingRatios->years as $year)
                    <th class="text-right" style="width: 100px">{{ $year->year }}</th>
                @endforeach
            </tr>
            <tr>
                <td>Debt to EBITDAO</td>

                @foreach ($debtServicingRatios->years as $year)
                    <td class="text-right" style="width: 100px">{{ $year->existingServicingRatio->debtToEbitdao }}</td>
                @endforeach
            </tr>
            <tr>
                <td>Debt Service Cover ("DSC")</td>

                @foreach ($debtServicingRatios->years as $year)
                    <td class="text-right" style="width: 100px">{{ $year->existingServicingRatio->debtServiceCover }}</td>
                @endforeach
            </tr>
            <tr>
                <td>Interest Cover ("ICR")</td>

                @foreach ($debtServicingRatios->years as $year)
                    <td class="text-right" style="width: 100px">{{ $year->existingServicingRatio->interestCover }}</td>
                @endforeach
            </tr>
        </table>

        <p class="h3">Available Servicings</p>

        <table class="table">
            @foreach($scorecards as $scenarioScorecard)
                @php
                    // We need yearly data for only this business.
                    $availableServicing = $debtServicingRatios
                        ->years
                        ->toCollection()
                        ->map(fn ($year) => [
                            'year' => $year->year,
                            'name' => $year->availableServicings->first(fn ($servicing) => $servicing->id === $scenarioScorecard->input->businessId)->name,
                            'data' => $year->availableServicings->first(fn ($servicing) => $servicing->id === $scenarioScorecard->input->businessId)
                        ])
                        ->sortBy('year')
                        ->values();
                @endphp

                <tr>
                    <th>{{ $scenarioScorecard->input->businessName }}</th>

                    @foreach ($debtServicingRatios->years as $year)
                        <th class="text-right" style="width: 100px">{{ $year->year }}</th>
                    @endforeach
                </tr>
                <tr>
                    <td>Net Profit Before Tax</td>

                    @foreach ($availableServicing as $year)
                        <td class="text-right" style="width: 100px">{{ ($year['data'])->netProfitBeforeTax->toDollars() }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Depreciation</td>

                    @foreach ($availableServicing as $year)
                        <td class="text-right" style="width: 100px">{{ ($year['data'])->depreciation->toDollars() }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Interest</td>

                    @foreach ($availableServicing as $year)
                        <td class="text-right" style="width: 100px">{{ ($year['data'])->interest->toDollars() }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Owner's Salary Adjustment</td>

                    @foreach ($availableServicing as $year)
                        <td class="text-right" style="width: 100px">{{ ($year['data'])->ownersSalaryAdjustments->toDollars() }}</td>
                    @endforeach
                </tr>
            @endforeach
            <tr>
                <td>Total Available for Servicing</td>

                @foreach ($debtServicingRatios->years as $year)
                    <td class="text-right">{{ $year->totalAvailableForServicing->toDollars() }}</td>
                @endforeach
            </tr>
        </table>

        <p class="h3">Less Commitments</p>

        <table class="table">
            @foreach($debtServicingRatios->proposedCommitments as $commitment)
                <tr>
                    <th>{{ $commitment->name }}</th>

                    @foreach ($debtServicingRatios->years as $year)
                        <th class="text-right" style="width: 100px">{{ $year->year }}</th>
                    @endforeach
                </tr>

                @foreach($commitment->facilities as $facility)
                    <tr>
                        <td>{{ $facility->product->value }}</td>

                        @foreach ($debtServicingRatios->years as $year)
                            {{-- This data is persisted in months. We multiply by 12 as we need it yearly --}}
                            <td class="text-right">{{ $facility->proposedRepayment->multipliedBy(12)->toDollars() }}</td>
                        @endforeach
                    </tr>
                @endforeach
            @endforeach

            <tr>
                <td class="strong">Total Commitments</td>

                @foreach ($debtServicingRatios->years as $year)
                    <td class="text-right">{{ $year->totalCommitments->toDollars() }}</td>
                @endforeach
            </tr>

            <tr>
                <td>Surplus/(Deficit)</td>

                @foreach ($debtServicingRatios->years as $year)
                    <td class="text-right">{{ $year->surplusOrDeficit->toDollars() }}</td>
                @endforeach
            </tr>
        </table>

        <p class="h3">Proposed Servicing Ratios</p>

        <table class="table">
            <tr>
                <th>&nbsp;</th>

                @foreach ($debtServicingRatios->years as $year)
                    <th class="text-right" style="width: 100px">{{ $year->year }}</th>
                @endforeach
            </tr>
            <tr>
                <td>Debt to EBITDAO</td>

                @foreach ($debtServicingRatios->years as $year)
                    <td class="text-right">{{ $year->proposedServicingRatio->debtToEbitdao }}</td>
                @endforeach
            </tr>
            <tr>
                <td>Debt Service Cover ("DSC")</td>

                @foreach ($debtServicingRatios->years as $year)
                    <td class="text-right">{{ $year->proposedServicingRatio->debtServiceCover }}</td>
                @endforeach
            </tr>
        </table>
    @endif

    @if ($displayCommentary)
        <p class="h2">Commentary</p>

        @if ($scenario->security_comments)
            <div class="mb-4 avoid-break">
                <p class="h3">Security Comments</p>

                {!! $scenario->security_comments !!}
            </div>
        @endif

        @if ($scenario->proposed_credit_conditions)
            <div class="mb-4 avoid-break">
                <p class="h3">Credit Conditions Proposed</p>

                {!! $scenario->proposed_credit_conditions !!}
            </div>
        @endif

        @if ($scenario->proposed_pricing)
            <div class="mb-4 avoid-break">
                <p class="h3">Pricing Proposed</p>

                {!! $scenario->proposed_pricing !!}
            </div>
        @endif

        @if ($scenario->recommendations)
            <div class="mb-4 avoid-break">
                <p class="h3">Recommendation</p>

                {!! $scenario->recommendations !!}
            </div>
        @endif
    @endif
</section><!-- /.proposed-facilities -->
