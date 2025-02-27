<h3>Company Officers</h3>
@php
  $individualOfficers = $officers->toCollection()->filter(fn($officer) => $officer->type->value === 'Individual');
@endphp
@if($individualOfficers->isNotEmpty())

@foreach($individualOfficers as $individual)
    <h4 class="text-muted">{{ $individual?->role ?: '-' }}</h4>
    <div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">First Name</div>
        <div class="one-line">{{ $individual->name ?: '-' }}</div>
    </div>
 
    <div class="col-3 mt-2">
        <div class="strong one-line">Family Name</div>
        <div class="one-line">{{ $individual->familyName ?: '-' }}</div>
    </div>
 
    <div class="col-3 mt-2">
        <div class="strong one-line">Appointment Date</div>
        <div class="one-line">{{ $individual->appointmentDate?->format('d/m/Y') ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Date of Birth</div> 
        <div class="one-line">{{ $individual->birthDetail->date?->format('d/m/Y') ?: '-'  }}</div>
    </div>
</div>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Locality</div>
        <div class="one-line">{{ $individual->birthDetail->locality ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">State or Country</div>
        <div class="one-line">{{ $individual->birthDetail->state?->value ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2"> 
        <div class="strong one-line">Address</div>
        <div>
            {{ $individual->address->street ?? '' }}
            {{ $individual->address->locality ?? '' }}
            {{ $individual->address->state?->value ?? ''  }}
            {{ $individual->address->postcode ?: '-'  }}  
          </div>
    </div>
</div>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Cease Date</div>
        <div class="one-line">{{ $individual->ceaseDate?->format('d/m/Y') ?: '-'  }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Director Cessation Documents</div>
        <div class="one-line">{{ $individual->hasCessationDocuments?->value ?: '-' }}</div>
    </div>
</div>

<hr class="mt-4 mb-4"/>

@endforeach
@endif

@php
  $organisations = $officers->toCollection()->filter(fn($officer) => $officer->type->value === 'Organisation');
@endphp

@if($organisations->isNotEmpty())

@foreach($organisations as $organisation)

<h4 class="text-muted">{{ $organisation?->role ?: '-' }}</h4>

<div class="row">
    <div class="col-3 mt-2"> 
        <div class="strong one-line">Organisation Number</div>
        <div class="one-line">{{ $organisation->organisation->number ?: '-' }}</div>
    </div>
 
    <div class="col-3 mt-2">
        <div class="strong one-line">Organisation Name</div>
        <div class="one-line">{{ $organisation->organisation->numberHeading ?: '-' }}</div>
    </div>
 
    <div class="col-3 mt-2">
        <div class="strong one-line">Officer Name</div>
        <div class="one-line">{{ $organisation->organisation->officerName ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">ABN</div>
        <div class="one-line">{{ $organisation->organisation->australianBusinessNumber ?: '-' }}</div>
    </div>
</div>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Address</div>
        <div class="one-line">
            {{ $organisation->address->street ?? '' }}
            {{ $organisation->address->locality ?? '' }}
            {{ $organisation->address->state?->value ?? ''  }}
            {{ $organisation->address->postcode ?: '-'  }}    
       </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-3 mt-2">
        <div class="strong one-line text-muted">Court Details</div>
        <div class="one-line">{{ $organisation->courtdetail->description ?: '-' }}</div>
    </div>
</div>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Court State</div>
        <div class="one-line">{{ $organisation->courtdetail->state ?: '-' }}</div>
    </div>
 
    <div class="col-3 mt-2">
        <div class="strong one-line">Application Number</div>
        <div class="one-line">{{ $organisation->courtdetail->applicationNumber ?: '-' }}</div>
    </div>
 
    <div class="col-3 mt-2">
        <div class="strong one-line">Application Year</div>
        <div class="one-line">{{ $organisation->courtdetail->applicationYear ?: '-' }}</div>
    </div>
</div>

<hr class="mt-4 mb-4"/>

@endforeach
@endif
