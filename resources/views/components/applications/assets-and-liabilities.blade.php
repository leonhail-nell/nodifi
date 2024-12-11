<div class="avoid-break">
    <div class="mb-3">
        <h4 class="mt-0 mb-0">Assets &amp; Liabilities</h4>

        <table class="table mb-0 mt-3">
            <tr>
                <th style="width:30%">Details</th>
                <th style="width:8%"></th>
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
                        <td class="vertical-align-middle">
                            <div>
                                {{ $asset->kind?->name ?: '-' }}
                                @if ($asset->liabilities->filter->isToBePaidOut()->isNotEmpty())
                                    <span class="badge-info">To Be Paid Out</span>
                                @endif
                            </div>
                            <div class="small text-muted">{{ $asset->address?->fullAddress() ?: '-' }}</div>
                            <div class="small strong">{{ $asset->liabilities->count() > 1
                                ? $asset->liabilities->count() . ' Splits'
                                : ($asset->liabilities->first()?->financial_institution_name ?: '-')
                            }}</div>
                        </td>

                        <td class="vertical-align-middle" style="position: relative;">
                            <div>&nbsp;</div>
                            @if ($asset->liabilities->count() > 1)
                                <div style="position:absolute;width:170px;top:20px">
                                    @foreach ($asset->liabilities as $assetLiability)
                                        <div class="small text-muted">
                                            {{ $assetLiability->financial_institution_name }}
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </td>

                        <td class="vertical-align-middle text-right">
                            {{ \App\Nodifi\Money\Money::make($asset->asset_value)->toDollars() }}
                            @if ($asset->liabilities->count() > 1)
                                @foreach ($asset->liabilities as $assetLiability)
                                    <div class="small text-muted">&nbsp;</div>
                                @endforeach
                            @endif
                        </td>

                        <td class="vertical-align-middle text-right">
                            {{ \App\Nodifi\Money\Money::make($asset->liabilities->sum->amount_financed)->toDollars() }}
                            @if ($asset->liabilities->count() > 1)
                                @foreach ($asset->liabilities as $assetLiability)
                                    <div class="small text-right text-muted">{{ \App\Nodifi\Money\Money::make($assetLiability->amount_financed)->toDollars() }}</div>
                                @endforeach
                            @endif
                        </td>

                        <td class="vertical-align-middle text-right">
                            {{ \App\Nodifi\Money\Money::make($asset->liabilities->sum->amount_owing)->toDollars() }}
                            @if ($asset->liabilities->count() > 1)
                                @foreach ($asset->liabilities as $assetLiability)
                                    <div class="small text-right text-muted">{{ \App\Nodifi\Money\Money::make($assetLiability->amount_owing)->toDollars() }}</div>
                                @endforeach
                            @endif
                        </td>

                        <td class="vertical-align-middle text-right">
                            {{ \App\Nodifi\Money\Money::make(0)->add(...$asset->liabilities->flatMap->expenses->map->monthly_amount)->toDollars() }}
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
                    </td>

                    <td class="vertical-align-middle"></td>

                    <td class="vertical-align-middle text-right">
                        {{ \App\Nodifi\Money\Money::make($liability->amount_financed)->toDollars() }}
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
    </div>
</div>
