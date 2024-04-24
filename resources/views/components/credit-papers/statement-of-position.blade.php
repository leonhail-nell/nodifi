<section id="toc-calculator-{{ $calculatorId }}" class="statement-of-position page-break">
    <div class="section-header section-header-tool">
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

                @foreach($output->assetTotals as $total)
                    <tr>
                        <th>{{ $total->category }}</th>
                        <th class="text-right">{{ $total->amount->toDollars() }}</th>
                    </tr>

                    @foreach($output->assets->filter(fn ($asset) => $asset->category === $total->category) as $asset)
                        <td>{{ $asset->description }}</td>
                        <td class="text-right">{{ $asset->amount->toDollars() }}</td>
                    @endforeach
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

                @foreach($output->liabilityTotals as $total)
                    <tr>
                        <th>{{ $total->category }}</th>
                        <th class="text-right">{{ $total->amount->toDollars() }}</th>
                    </tr>

                    @foreach($output->liabilities->filter(fn ($liability) => $liability->category === $total->category) as $liability)
                        <td>{{ $liability->description }}</td>
                        <td class="text-right">{{ $liability->amount->toDollars() }}</td>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</section><!-- /.tool-bas-profit-calculator -->
