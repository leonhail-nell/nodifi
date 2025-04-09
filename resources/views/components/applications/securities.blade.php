<!-- START purchases -->
<div class="section-header mb-0">
    <p>Details</p>
    <h1>Purchases</h1>
</div>

<div class="row">
    <div class="col-12 mt-4">
        <h2>Assets</h2>
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Purchase Price</th>
                    <th class="text-right">Loan Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($assets as $i => $asset)
                    <tr>
                        <td>{{ 'S'.($i+1).'.' }} {{ $asset->formatted_description }}</td>
                        <td class="text-right">{{ \App\Nodifi\Money\Money::make($asset->purchase_price)->toDollars() }}</td>
                        <td class="text-right">{{ \App\Nodifi\Money\Money::make($asset->required_loan_amount)->toDollars() }}</td>
                    </tr>
                @endforeach

                @if ($hasAssets)
                    <tr class="strong">
                        <td>Total</td>
                        <td class="text-right">{{ $totalAssetsPurchasePrice }}</td>
                        <td class="text-right">{{ $totalAssetsLoanAmount }}</td>
                    </tr>
                @else
                    <tr>
                        <td colspan="3" class="text-center">No Assets Added.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

@if ($hasAssets)
    <div class="mt-4"></div>

    <div class="row">
        <div class="col-12">
            @foreach($assets as $i => $asset)
                <x-applications.security :identifier="'S'.($i+1).'.'" :purchase="$asset" />
            @endforeach
        </div>
    </div>
@endif


@if ($showPolicies)
    <div class="row">
        <div class="col-12 mt-4">
            <h2>Policies</h2>
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th style="width:12%;">Type</th>
                        <th style="width:22%;">Provider</th>
                        <th style="width:40%;">Description</th>
                        <th style="width:12%;">Financed</th>
                        <th class="text-right" style="width:14%;">Premium</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($policies as $i => $policy)
                        <tr>
                            <td>{{ \App\Data\KindData::tryFrom($policy->kind)?->name ?: '-' }}</td>
                            <td>{{ \App\Enablement\Enums\PolicyProvider::tryFromNull($policy->vendor_name)?->value ?: '-' }}</td>
                            <td>{{ $policy->description }}</td>
                            <td>{{ \App\Enums\YesNo::fromBooleanValue($policy->is_financed)->value }}</td>
                            <td class="text-right">{{ \App\Nodifi\Money\Money::make($policy->purchase_price)->toDollars() }}</td>
                        </tr>
                    @endforeach

                    @if ($hasPolicies)
                        <tr class="strong">
                            <td colspan="4">Total</td>
                            <td class="text-right">{{ $totalPoliciesPremium }}</td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="5" class="text-center">No Policies Added.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endif
<!-- END purchases -->
