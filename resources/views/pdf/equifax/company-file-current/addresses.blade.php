<div class="section-header">
  <h3>Company Addresses</h3>
</div>

<h4>Registered Office</h4>
@php
    $registeredOfficeAddress = $addresses->toCollection()->firstWhere('type', 'Registered Office');
@endphp

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Start Date</div>
        <div class="one-line">{{ $registeredOfficeAddress?->startDate?->format('d/m/Y') ?: '-' }}</div>
    </div>
 
    <div class="col-3 mt-2">
        <div class="strong one-line">Care Of</div>
        <div class="one-line">{{ $registeredOfficeAddress?->careOfText ?: '-' }}</div>
    </div>
 
    <div class="col-3 mt-2">
        <div class="strong one-line">Street</div>
        <div class="one-line">{{ $registeredOfficeAddress?->street ?: '-' }}</div>
    </div>
</div>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Suburb</div>
        <div class="one-line">{{ $registeredOfficeAddress?->locality ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">State</div>
        <div class="one-line">{{ $registeredOfficeAddress?->state ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2"> 
        <div class="strong one-line">Postcode</div>
        <div class="one-line">{{ $registeredOfficeAddress?->postcode ?: '-' }}</div>
    </div>
</div>

<h4>Principal Place of Business</h4>
@php
    $placeOfBusiness = $addresses->toCollection()->firstWhere('type', 'Principal Place of Business');
@endphp
<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Start Date</div>
        <div class="one-line">{{ $placeOfBusiness?->startDate?->format('d/m/Y') ?: '-' }}</div>
    </div>
 
    <div class="col-3 mt-2">
        <div class="strong one-line">Care Of</div>
        <div class="one-line">{{ $placeOfBusiness?->careOfText ?: '-' }}</div>
    </div>
 
    <div class="col-3 mt-2">
        <div class="strong one-line">Street</div>
        <div class="one-line">{{ $placeOfBusiness?->street ?: '-' }}</div>
    </div>
</div>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Suburb</div>
        <div class="one-line">{{ $placeOfBusiness?->locality ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">State</div>
        <div class="one-line">{{ $placeOfBusiness?->state ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2"> 
        <div class="strong one-line">Postcode</div>
        <div class="one-line">{{ $placeOfBusiness?->postcode ?: '-' }}</div>
    </div>
</div>
