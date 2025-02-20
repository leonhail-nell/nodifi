<h3>Organisation Details</h3>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Start Date</div>
        <div class="one-line">{{ $details->startDate?->format('d/m/Y') ?? '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">End Date</div>
        <div class="one-line">{{ $details->endDate?->format('d/m/Y') ?? '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Name Start Date</div>
        <div class="one-line">{{ $details->nameStartDate?->format('d/m/Y') ?? '-' }}</div>
    </div>
</div>

<div class="row">
    <div class="col-12 mt-2">
        <div class="strong one-line">Organisation Status</div>
        <div class="one-line">{{ $details->status ?? '-' }}</div>
    </div>
</div>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Organisation Type</div>
        <div class="one-line">{{ $details->organisationType ?? '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Organisation Class</div>
        <div class="one-line">{{ $details->class ?? '-' }}</div>
    </div>

    <div class="col-3 mt-2"> 
        <div class="strong one-line">Organisation Sub-Class</div>
        <div class="one-line">{{ $details->subClass ?? '-' }}</div>
    </div>

    <div class="col-3 mt-2"> 
        <div class="strong one-line">Disclosing Entity</div>
        <div class="one-line">{{ $details->disclosingEntity ?? '-' }}</div>
    </div>
</div>

