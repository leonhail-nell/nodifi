<!-- START securities -->
<div class="row">
    <div class="col-12">
        <h2 class="text-muted mb-0">Details</h2>
        <h1 class="mt-0 mb-0">Securities</h1>
    </div>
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
                <tr class="strong">
                    <td>Total</td>
                    <td class="text-right">{{ $totalPurchasePrice }}</td>
                    <td class="text-right">{{ $totalLoanAmount }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4"></div>

<div class="row">
    <div class="col-12">
        @foreach($purchases as $i => $purchase)
            <x-applications.security :identifier="'S'.($i+1).'.'" :purchase="$purchase" />
        @endforeach
    </div>
</div>
<!-- END securities -->
