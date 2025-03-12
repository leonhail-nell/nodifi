<!-- START business-details -->
<div class="page-break">
    <div class="row">
        <div class="col-12">
            <div class="section-header mb-0">
                <p>Details</p>
                <h1>{{ $title }}</h1>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mt-2">
            <div class="strong one-line">
                @if($business->kind->name === 'Trust')
                    {{ $business->trust_type ?? 'Trust' }}
                @else
                    {{ $business->kind->name ?? 'Company' }}
                @endif
            </div>
            <span class="one-line text-muted">ABN: {{ $abn }}</span>
            <span class="strong one-line">&nbsp;</span>
            <span class="one-line text-muted">ACN: {{ $acn }}</span>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mt-2">
            <div class="strong one-line">Industry</div>
            <div class="one-line">{{ $industry }}</div>
        </div>

        <div class="col-12 mt-2">
            <div class="strong one-line">Primary Business Location</div>
            <div class="one-line">{{ $address }}</div>
        </div>
    </div>

    <div class="row">
        <div class="col-2 mt-2">
            <div class="strong one-line">ABN Registration</div>
            <div class="one-line">{{ $abnRegistrationDate }}</div>
        </div>

        <div class="col-2 mt-2">
            <div class="strong one-line">GST Registration</div>
            <div class="one-line">{{ $gstRegistrationDate }}</div>
        </div>

        <div class="col-8 mt-2">
            <div class="strong one-line">Website</div>
            <div class="one-line">{{ $website }}</div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mt-2">
            <div class="strong one-line">Business Notes and Background</div>
            <div>{{ $notes }}</div>
        </div>
    </div>

    @if ($showIncome)
        <div class="mt-4">
            <x-applications.business-income :business="$business" />
        </div>
    @endif

    @if ($showAssetsAndLiabilities)
        <div class="mt-4 avoid-break">
            <h3 class="mt-0 mb-3">Assets &amp; Liabilities</h3>

            <x-applications.assets-and-liabilities :assets="$assets" :liabilities="$liabilities" />
        </div>
    @endif
</div>
<!-- END business-details -->
