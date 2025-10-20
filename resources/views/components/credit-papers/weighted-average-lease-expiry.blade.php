<section id="toc-calculator-{{ $calculatorId }}" class="weighted-average-lease-expiry" style="margin-bottom: 2rem;">
    <div class="section-header no-page-break section-header-tool">
        @if ($logoPath)
            <img style="width: 165px; height: 80px; object-fit: contain; object-position: left center; display: block;" src="@inlinedImage($logoPath)" />
        @endif
        <h2>Weighted Average Lease Calculator</h2>
        <p>{{ $calculatorName }}</p>
    </div>

    @if ($input->description)
        <div class="mb-4">
            <p>{{ $input->description }}</p>
        </div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th style="width: 170px;">Lease</th>
                <th class="text-right" style="width: 70px;">Lettable Area</th>
                <th class="text-right" style="width: 45px;">Area %</th>
                <th class="text-right" style="width: 70px;">Annual Rent</th>
                <th class="text-right" style="width: 45px;">Rent %</th>
                <th class="text-right" style="width: 120px;" colspan="2">Remaining Lease Term</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($input->leases as $index => $lease)
                <tr>
                    <td>{{ $lease->address }}</td>
                    <td class="text-right">{{ $lease->lettableArea }} m<sup>2</sup></td>
                    <td class="text-right">{{ $output->leaseTotals[$index]->areaPercentage }} %</td>
                    <td class="text-right">{{ $lease->annualRent?->toDollars() }}</td>
                    <td class="text-right">{{ $output->leaseTotals[$index]->annualRentPercentage }} %</td>
                    <td class="text-right" style="width: 55px">{{ $lease->remainingTerm }} years</td>
                    <td class="small text-muted" style="width: 65px">({{ $output->leaseTotals[$index]->remainingTermMonths }} months)</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3 class="h3">Model Results</h3>

    <div class="row">
        <div class="col-6">
            <p><strong>Weighted Average Lease Expiry</strong></p>

            <ul class="key-value-list">
                <li>
                    By Rent
                    <span class="value">{{ $output->waleTotal->totalYearsByIncome  }} years</span>
                </li>
                <li>
                    By Area
                    <span class="value">{{ $output->waleTotal->totalYearsByArea }} years</span>
                </li>
            </ul>
        </div>
    </div>
</section><!-- /.weighted-average-lease-expiry -->
