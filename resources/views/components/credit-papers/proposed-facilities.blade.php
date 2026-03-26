<section id="toc-proposed-facilities" class="proposed-facilities avoid-break">
    <div class="section-header">
        <p>Lending</p>
        <h1 class="mb-2">Proposed Scenario</h1>
    </div>

    <div class="mb-5">
        <h2 class="mb-0">{{ $scenario->name }}</h2>
        {!! $scenario->description !!}
    </div>

    @if($shouldShowEntitySummary)
        <p class="h1">Borrowing Entities</p>

        <table class="table table-sm">
            <tr>
                <th style="width: 25px">Business</th>
                <th style="width: 15%" class="text-right">Existing Position</th>
                <th style="width: 20%" class="text-right">Existing Monthly Repayment</th>
                <th style="width: 15%" class="text-right">Proposed Position</th>
                <th style="width: 20%" class="text-right">Proposed Monthly Repayment</th>
                <th style="width: 5%" class="text-right">Facilities</th>
            </tr>

            @if($scenario->commercialScenarioEntities->isEmpty())
                <tr>
                    <td colspan="6" class="text-muted">No borrowing entities</td>
                </tr>
            @else
                @foreach($scenario->commercialScenarioEntities as $entity)
                    <tr>
                        <td>{{ $entity->entity->name }}</td>
                        <td class="text-right">{{ $entity->existingAmountFinanced->toDollars() }}</td>
                        <td class="text-right">{{ $entity->existingMonthlyRepayment->toDollars() }}</td>
                        <td class="text-right">{{ $entity->proposedAmountFinanced->toDollars() }}</td>
                        <td class="text-right">{{ $entity->proposedMonthlyRepayment->toDollars() }}</td>
                        <td class="text-right">{{ $entity->commercialScenarioFacilities->count() }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td><strong>Total</strong></td>
                    <td class="text-right"><strong>{{ $totalExistingAmountFinanced?->toDollars() }}</strong></td>
                    <td class="text-right"><strong>{{ $totalExistingMonthlyRepayment?->toDollars() }}</strong></td>
                    <td class="text-right"><strong>{{ $totalProposedAmountFinanced?->toDollars() }}</strong></td>
                    <td class="text-right"><strong>{{ $totalProposedMonthlyRepayment?->toDollars() }}</strong></td>
                    <td class="text-right"><strong>{{ $totalFacilityCount }}</strong></td>
                </tr>
            @endif
        </table><!-- /.table -->
    @endif

    @if($shouldShowSourceAndUseOfFunds)
        <p class="h2">Source and Use of Additional Funds</p>

        <table class="table table-sm mb-5">
            <tr>
                <th style="width: 29%">Business</th>
                <th style="width: 22%">Product Type</th>
                <th style="width: 17%">Lender</th>
                <th style="width: 16%" class="text-right">Additional Funds</th>
                <th style="width: 16%" class="text-right">Amount Financed</th>
            </tr>

            @if($sourceAndUseOfFunds->isEmpty())
                <tr>
                    <td colspan="4" class="text-muted">No additional funds</td>
                </tr>
            @else
                @foreach($sourceAndUseOfFunds as $facility)
                    <tr>
                        <td>{{ $facility->key }}. {{ $facility->commercialScenarioEntity->entity->display_name ?? '' }}<br><span class="small text-muted">{{ $facility->use_of_funds ?: '-' }}</span></td>
                        <td>{{ $facility->proposed_product}}</td>
                        <td>{{ $facility->lender}}</td>
                        <td class="text-right">{{ $facility->additional_funds->toDollars() }}</td>
                        <td class="text-right">{{ $facility->amount_financed->toDollars() }}</td>
                    </tr>
                @endforeach

                <tr>
                    <td><strong>Total</strong></td>
                    <td></td>
                    <td></td>
                    <td class="text-right"><strong>{{ $sourceAndUseOfFundsTotal->toDollars() }}</strong></td>
                    <td class="text-right"><strong>{{ $sourceAndUseOfFundsAmountFinancedTotal->toDollars() }}</strong></td>
                </tr>
            @endif
        </table><!-- /.table -->
    @endif

    @if ($displayServicing)
        <p class="h2 new-page">Debt Servicing Ratios</p>

        <p class="h3">Existing Servicing Ratios</p>

        <table class="table">
            <tr>
                <th>&nbsp;</th>

                @foreach ($debtServicingRatios->years as $year)
                    <th class="text-right" style="width: 100px">{{ $year->year }}</th>
                @endforeach
            </tr>
            <tr>
                <td>Debt to EBITDA</td>

                @foreach ($debtServicingRatios->years as $year)
                    <td class="text-right" style="width: 100px">{{ $year->existingServicingRatio->debtToEbitda }}</td>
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

        <p class="h3">Debt Servicing Exercise</p>

        <table class="table">
            @foreach($scorecards as $scenarioScorecard)
                @php
                    // We need yearly data for only this business or person.
                    $availableServicing = $debtServicingRatios
                        ->years
                        ->toCollection()
                        ->map(fn ($year) => [
                            'year' => $year->year,
                            'name' => $year->availableServicings->first(fn ($servicing) => $servicing->id === $scenarioScorecard->input->businessId)->name,
                            'data' => $year->availableServicings->first(fn ($servicing) => $servicing->id === $scenarioScorecard->input->businessId)
                        ])
                        ->sortByDesc('year')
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
                    <td>Amortisation</td>

                    @foreach ($availableServicing as $year)
                        <td class="text-right" style="width: 100px">{{ ($year['data'])->amortisation->toDollars() }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Interest</td>

                    @foreach ($availableServicing as $year)
                        <td class="text-right" style="width: 100px">{{ ($year['data'])->interest->toDollars() }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Total Income/Expense Adjustments</td>

                    @foreach ($availableServicing as $year)
                        <td class="text-right" style="width: 100px">{{ ($year['data'])->totalIncomeExpenseAdjustments->toDollars() }}</td>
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

                @foreach($commitment->repayments as $repayment)
                    <tr>
                        <td>{{$repayment->proposedProduct?->value ?: '-' }}</td>

                        @foreach ($debtServicingRatios->years as $year)
                            <td class="text-right">{{$repayment->proposedAnnualRepayment->toDollars() }}</td>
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
                <td>Debt to EBITDA</td>

                @foreach ($debtServicingRatios->years as $year)
                    <td class="text-right">{{ $year->proposedServicingRatio->debtToEbitda }}</td>
                @endforeach
            </tr>
            <tr>
                <td>Debt Service Cover ("DSC")</td>

                @foreach ($debtServicingRatios->years as $year)
                    <td class="text-right">{{ $year->proposedServicingRatio->debtServiceCover }}</td>
                @endforeach
            </tr>
            <tr>
                <td>Interest Cover ("ICR")</td>

                @foreach ($debtServicingRatios->years as $year)
                    <td class="text-right">{{ $year->proposedServicingRatio->interestCover }}</td>
                @endforeach
            </tr>
        </table>
    @endif

    @if ($displayCommentary)
        <p class="h2">Commentary</p>

        @if ($scenario->security_comments)
            <div class="mb-5 avoid-break">
                <p class="h3">Security Comments</p>

                {!! $scenario->security_comments !!}
            </div>
        @endif

        @if ($scenario->proposed_credit_conditions)
            <div class="mb-5 avoid-break">
                <p class="h3">Credit Conditions Proposed</p>

                {!! $scenario->proposed_credit_conditions !!}
            </div>
        @endif

        @if ($scenario->proposed_pricing)
            <div class="mb-5 avoid-break">
                <p class="h3">Pricing Proposed</p>

                {!! $scenario->proposed_pricing !!}
            </div>
        @endif

        @if ($scenario->recommendations)
            <div class="mb-5 avoid-break">
                <p class="h3">Recommendation</p>

                {!! $scenario->recommendations !!}
            </div>
        @endif
    @endif

    @if($shouldShowFacilityDetailedBreakdown)
        <h2 class="new-page">Facilities Detailed Breakdown</h2>

        @foreach($facilities as $facility)
            <p class="h3 mb-0">{{ $facility->key }}. {{ $facility->businessName }}</p>
            <p class="h4 text-muted">{{ $facility->type }}</p>

            <div class="row">
                <div class="col-6">
                    <table class="table table-sm">
                        <thead>
                        <tr>
                            <th style="width: 30%"></th>
                            <th style="width: 35%"><strong>Existing</strong></th>
                            <th style="width: 35%"><strong>Proposed</strong></th>
                        </tr>
                        </thead>

                        <tbody>
                        <tr>
                            <td><strong>Lender</strong></td>
                            <td>{{ $facility->existingLender }}</td>
                            <td>{{ $facility->proposedLender }}</td>
                        </tr>
                        <tr>
                            <td><strong>Product Type</strong></td>
                            <td>{{ $facility->existingProductType }}</td>
                            <td>{{ $facility->proposedProductType }}</td>
                        </tr>
                        <tr>
                            <td><strong>Term</strong></td>
                            <td>{{ $facility->existingTerm }}</td>
                            <td>{{ $facility->proposedTerm }}</td>
                        </tr>
                        <tr>
                            <td><strong>Repayment Type</strong></td>
                            <td>{{ $facility->existingRepaymentType }}</td>
                            <td>{{ $facility->proposedRepaymentType }}</td>
                        </tr>
                        <tr>
                            <td><strong>Loan Reference</strong></td>
                            <td>{{ $facility->existingLoanReference }}</td>
                            <td></td>
                        </tr>
                        </tbody>
                    </table><!-- /.table -->
                </div>

                <div class="col-6">
                    <table class="table table-sm">
                        <thead>
                        <tr>
                            <th style="width: 45%"></th>
                            <th class="text-right" style="width: 27.5%"><strong>Existing</strong></th>
                            <th class="text-right" style="width: 27.5%"><strong>Proposed</strong></th>
                        </tr>
                        </thead>

                        <tbody>
                        <tr>
                            <td><strong>Interest Rate</strong></td>
                            <td class="text-right" >{{ $facility->existingInterestRate }}</td>
                            <td class="text-right" >{{ $facility->proposedInterestRate }}</td>
                        </tr>
                        <tr>
                            <td><strong>Buffer</strong></td>
                            <td class="text-right" >{{ $facility->existingBuffer }}</td>
                            <td class="text-right" >{{ $facility->proposedBuffer }}</td>
                        </tr>
                        <tr>
                            <td><strong>Amount Financed</strong></td>
                            <td class="text-right" >{{ $facility->existingAmountFinanced }}</td>
                            <td class="text-right" >{{ $facility->proposedAmountFinanced }}</td>
                        </tr>
                        <tr>
                            <td><strong>Monthly Repayment</strong></td>
                            <td class="text-right" >{{ $facility->existingMonthlyRepayment }}</td>
                            <td class="text-right" >{{ $facility->proposedMonthlyRepayment}}</td>
                        </tr>
                        <tr>
                            <td><strong>Monthly Repayment (Buffer)</strong></td>
                            <td class="text-right" >{{ $facility->existingRepaymentBuffer }}</td>
                            <td class="text-right" >{{ $facility->proposedRepaymentBuffer }}</td>
                        </tr>
                        </tbody>
                    </table><!-- /.table -->
                </div>
            </div>

            @if($facility->securities->isNotEmpty())
                <p class="h4 text-muted">Securities</p>

                <table class="table table-sm">
                    <thead>
                    <tr>
                        <th style="width: 30%">Description</th>
                        <th style="width: 30%">Owner</th>
                        <th style="width: 40%">Comments</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($facility->securities as $security)
                        <tr>
                            <td>{{ $security->key }}. {{ $security->description }}</td>
                            <td>{{ $security->owner }}</td>
                            <td>{{ $security->comments }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table><!-- /.table -->
            @endif

            <br/>
        @endforeach
    @endif
</section>
