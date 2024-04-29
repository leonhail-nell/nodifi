<section id="toc-calculator-{{ $calculatorId }}" class="statement-of-position page-break">
    <div class="section-header section-header-tool">
        @if ($logoPath)
            <img class="width-auto" style="height: 40px; margin-bottom: 24px;" src="{{ $logoPath }}" />
        @endif
        <h1>Statement of Position</h1>
        <p>{{ $calculatorName }}</p>
    </div>

    @if ($input->description)
        <p>{{ $input->description }}</p>
    @endif

    <p class="h2 text-right mt-4 mb-4 mr-2">Net Position: {{ $output->netPosition->toDollars() }}</p>

    <div style="overflow: auto;">
        <table class="table" style="width: 50%; float: left;">
            <tbody>
                <tr>
                    <td style="width: 180px">
                        <p class="h3 text-muted">Assets</p>
                    </td>
                    <td style="width: 80px" class="text-right">
                        <p class="h3 text-muted">{{ $output->assetsAmount->toDollars() }}</p>
                    </td>
                </tr>

                @foreach($assetCategories as $category)
                    @php
                        $assets = $output->assets->filter(fn ($asset) => $asset->category === $category)->toCollection();
                        $total = $output->assetTotals->first(fn ($total) => $total->category === $category);
                    @endphp

                    <tr>
                        <th>{{ $category }}</th>
                        <th class="text-right">{{ is_null($total) ? \App\Nodifi\Money\Money::make(0)->toDollars() : $total->amount->toDollars()  }}</th>
                    </tr>

                    @if ($assets->isEmpty())
                        <tr>
                            <td class="text-muted">No {{ $category }}</td>
                        </tr>
                    @else
                        @foreach($assets as $asset)
                        <tr>
                            <td>{{ $asset->description }}</td>
                            <td class="text-right">{{ $asset->amount->toDollars() }}</td>
                        </tr>
                        @endforeach
                    @endif
                @endforeach
            </tbody>
        </table>

        <table class="table" style="width: 50%; float: right;">
            <tbody>
                <tr>
                    <td style="width: 180px">
                        <p class="h3 text-muted">Liabilities</p>
                    </td>
                    <td style="width: 80px" class="text-right">
                        <p class="h3 text-muted">{{ $output->liabilitiesAmount->toDollars() }}</p>
                    </td>
                </tr>

                @foreach($liabilityCategories as $category)
                    @php
                        $liabilities = $output->liabilities->filter(fn ($liability) => $liability->category === $category)->toCollection();
                        $total = $output->liabilityTotals->first(fn ($total) => $total->category === $category);
                    @endphp

                    <tr>
                        <th>{{ $category }}</th>
                        <th class="text-right">{{ is_null($total) ? \App\Nodifi\Money\Money::make(0)->toDollars() : $total->amount->toDollars()  }}</th>
                    </tr>

                    @if ($liabilities->isEmpty())
                        <tr>
                            <td class="text-muted">No {{ $category }}</td>
                        </tr>
                    @else
                        @foreach($liabilities as $liability)
                        <tr>
                            <td>{{ $liability->description }}</td>
                            <td class="text-right">{{ $liability->amount->toDollars() }}</td>
                        </tr>
                        @endforeach
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
</section><!-- /.tool-bas-profit-calculator -->
