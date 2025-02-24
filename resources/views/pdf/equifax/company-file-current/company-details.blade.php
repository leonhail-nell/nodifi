<h1>ASIC Organisation Extract</h1>

<h3>Company Details</h3>

<div class="row">
    <div class="col-12 mt-2">
        <div class="strong one-line">Organisation Name</div>
        <div class="one-line">{{ $details->name ?: '-' }}</div>
    </div>
</div> 

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">ACN</div>
        <div class="one-line">{{ $details->number ?: '-'}}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">State of Registration</div>
        <div class="one-line">{{ $details->state ?: '-'}}</div>
    </div>

    <div class="col-3 mt-2"> 
        <div class="strong one-line">Previous State Number</div>
        <div class="one-line">{{ $details->previousStateNumber ?: '-'}}</div>
    </div>

    <div class="col-3 mt-2"> 
        <div class="strong one-line">Place of Registration</div>
        <div class="one-line">{{ $details->placeOfRegistration ?: '-'}}</div>
    </div>
</div>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Registration Date</div>
        <div class="one-line">{{ $details->registrationDate?->format('d/m/Y') ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Review Date</div>
        <div class="one-line">{{ $details->reviewDate?->format('d/m/Y') ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Governance Type</div>
        <div class="one-line">{{ $details->governanceType ?: '-' }}</div>
    </div>
</div>

