<!-- START amortisation-schedule-summary -->
<div>
    <div class="row mt-4">
        <div class="col-3">
            <div class="strong">Reference</div>
            <div>{{ $reference }}</div>
        </div>

        <div class="col-3">
            <div class="strong">Product</div>
            <div>{{ $product }}</div>
        </div>

        <div class="col-3">
            <div class="strong">Amount Financed</div>
            <div>{{ $amountFinanced }}</div>
        </div>
        
        @if($showBalloon)
            <div class="col-3">
                <div class="strong">Balloon</div>
                <div>{{ $balloon }}</div>
            </div>
        @endif
    </div>

    <div class="row mt-4">
        <div class="col-6">
            <div class="strong">Client</div>
            <div>{{ $clientName }}</div>
            <div class="small text-muted">{{ $clientAddress }}</div>
        </div>


        <div class="col-6">
            <div class="strong">Lender</div>
            <div>{{ $lenderName }}</div>
            <div class="small text-muted">{{ $lenderAddress }}</div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="strong">Securities</div>

            @if (empty($securities))
                <div class="text-muted">No securities</div>
            @endif

            @foreach ($securities as $securityDescription)
                <div>{{ $securityDescription }}</div>
            @endforeach
        </div>
    </div>
</div>
<!-- END amortisation-schedule-summary -->
