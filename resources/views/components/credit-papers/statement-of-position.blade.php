<section id="toc-calculator-{{ $calculatorId }}" class="statement-of-position" style="margin-bottom: 2rem;">
    <div class="section-header no-page-break section-header-tool">
        @if ($logoPath)
            <img style="width: 165px; height: 80px; object-fit: contain; object-position: left center; display: block;" src="@inlinedImage($logoPath)" />
        @endif
        <h1>Statement of Position</h1>
        <p>{{ $calculatorName }}</p>
    </div>

    @if ($input->description)
        <p>{{ $input->description }}</p>
    @endif

    <p class="h2 text-right mt-4 mb-4 mr-2">Net Position: {{ $output->netPosition->toDollars() }}</p>

    <div style="overflow: auto;">
        <table class="table">
            <tbody>
                <tr>
                    <td style="width: 180px">
                        <p class="h3 text-muted">Assets</p>
                    </td>
                    <td style="width: 80px" class="text-right">
                        <p class="h3 text-muted">{{ $output->assetsAmount->toDollars() }}</p>
                    </td>
                    <td style="width: 180px">
                        <p class="h3 text-muted">Liabilities</p>
                    </td>
                    <td style="width: 80px" class="text-right">
                        <p class="h3 text-muted">{{ $output->liabilitiesAmount->toDollars() }}</p>
                    </td>
                </tr>

                @php
                    $getFilteredCollection = fn($assetAndLiabilityCollection) => count($assetAndLiabilityCollection) > 1 ? $assetAndLiabilityCollection->toCollection()->reject->isEmptyRow() : $assetAndLiabilityCollection->toCollection();

                    $cash = $getFilteredCollection($input->cash);
                    $property= $getFilteredCollection($input->property);
                    $investment = $getFilteredCollection($input->investment);
                    $vehicle = $getFilteredCollection($input->vehicle);
                    $business = $getFilteredCollection($input->business);
                    $other = $getFilteredCollection($input->other);
                @endphp

                <tr>
                    <th>Cash in Bank</th>
                    <th class="text-right">{{ $output->cash->assetTotal->toDollars() }}</th>
                    <th>Credit Cards & Overdrafts</th>
                    <th class="text-right">{{ $output->cash->liabilityTotal->toDollars() }}</th>
                </tr>

                @foreach($cash as $index => $assetLiability)
                    <tr>
                        @if ($index === 0 && $cash->pluck('asset.amount')->filter()->isEmpty())
                            <td class="text-muted" colspan="2">No Cash in Bank</td>
                        @else
                            <td>{{ $assetLiability->asset->description }}</td>
                            <td class="text-right">{{ $assetLiability->asset->amount?->toDollars() ?: '' }}</td>
                        @endif

                        @if ($index === 0 && $cash->pluck('liability.amount')->filter()->isEmpty())
                            <td class="text-muted" colspan="2">No Credit Cards & Overdrafts</td>
                        @else
                            <td>{{ $assetLiability->liability->description }}</td>
                            <td class="text-right">{{ $assetLiability->liability->amount?->toDollars() ?: '' }}</td>
                        @endif
                    </tr>
                @endforeach

                <tr>
                    <th>Property</th>
                    <th class="text-right">{{ $output->property->assetTotal->toDollars() }}</th>
                    <th>Mortgages</th>
                    <th class="text-right">{{ $output->property->liabilityTotal->toDollars() }}</th>
                </tr>
                
                @foreach($property as $index => $assetLiability)
                    <tr>
                        @if ($index === 0 && $property->pluck('asset.amount')->filter()->isEmpty())
                            <td class="text-muted" colspan="2">No Properties</td>
                        @else
                            <td>{{ $assetLiability->asset->description }}</td>
                            <td class="text-right">{{ $assetLiability->asset->amount?->toDollars() ?: '' }}</td>
                        @endif

                        @if ($index === 0 && $property->pluck('liability.amount')->filter()->isEmpty())
                            <td class="text-muted" colspan="2">No Mortgages</td>
                        @else
                            <td>{{ $assetLiability->liability->description }}</td>
                            <td class="text-right">{{ $assetLiability->liability->amount?->toDollars() ?: '' }}</td>
                        @endif
                    </tr>
                @endforeach

                <tr>
                    <th>Investment & Superannuation</th>
                    <th class="text-right">{{ $output->investment->assetTotal->toDollars() }}</th>
                    <th>Investment & Margin Loans</th>
                    <th class="text-right">{{ $output->investment->liabilityTotal->toDollars() }}</th>
                </tr>

                @foreach($investment as $index => $assetLiability)
                    <tr>
                        @if ($index === 0 && $investment->pluck('asset.amount')->filter()->isEmpty())
                            <td class="text-muted" colspan="2">No Investment & Superannuation</td>
                        @else
                            <td>{{ $assetLiability->asset->description }}</td>
                            <td class="text-right">{{ $assetLiability->asset->amount?->toDollars() ?: '' }}</td>
                        @endif

                        @if ($index === 0 && $investment->pluck('liability.amount')->filter()->isEmpty())
                            <td class="text-muted" colspan="2">No Investment & Margin Loans</td>
                        @else
                            <td>{{ $assetLiability->liability->description }}</td>
                            <td class="text-right">{{ $assetLiability->liability->amount?->toDollars() ?: '' }}</td>
                        @endif
                    </tr>
                @endforeach

                <tr>
                    <th>Vehicles & Equipment</th>
                    <th class="text-right">{{ $output->vehicle->assetTotal->toDollars() }}</th>
                    <th>Vehicles & Equipment Loans</th>
                    <th class="text-right">{{ $output->vehicle->liabilityTotal->toDollars() }}</th>
                </tr>

                @foreach($vehicle as $index => $assetLiability)
                    <tr>
                        @if ($index === 0 && $vehicle->pluck('asset.amount')->filter()->isEmpty())
                            <td class="text-muted" colspan="2">No Vehicles & Equipment</td>
                        @else
                            <td>{{ $assetLiability->asset->description }}</td>
                            <td class="text-right">{{ $assetLiability->asset->amount?->toDollars() ?: '' }}</td>
                        @endif

                        @if ($index === 0 && $vehicle->pluck('liability.amount')->filter()->isEmpty())
                            <td class="text-muted" colspan="2">No Vehicles & Equipment Loans</td>
                        @else
                            <td>{{ $assetLiability->liability->description }}</td>
                            <td class="text-right">{{ $assetLiability->liability->amount?->toDollars() ?: '' }}</td>
                        @endif
                    </tr>
                @endforeach

                <tr>
                    <th>Business Investments</th>
                    <th class="text-right">{{ $output->business->assetTotal->toDollars() }}</th>
                    <th>Business Loans</th>
                    <th class="text-right">{{ $output->business->liabilityTotal->toDollars() }}</th>
                </tr>

                @foreach($business as $index => $assetLiability)
                    <tr>
                        @if ($index === 0 && $business->pluck('asset.amount')->filter()->isEmpty())
                            <td class="text-muted" colspan="2">No Business Investments</td>
                        @else
                            <td>{{ $assetLiability->asset->description }}</td>
                            <td class="text-right">{{ $assetLiability->asset->amount?->toDollars() ?: '' }}</td>
                        @endif

                        @if ($index === 0 && $business->pluck('liability.amount')->filter()->isEmpty())
                            <td class="text-muted" colspan="2">No Business Loans</td>
                        @else
                            <td>{{ $assetLiability->liability->description }}</td>
                            <td class="text-right">{{ $assetLiability->liability->amount?->toDollars() ?: '' }}</td>
                        @endif
                    </tr>
                @endforeach

                <tr>
                    <th>Other Assets</th>
                    <th class="text-right">{{ $output->other->assetTotal->toDollars() }}</th>
                    <th>Other Loans</th>
                    <th class="text-right">{{ $output->other->liabilityTotal->toDollars() }}</th>
                </tr>

                @foreach($other as $index => $assetLiability)
                    <tr>
                        @if ($index === 0 && $other->pluck('asset.amount')->filter()->isEmpty())
                            <td class="text-muted" colspan="2">No Other Assets</td>
                        @else
                            <td>{{ $assetLiability->asset->description }}</td>
                            <td class="text-right">{{ $assetLiability->asset->amount?->toDollars() ?: '' }}</td>
                        @endif

                        @if ($index === 0 && $other->pluck('liability.amount')->filter()->isEmpty())
                            <td class="text-muted" colspan="2">No Other Loans</td>
                        @else
                            <td>{{ $assetLiability->liability->description }}</td>
                            <td class="text-right">{{ $assetLiability->liability->amount?->toDollars() ?: '' }}</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section><!-- /.statement-of-position -->
