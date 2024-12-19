<!-- START securities -->
<div class="section-header mb-0">
    <p>Details</p>
    <h1>Securities</h1>
</div>

<div class="row">
    <div class="col-12 mt-4">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Purchase Price</th>
                    <th class="text-right">Loan Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchases as $i => $purchase)
                    <tr>
                        <td>{{ 'S'.($i+1).'.' }} {{ $purchase->formatted_description }}</td>
                        <td class="text-right">{{ \App\Nodifi\Money\Money::make($purchase->purchase_price)->toDollars() }}</td>
                        <td class="text-right">{{ \App\Nodifi\Money\Money::make($purchase->required_loan_amount)->toDollars() }}</td>
                    </tr>
                @endforeach

                @if ($hasPurchases)
                    <tr class="strong">
                        <td>Total</td>
                        <td class="text-right">{{ $totalPurchasePrice }}</td>
                        <td class="text-right">{{ $totalLoanAmount }}</td>
                    </tr>
                @else
                    <tr>
                        <td colspan="3" class="text-center">No Securities Added.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

@if ($hasPurchases)
    <div class="mt-4"></div>

    <div class="row">
        <div class="col-12">
            @foreach($purchases as $i => $purchase)
                <x-applications.security :identifier="'S'.($i+1).'.'" :purchase="$purchase" />
            @endforeach
        </div>
    </div>
@endif
<!-- END securities -->
