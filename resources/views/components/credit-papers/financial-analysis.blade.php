<section class="financial-analysis">
    @if($showFinancialAnalysis)
        <p class="h2">Financial Analysis</p>

        <p class="notice-annualised-data mb-3">
            <i class="annualised-lg"></i>
            Please note: Where this icon is shown the data for the reporting period has been annualised.
        </p>
    @endif

    @if($shouldShowProfitability)
        <div class="mb-4">
            <p class="h3">Profitability</p>

            <table class="table">
                <tr>
                    <th>&nbsp;</th>

                    @foreach($periods as $period)
                        <th class="text-right" style="width: 100px">
                            @if ($period->isAnnualised())
                                <i class="annualised"></i>
                            @endif

                            {{ $period->year }}
                        </th>
                    @endforeach
                </tr>
                <tr>
                    <td class="strong" colspan="5">Profitability Ratios</td>
                </tr>
                <tr>
                    <td>Revenue Growth %</td>

                    @foreach($profitabilities as $profitability)
                        <td class="text-right">{{ $profitability->revenueGrowth? "$profitability->revenueGrowth%" : '' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Gross Profit Margin %</td>

                    @foreach($profitabilities as $profitability)
                        <td class="text-right">{{ "$profitability->grossProfitMarginPercentage%" }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Net Profit Margin %</td>

                    @foreach($profitabilities as $profitability)
                        <td class="text-right">{{ "$profitability->netProfitMarginPercentage%" }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Return on Total Assets %</td>

                    @foreach($profitabilities as $profitability)
                        <td class="text-right">{{ $profitability->returnOnAssets ? "$profitability->returnOnAssets%" : '' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Return on Total Equity %</td>

                    @foreach($profitabilities as $profitability)
                        <td class="text-right">{{ $profitability->returnOnEquity ? "$profitability->returnOnEquity%" : '' }}</td>
                    @endforeach
                </tr>
            </table>

            <div class="row">
                @if ($analysis->hasProfitabilityChartRevenueGrowthPercentage())
                    <div class="col-6 mb-3 avoid-break">
                        <p class="h4">Revenue Growth</p>

                        <x-credit-papers.chart
                            :data="$profitabilities->map->revenueGrowth->filter()"
                            :labels="$filteredYears"
                            :formatAsPercentage="true"
                        />
                    </div>
                @endif

                @if ($analysis->hasProfitabilityChartGrossProfitMarginPercentage())
                    <div class="col-6 mb-3 avoid-break">
                        <p class="h4">Gross Profit Margin</p>

                        <x-credit-papers.chart
                            :data="$profitabilities->map->grossProfitMarginPercentage"
                            :labels="$profitabilities->map->year"
                            :formatAsPercentage="true"
                        />
                    </div>
                @endif

                @if ($analysis->hasProfitabilityChartNetProfitMarginPercentage())
                    <div class="col-6 mb-3 avoid-break">
                        <p class="h4">Net Profit Margin</p>

                        <x-credit-papers.chart
                            :data="$profitabilities->map->netProfitMarginPercentage"
                            :labels="$profitabilities->map->year"
                            :formatAsPercentage="true"
                        />
                    </div>
                @endif

                @if ($analysis->hasProfitabilityChartEbitda())
                    <div class="col-6 mb-3 avoid-break">
                        <p class="h4">EBITDA</p>

                        <x-credit-papers.chart
                            :data="$profitabilities->map->ebitda->map->toFloat()"
                            :labels="$profitabilities->map->year"
                        />
                    </div>
                @endif

                @if ($analysis->hasProfitabilityChartReturnOnTotalAssetsPercentage())
                    <div class="col-6 mb-3 avoid-break">
                        <p class="h4">Return on Total Assets</p>

                        <x-credit-papers.chart
                            :data="$profitabilities->map->returnOnAssets->filter()"
                            :labels="$filteredYears"
                            :formatAsPercentage="true"
                        />
                    </div>
                @endif

                @if ($analysis->hasProfitabilityChartReturnOnTotalEquity())
                    <div class="col-6 mb-3 avoid-break">
                        <p class="h4">Return on Total Equity</p>

                        <x-credit-papers.chart
                            :data="$profitabilities->map->returnOnEquity->filter()"
                            :labels="$filteredYears"
                            :formatAsPercentage="true"
                        />
                    </div>
                @endif
            </div><!-- /.row -->

            <div>{!! $analysis->profitability_comments !!}</div>
        </div><!-- /.mb-4 -->
    @endif

    @if($shouldShowCashFlow)
        <div class="mb-4">
            <p class="h3">Cash Flow</p>

            <table class="table">
                <tr>
                    <th>&nbsp;</th>

                    @foreach($periods as $period)
                        <th class="text-right" style="width: 100px">
                            @if ($period->isAnnualised())
                                <i class="annualised"></i>
                            @endif

                            {{ $period->year }}
                        </th>
                    @endforeach
                </tr>
                <tr>
                    <td class="strong" colspan="5">Efficiency &amp; Cash Ratios</td>
                </tr>
                <tr>
                    <td>Receivable Days</td>

                    @foreach($cashRatios as $cashRatio)
                        <td class="text-right">{{ $cashRatio->receivableDays }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Inventory Days</td>

                    @foreach($cashRatios as $cashRatio)
                        <td class="text-right">{{ $cashRatio->inventoryDays }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Payables Days</td>

                    @foreach($cashRatios as $cashRatio)
                        <td class="text-right">{{ $cashRatio->payablesDays }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Working Capital Days</td>

                    @foreach($cashRatios as $cashRatio)
                        <td class="text-right">{{ $cashRatio->workingCapitalDays }}</td>
                    @endforeach
                </tr>
            </table><!-- /.table -->

            <div class="row">
                @if ($analysis->hasCashFlowChartReceivableDays())
                    <div class="col-6 mb-3 avoid-break">
                        <p class="h4">Receivable Days</p>

                        <x-credit-papers.chart
                            :data="$cashRatios->map->receivableDays"
                            :labels="$profitabilities->map->year"
                        />
                    </div>
                @endif

                @if ($analysis->hasCashFlowChartInventoryDays())
                    <div class="col-6 mb-3 avoid-break">
                        <p class="h4">Inventory Days</p>

                        <x-credit-papers.chart
                            :data="$cashRatios->map->inventoryDays"
                            :labels="$profitabilities->map->year"
                        />
                    </div>
                @endif

                @if ($analysis->hasCashFlowChartPayablesDays())
                    <div class="col-6 mb-3 avoid-break">
                        <p class="h4">Payables Days</p>

                        <x-credit-papers.chart
                            :data="$cashRatios->map->payablesDays"
                            :labels="$profitabilities->map->year"
                        />
                    </div>
                @endif

                @if ($analysis->hasCashFlowChartWorkingCapitalDays())
                    <div class="col-6 mb-3 avoid-break">
                        <p class="h4">Working Capital Days</p>

                        <x-credit-papers.chart
                            :data="$cashRatios->map->workingCapitalDays"
                            :labels="$profitabilities->map->year"
                        />
                    </div>
                @endif
            </div><!-- /.row -->

            <table class="table">
                <tr>
                    <th>&nbsp;</th>

                    @foreach($periods as $period)
                        <th class="text-right" style="width: 100px">
                            @if ($period->isAnnualised())
                                <i class="annualised"></i>
                            @endif

                            {{ $period->year }}
                        </th>
                    @endforeach
                </tr>
                <tr>
                    <td class="strong" colspan="5">Profit to Cash Flow Comparison</td>
                </tr>
                <tr>
                    <td>Cash Received from Customers</td>

                    @foreach($cashFlows as $cashFlow)
                        <td class="text-right">{{ $cashFlow->cashReceivedFromCustomers?->toDollars() }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Cash Paid to Suppliers</td>

                    @foreach($cashFlows as $cashFlow)
                        <td class="text-right">{{ $cashFlow->cashPaidToSuppliers?->toDollars() }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Gross Cash Margin</td>

                    @foreach($cashFlows as $cashFlow)
                        <td class="text-right">{{ $cashFlow->grossCashMargin?->toDollars() }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Net Cash Profit</td>

                    @foreach($cashFlows as $cashFlow)
                        <td class="text-right">{{ $cashFlow->netCashProfit?->toDollars() }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td class="strong">Difference Between EBITDA &amp; Profit</td>

                    @foreach($cashFlows as $cashFlow)
                        <td class="strong text-right">{{ $cashFlow->differenceBetweenEbitdaAndProfit?->toDollars() }}</td>
                    @endforeach
                </tr>
            </table>

            {!! $analysis->cash_flow_comments !!}
        </div><!-- /.mb-4 -->
    @endif

    @if($shouldShowFundingAndDebtServicing)
        <div class="mb-4">
            <p class="h3">Funding &amp; Debt Servicing</p>

            <table class="table">
                <tr>
                    <th>&nbsp;</th>

                    @foreach($periods as $period)
                        <th class="text-right" style="width: 100px">
                            @if ($period->isAnnualised())
                                <i class="annualised"></i>
                            @endif

                            {{ $period->year }}
                        </th>
                    @endforeach
                </tr>
                <tr>
                    <td class="strong" colspan="5">Existing Servicing Ratios</td>
                </tr>
                <tr>
                    <td>Debt to Assets</td>

                    @foreach($servicingRatios as $servicingRatio)
                        <td class="text-right">{{ $servicingRatio->debtToAssets }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Debt to Equity</td>

                    @foreach($servicingRatios as $servicingRatio)
                        <td class="text-right">{{ $servicingRatio->debtToEquity }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Debt to EBITDA</td>

                    @foreach($servicingRatios as $servicingRatio)
                        <td class="text-right">{{ $servicingRatio->debtToEbitda }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Interest Cover ("ICR")</td>

                    @foreach($servicingRatios as $servicingRatio)
                        <td class="text-right">{{ $servicingRatio->interestCover }}</td>
                    @endforeach
                </tr>
            </table>

            <div class="row">
                @if ($analysis->hasFundingAndServicingChartDebtToAssets())
                    <div class="col-6 mb-3 avoid-break">
                        <p class="h4">Debt To Assets</p>

                        <x-credit-papers.chart
                            :data="$servicingRatios->map->debtToAssets"
                            :labels="$servicingRatios->map->year"
                        />
                    </div>
                @endif

                @if ($analysis->hasFundingAndServicingChartDebtToEquity())
                    <div class="col-6 mb-3 avoid-break">
                        <p class="h4">Debt To Equity</p>

                        <x-credit-papers.chart
                            :data="$servicingRatios->map->debtToEquity"
                            :labels="$servicingRatios->map->year"
                        />
                    </div>
                @endif

                @if ($analysis->hasFundingAndServicingChartDebtToEbitda())
                    <div class="col-6 mb-3 avoid-break">
                        <p class="h4">Debt To EBITDA</p>

                        <x-credit-papers.chart
                            :data="$servicingRatios->map->debtToEbitda"
                            :labels="$servicingRatios->map->year"
                        />
                    </div>
                @endif

                @if ($analysis->hasFundingAndServicingChartInterestCover())
                    <div class="col-6 mb-3 avoid-break">
                        <p class="h4">Interest Cover</p>

                        <x-credit-papers.chart
                            :data="$servicingRatios->map->interestCover"
                            :labels="$servicingRatios->map->year"
                        />
                    </div>
                @endif
            </div><!-- /.row -->

            {!! $analysis->funding_and_servicing_comments !!}
        </div><!-- /.mb-4 -->
    @endif

    @if($shouldShowBusinessValue)
        <div class="mb-4">
            <p class="h3">Business Value</p>

            <table class="table">
                <tr>
                    <th>&nbsp;</th>

                    @foreach($periods as $period)
                        <th class="text-right" style="width: 100px">
                            @if ($period->isAnnualised())
                                <i class="annualised"></i>
                            @endif

                            {{ $period->year }}
                        </th>
                    @endforeach
                </tr>
                <tr>
                    <td class="strong" colspan="5">Business Valuation</td>
                </tr>
                <tr>
                    <td>EBITDA</td>

                    @foreach($businessValues as $businessValue)
                        <td class="text-right">{{ $businessValue->ebitda->toDollars() }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>EBITDA Multiplier</td>

                    @foreach($businessValues as $businessValue)
                        <td class="text-right">{{ $businessValue->ebitdaMultiplier }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Indicative Valuation</td>

                    @foreach($businessValues as $businessValue)
                        <td class="text-right">{{ $businessValue->indicativeValuation->toDollars() }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>Indicative Valuation - Ave. EBITDA</td>
                    @foreach($businessValues as $businessValue)
                        @if ($loop->last)
                            <td class="text-right">{{ $data->businessValue->indicativeValuationAveEbitda->toDollars() }}</td>
                        @else
                            <td></td>
                        @endif
                    @endforeach
                </tr>
            </table>

            {!! $analysis->business_value !!}
        </div><!-- /.div -->
    @endif

    @if ($shouldShowIndustryAnalysis && $analysis->industry_analysis)
        <p class="h3">Industry Analysis</p>

        {!! $analysis->industry_analysis !!}
    @endif

    @if ($shouldShowObservations && $analysis->observations)
        <p class="h3">Observations</p>

        {!! $analysis->observations !!}
    @endif
</section><!-- /.financial-analysis -->
