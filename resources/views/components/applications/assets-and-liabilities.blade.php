<table class="table mb-0 mt-0 avoid-break">
    <tr>
        <th style="width:23%">Details</th>
        <th style="width:15%">
            @if ($displayOwners)
                Owned By
            @endif
        </th>
        <th style="width:10%" class="text-right">Asset Value</th>
        <th style="width:10%" class="text-right">Borrowed</th>
        <th style="width:10%" class="text-right">Owing</th>
        <th style="width:12%" class="text-right">Expense <span class="small">/month</span></th>
    </tr>

    @foreach($assets as $asset)
        @if ($asset->hasKind(
            \App\Nodifi\Enum\Kinds\Asset::businessAccount(),
            \App\Nodifi\Enum\Kinds\Asset::personalAccount(),
            \App\Nodifi\Enum\Kinds\Asset::termDeposit(),
        ))
            <tr>
                <td class="vertical-align-middle">
                    <div>
                        {{ $asset->kind?->name ?: '-' }}
                        @if ($asset->liabilities->filter->isToBePaidOut()->isNotEmpty())
                            <span class="badge-info ml-1">To Be Paid Out</span>
                        @endif
                    </div>
                    <div class="small strong">{{ $asset->description }}</div>
                </td>

                <td class="vertical-align-middle">
                    @if ($displayOwners)
                        @foreach($asset->people as $assetPerson)
                            {{ $assetPerson->display_name ?: '-' }}<br />
                        @endforeach
                    @endif
                </td>

                <td class="vertical-align-middle text-right">
                    {{ \App\Nodifi\Money\Money::make($asset->asset_value)->toDollars() }}
                </td>

                <td></td>

                <td></td>

                <td></td>
            </tr>
        @elseif ($asset->hasKind(
            \App\Nodifi\Enum\Kinds\Asset::homeContents(),
            \App\Nodifi\Enum\Kinds\Asset::stock(),
            \App\Nodifi\Enum\Kinds\Asset::toolsOfTrade(),
            \App\Nodifi\Enum\Kinds\Asset::superannuation(),
        ))
            <tr>
                <td class="vertical-align-middle">
                    <div>
                        {{ $asset->kind?->name ?: '-' }}
                        @if ($asset->liabilities->filter->isToBePaidOut()->isNotEmpty())
                            <span class="badge-info">To Be Paid Out</span>
                        @endif
                    </div>
                </td>

                <td class="vertical-align-middle">
                    @if ($displayOwners)
                        @foreach($asset->people as $assetPerson)
                            {{ $assetPerson->display_name ?: '-' }}<br />
                        @endforeach
                    @endif
                </td>

                <td class="vertical-align-middle text-right">
                    {{ \App\Nodifi\Money\Money::make($asset->asset_value)->toDollars() }}
                </td>

                <td></td>

                <td></td>

                <td></td>
            </tr>
        @elseif ($asset->hasKind(
            \App\Nodifi\Enum\Kinds\Asset::managedFunds(),
            \App\Nodifi\Enum\Kinds\Asset::shares(),
            \App\Nodifi\Enum\Kinds\Asset::businessEquity(),
            \App\Nodifi\Enum\Kinds\Asset::goodwillOfBusiness(),
        ))
            <tr>
                <td class="vertical-align-middle">
                    <div>
                        {{ $asset->kind?->name ?: '-' }}
                        @if ($asset->liabilities->filter->isToBePaidOut()->isNotEmpty())
                            <span class="badge-info">To Be Paid Out</span>
                        @endif
                    </div>
                    <div class="small text-muted">{{ $asset->description }}</div>
                </td>

                <td class="vertical-align-middle">
                    @if ($displayOwners)
                        @foreach($asset->people as $assetPerson)
                            {{ $assetPerson->display_name ?: '-' }}<br />
                        @endforeach
                    @endif
                </td>

                <td class="vertical-align-middle text-right">
                    {{ \App\Nodifi\Money\Money::make($asset->asset_value)->toDollars() }}
                </td>

                <td></td>

                <td></td>

                <td></td>
            </tr>
        @elseif ($asset->hasKind(
            \App\Nodifi\Enum\Kinds\Asset::investmentProperty(),
            \App\Nodifi\Enum\Kinds\Asset::propertyInvestment(),
            \App\Nodifi\Enum\Kinds\Asset::propertyOwnerOccupied(),
            \App\Nodifi\Enum\Kinds\Asset::ownerOccupied(),
        ))
            <tr>
                <td class="">
                    <!-- The height is set manually here in order to vertically align this data. -->
                    <div style="height: {{ 1.5 * $asset->people->count() }}em; display:flex; align-items:center;">
                        <div>
                            {{ $asset->kind?->name ?: '-' }}
                            @if ($asset->liabilities->filter->isToBePaidOut()->isNotEmpty())
                                <span class="badge-info">To Be Paid Out</span>
                            @endif
                        </div>
                    </div>
                    <div class="small text-muted">{{ $asset->address?->fullAddress() ?: '-' }}</div>
                    <div class="small strong">{{ $asset->liabilities->count() > 1
                        ? $asset->liabilities->count() . ' Splits'
                        : ($asset->liabilities->first()?->financial_institution_name ?: '-')
                    }}</div>
                </td>

                <td class="vertical-align-middle">
                    <div>
                        @if ($displayOwners)
                            @foreach($asset->people as $assetPerson)
                                <div>{{ $assetPerson->display_name }}</div>
                            @endforeach
                        @endif
                    </div>
                    @if ($asset->liabilities->count() > 1)
                        <div>
                            @foreach ($asset->liabilities as $assetLiability)
                                <div class="small text-muted">
                                    {{ $assetLiability->financial_institution_name }}
                                </div>
                            @endforeach
                        </div>
                    @endif
                </td>

                <td class="vertical-align-middle text-right">
                    <!-- The height is set manually here in order to vertically align this data. -->
                    <div style="height: {{ 1.5 * $asset->people->count() }}em; display:flex; align-items:center; justify-content:end;">
                        {{ \App\Nodifi\Money\Money::make($asset->asset_value)->toDollars() }}
                    </div>
                    @if ($asset->liabilities->count() > 1)
                        @foreach ($asset->liabilities as $assetLiability)
                            <div class="small text-muted">&nbsp;</div>
                        @endforeach
                    @endif
                </td>

                <td class="vertical-align-middle text-right">
                    <!-- The height is set manually here in order to vertically align this data. -->
                    <div style="height: {{ 1.5 * $asset->people->count() }}em; display:flex; align-items:center; justify-content:end;">
                        {{ \App\Nodifi\Money\Money::make($asset->liabilities->sum->amount_financed)->toDollars() }}
                    </div>
                    @if ($asset->liabilities->count() > 1)
                        @foreach ($asset->liabilities as $assetLiability)
                            <div class="small text-right text-muted">{{ \App\Nodifi\Money\Money::make($assetLiability->amount_financed)->toDollars() }}</div>
                        @endforeach
                    @endif
                </td>

                <td class="vertical-align-middle text-right">
                    <!-- The height is set manually here in order to vertically align this data. -->
                    <div style="height: {{ 1.5 * $asset->people->count() }}em; display:flex; align-items:center; justify-content:end;">
                        {{ \App\Nodifi\Money\Money::make($asset->liabilities->sum->amount_owing)->toDollars() }}
                    </div>
                    @if ($asset->liabilities->count() > 1)
                        @foreach ($asset->liabilities as $assetLiability)
                            <div class="small text-right text-muted">{{ \App\Nodifi\Money\Money::make($assetLiability->amount_owing)->toDollars() }}</div>
                        @endforeach
                    @endif
                </td>

                <td class="vertical-align-middle text-right">
                    <!-- The height is set manually here in order to vertically align this data. -->
                    <div style="height: {{ 1.5 * $asset->people->count() }}em; display:flex; align-items:center; justify-content:end;">
                        {{ \App\Nodifi\Money\Money::make(0)->add(...$asset->liabilities->flatMap->expenses->map->monthly_amount)->toDollars() }}
                    </div>
                    @if ($asset->liabilities->count() > 1)
                        @foreach ($asset->liabilities as $assetLiability)
                            <div class="small text-right text-muted">{{ \App\Nodifi\Money\Money::make($assetLiability->expenses->first()?->monthly_amount)->toDollars() }}</div>
                        @endforeach
                    @endif
                </td>
            </tr>
        @else
            <tr>
                <td class="vertical-align-middle">
                    <div>
                        {{ $asset->kind?->name ?: '-' }}
                        @if ($asset->liabilities->filter->isToBePaidOut()->isNotEmpty())
                            <span class="badge-info">To Be Paid Out</span>
                        @endif
                    </div>
                    <div class="small text-muted">{{ $asset->description }}</div>
                    <div class="small strong">{{ $asset->liabilities->first()?->financial_institution_name ?: '-' }}</div>
                </td>

                <td class="vertical-align-middle">
                </td>

                <td class="vertical-align-middle text-right">
                    {{ \App\Nodifi\Money\Money::make($asset->asset_value)->toDollars() }}
                </td>

                <td class="vertical-align-middle text-right">
                    {{ \App\Nodifi\Money\Money::make($asset->liabilities->sum->amount_financed)->toDollars() }}
                </td>

                <td class="vertical-align-middle text-right">
                    {{ \App\Nodifi\Money\Money::make($asset->liabilities->sum->amount_owing)->toDollars() }}
                </td>

                <td class="vertical-align-middle text-right">
                    {{ \App\Nodifi\Money\Money::make(0)->add(...$asset->liabilities->flatMap->expenses->map->monthly_amount)->toDollars() }}
                </td>
            </tr>
        @endif
    @endforeach

    @foreach($liabilities as $liability)
        <tr>
            <td class="vertical-align-middle">
                <div>
                    {{ $liability->kind?->name ?: '-' }}
                    @if ($liability->isToBePaidOut())
                        <span class="badge-info">To Be Paid Out</span>
                    @endif
                </div>
            </td>

            <td class="vertical-align-middle">
                @if ($displayOwners)
                    @foreach($liability->people as $liabilityPerson)
                        {{ $liabilityPerson->display_name ?: '-' }}<br />
                    @endforeach
                @endif
            </td>

            <td class="vertical-align-middle"></td>

            <td class="vertical-align-middle text-right">
                {{ $liability->amount_borrowed->toDollars() }}
            </td>

            <td class="vertical-align-middle text-right">
                {{ \App\Nodifi\Money\Money::make($liability->amount_owing)->toDollars() }}
            </td>

            <td class="vertical-align-middle text-right">
                {{ \App\Nodifi\Money\Money::make(0)->add(...$liability->expenses->map->monthly_amount)->toDollars() }}
            </td>
        </tr>
    @endforeach

    <tr>
        <td class="vertical-align-middle">
            <div class="strong">Totals</div>
        </td>

        <td class="vertical-align-middle"></td>

        <td class="vertical-align-middle text-right strong">
            {{ $totalAssetValue }}
        </td>

        <td class="vertical-align-middle text-right strong">
            {{ $totalBorrowed }}
        </td>

        <td class="vertical-align-middle text-right strong">
            {{ $totalOwing }}
        </td>

        <td class="vertical-align-middle text-right strong">
            {{ $totalMonthlyExpense }}
        </td>
    </tr>
</table>
