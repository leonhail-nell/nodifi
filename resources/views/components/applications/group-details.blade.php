<!-- START group-details -->
<div class="row mt-4">
    <div class="col-6">
        <div class="strong">{{ $name }}</div>

        @if (filled($abn))
            <div>ABN: {{ $abn }}</div>
        @endif

        @if (filled($phone))
            <div>{{ $phone }}</div>
        @endif

        @if (filled($address))
            <div>{{ $address }}</div>
        @endif
    </div>

    <div class="col-6">
        @if (filled($brokerName) || filled($brokerPhone) || $filled($brokerEmail))
            <div class="strong">Broker</div>

            @if (filled($brokerName))
                <div>{{ $brokerName }}</div>
            @endif

            @if (filled($brokerPhone))
                <div>{{ $brokerPhone }}</div>
            @endif

            @if (filled($brokerEmail))
                <div>{{ $brokerEmail }}</div>
            @endif
        @endif
    </div>
</div>
<!-- END group-details -->
