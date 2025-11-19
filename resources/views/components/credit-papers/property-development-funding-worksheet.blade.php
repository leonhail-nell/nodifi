<section id="toc-calculator-{{ $calculatorId }}" class="property-development-funding-worksheet" style="margin-bottom: 2rem;">
    <div class="section-header no-page-break section-header-tool">
        @if ($logoPath)
            <img style="width: 165px; height: 80px; object-fit: contain; object-position: left center; display: block;" src="@inlinedImage($logoPath)" />
        @endif
        <h1>Property Development Funding Worksheet</h1>
        <p>{{ $calculatorName }}</p>
    </div>

    @if ($input->address)
        <p class="strong">{{ $input->address }}</p>
    @endif

    @if ($input->description)
        <p>{{ $input->description }}</p>
    @endif

    <p class="h3">Properties</p>

    <table class="table">
        <thead>
            <tr>
                <th>Type</th>
                <th class="text-right" style="width: 60px;">Qty</th>
                <th class="text-right" style="width: 100px;">Value</th>
                <th class="text-right" style="width: 140px;">Gross Realisable Value</th>
            </tr>
        </thead>
        <tbody>
            
            @foreach ($filteredProperties as $property)
                <tr>
                    <td>{{ $property?->typeOfProperty ?: '-' }}</td>
                    <td class="text-right">{{ $property?->units ?: '-' }}</td>
                    <td class="text-right">{{ $property?->unitValue ? $property->unitValue->toDollars() : '-' }}</td>
                    <td class="text-right">{{
                        $output
                            ->propertyTotal
                            ->grossValues
                            ->toCollection()
                            ->firstWhere('index', $property->index)
                            ?->grossValue
                            ->toDollars() ?: '-'
                    }}</td>
                </tr>
            @endforeach
            <tr>
                <td class="strong">Total</td>
                <td class="strong text-right">{{ $output->propertyTotal->totalProperties }}</td>
                <td class="strong text-right">&nbsp;</td>
                <td class="strong text-right">{{ $output->propertyTotal->grossRealisableValue->toDollars() }}</td>
            </tr>
        </tbody>
    </table><!-- /.table -->

    <p class="h3">Development Costs</p>

    <table class="table avoid-break">
        <thead>
            <tr>
                <th>Type</th>
                <th class="text-right" style="width: 120px;">Total Cost (ex GST)</th>
                <th class="text-right" style="width: 100px;">Contribution</th>
                <th class="text-right" style="width: 100px;">Bank Funding</th>
                <th class="text-right" style="width: 100px;">Per Lot/Unit</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Land Valuation</td>
                <td class="text-right">{{ $input->developmentCosts->acquisition->landValuation->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->acquisition->landValuation->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->landValuation->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->landValuation->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Acquisition costs</td>
                <td class="text-right">{{ $input->developmentCosts->acquisition->acquisitionCosts->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->acquisition->acquisitionCosts->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->acquisitionCosts->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->acquisitionCosts->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Development approval costs</td>
                <td class="text-right">{{ $input->developmentCosts->acquisition->approvalCosts->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->acquisition->approvalCosts->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->approvalCosts->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->approvalCosts->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Other</td>
                <td class="text-right">{{ $input->developmentCosts->acquisition->otherCosts->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->acquisition->otherCosts->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->otherCosts->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->otherCosts->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td class="strong">Acquisition subtotal</td>
                <td class="strong text-right">{{ $output->developmentCostsTotal->acquisitionSubtotal->totalCost->toDollars() }}</td>
                <td class="strong text-right">{{ $output->developmentCostsTotal->acquisitionSubtotal->contributions->toDollars() }}</td>
                <td class="strong text-right">{{ $output->developmentCostsTotal->acquisitionSubtotal->bankFunding->toDollars() }}</td>
                <td class="strong text-right">{{ $output->developmentCostsTotal->acquisitionSubtotal->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Construction costs</td>
                <td class="text-right">{{ $input->developmentCosts->development->constructionCosts->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->development->constructionCosts->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->constructionCosts->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->constructionCosts->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Contingency</td>
                <td class="text-right">{{ $input->developmentCosts->development->contingency->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->development->contingency->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->contingency->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->contingency->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Council fees</td>
                <td class="text-right">{{ $input->developmentCosts->development->councilFees->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->development->councilFees->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->councilFees->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->councilFees->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Statutory costs</td>
                <td class="text-right">{{ $input->developmentCosts->development->statutoryCosts->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->development->statutoryCosts->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->statutoryCosts->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->statutoryCosts->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Consultants (QS &amp; Valuation)</td>
                <td class="text-right">{{ $input->developmentCosts->development->consultants->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->development->consultants->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->consultants->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->consultants->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Strata costs</td>
                <td class="text-right">{{ $input->developmentCosts->development->strataCosts->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->development->strataCosts->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->strataCosts->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->strataCosts->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Management fees</td>
                <td class="text-right">{{ $input->developmentCosts->development->managementFees->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->development->managementFees->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->managementFees->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->managementFees->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Marketing</td>
                <td class="text-right">{{ $input->developmentCosts->development->marketing->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->development->marketing->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->marketing->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->marketing->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Selling costs</td>
                <td class="text-right">{{ $input->developmentCosts->development->sellingCosts->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->development->sellingCosts->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->sellingCosts->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->sellingCosts->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Financing costs</td>
                <td class="text-right">{{ $input->developmentCosts->development->financingCosts->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->development->financingCosts->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->financingCosts->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->financingCosts->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Open space fees</td>
                <td class="text-right">{{ $input->developmentCosts->development->openSpaceFees->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->development->openSpaceFees->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->openSpaceFees->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->openSpaceFees->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td class="strong">&nbsp; &nbsp; Development costs subtotal (ex GST)</td>
                <td class="strong text-right">{{ $output->developmentCostsTotal->developmentSubtotal->totalCost->toDollars() }}</td>
                <td class="strong text-right">{{ $output->developmentCostsTotal->developmentSubtotal->contributions->toDollars() }}</td>
                <td class="strong text-right">{{ $output->developmentCostsTotal->developmentSubtotal->bankFunding->toDollars() }}</td>
                <td class="strong text-right">{{ $output->developmentCostsTotal->developmentSubtotal->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>GST</td>
                <td class="text-right">{{ $input->developmentCosts->gst->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->gst->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->gst->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->gst->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Capitalised interest</td>
                <td class="text-right">{{ $input->developmentCosts->capitalisedInterest->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $input->developmentCosts->capitalisedInterest->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->capitalisedInterest->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->capitalisedInterest->perUnit->toDollars() }}</td>
            </tr>
            <tr>
                <td>Total Development Costs (inc GST)</td>
                <td class="text-right">{{ $output->developmentCostsTotal->totalDevelopmentCostsSubtotal->totalCost->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->totalDevelopmentCostsSubtotal->contributions->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->totalDevelopmentCostsSubtotal->bankFunding->toDollars() }}</td>
                <td class="text-right">{{ $output->developmentCostsTotal->totalDevelopmentCostsSubtotal->perUnit->toDollars() }}</td>
            </tr>
        </tbody>
    </table><!-- /.table -->

    <p class="h3">Other Inputs</p>

    <dl class="row">
        <div class="col-3 mb-3">
            <dt>Selling Costs</dt>
            <dd>{{ $input->sellingPercentage }}%</dd>
        </div>
        <div class="col-3 mb-3">
            <dt>Total Pre-sales</dt>
            <dd>{{ $input->totalPresales->toDollars() }}</dd>
        </div>
    </dl><!-- /.row -->

    <p class="h3">Profit Calculations</p>

    <div class="row">
        <div class="col-6">

        <p class="h4">Overview</p>
            <ul class="key-value-list mb-4">
                <li>
                    Gross relisable value
                    <span class="value">{{ $output->propertyTotal->grossRealisableValue->toDollars() }}</span>
                </li>
                <li>
                    Selling costs
                    <span class="value">{{ $output->profitCalculations->sellingCosts->toDollars() }}</span>
                </li>
                <li>
                    GST
                    <span class="value">{{ $input->developmentCosts->gst->totalCost->toDollars() }}</span>
                </li>
                <li class="strong">
                    Net realisation amount
                    <span class="value">{{ $output->profitCalculations->netRealisationAmount->toDollars() }}</span>
                </li>
            </ul><!-- /.key-value-list -->

            <p class="h4">Profit</p>

            <ul class="key-value-list">
                <li>
                    Return on TDC
                    <span class="value">{{ $output->profitCalculations->returnOnTDC }}%</span>
                </li>
                <li>
                    Return on equity
                    <span class="value">{{ $output->profitCalculations->returnOnEquity }}%</span>
                </li>
                <li>
                    Project profit
                    <span class="value">{{ $output->profitCalculations->projectProfit->toDollars() }}%</span>
                </li>
            </ul><!-- /.key-value-list -->
        </div>

        <div class="col-6">
            <p class="h4">Project Analysis</p>

            <ul class="key-value-list">
                <li>
                    Total debt
                    <span class="value">{{ $output->profitCalculations->totalDebt->toDollars() }}</span>
                </li>
                <li>
                    Breakeven sale price
                    <span class="value">{{ $output->profitCalculations->breakevenSalePrice->toDollars() }}</span>
                </li>
                <li>
                    Total pre-sales
                    <span class="value">{{ $input->totalPresales->toDollars() }}</span>
                </li>
                <li>
                    Debt cover
                    <span class="value">{{ $output->profitCalculations->debtCover }}%</span>
                </li>
                <li class="strong">
                    Loan to development cost ratio
                    <span class="value">{{ $output->profitCalculations->loanToDevelopmentCostRatio }}%</span>
                </li>
                <li class="strong">
                    LVR % "stand alone"
                    <span class="value">{{ $output->profitCalculations->lvr }}%</span>
                </li>
            </ul><!-- /.key-value-list -->
        </div>
    </div><!-- /.row -->
</section><!-- /.property-development-funding-worksheet -->
