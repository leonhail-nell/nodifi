<div class="section-header">
  <h3>Share Holdings</h3>
</div>

@foreach($shareHoldings as $share)
<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Class Code</div>
        <div class="one-line">{{ $share->class ?? '-' }}</div>
    </div>
 
    <div class="col-3 mt-2">
        <div class="strong one-line">Number Held</div>
        <div class="one-line">{{ $share->numberHeld ?? '-' }}</div>
    </div>
 
    <div class="col-3 mt-2">
        <div class="strong one-line">Beneficially Owned</div>
        <div class="one-line">{{ $share->beneficiallyOwned->name ?? '-' }}</div> 
    </div>
  
    <div class="col-3 mt-2">
        <div class="strong one-line">Fully Paid</div>
        <div class="one-line">{{ $share->fullyPaid->name ?? '-' }}</div> 
    </div>
</div>
@endforeach

<h4>Members</h4>

@php
  $individualMembers = $shareHoldings->toCollection()->filter(fn($share) => $share->member->type->name === 'Individual');
@endphp

@foreach($individualMembers as $individual)
<div class="strong one-line">{{ $individual->member->name ?? '-' }}</div>

<div class="row  mb-4">
    <div class="col-3 mt-2">
        <div class="strong one-line">Type</div>
        <div class="one-line">{{ $individual->member->type->name ?? '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Joint Holder</div>
        <div class="one-line">{{ $individual->member->jointHolder->name ?? '-' }}</div>
    </div>

    <div class="col-3 mt-2"> 
        <div class="strong one-line">Address</div>
        <div class="one-line">
          {{ $individual->member->address->street ?? '' }}
          {{ $individual->member->address->locality ?? '' }}
          {{ $individual->member->address->state->value ?? ''  }}
          {{ $individual->member->address->postcode ?? ''  }}  
        </div>
    </div>
</div>
<hr class="mt-4 mb-4"/>
@endforeach

@php
  $organisations = $shareHoldings->toCollection()->filter(fn($share) => $share->member->type->name === 'Organisation');
@endphp

@foreach($organisations as $organisation)

<div class="strong one-line">{{ $organisation->member->name }}</div>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Type</div> 
        <div class="one-line">{{ $organisation->member->type->name ?? '-' }}</div>
    </div>

    <div class="col-3 mt-2"> 
        <div class="strong one-line">Joint Holder</div>
        <div class="one-line">{{ $organisation->member->jointHolder->name ?? '-' }}</div>
    </div>

    <div class="col-3 mt-2"> 
        <div class="strong one-line">ACN</div>
        <div class="one-line">{{ $organisation->member->organisation->number ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2"> 
        <div class="strong one-line">ABN</div>
        <div class="one-line">{{ $organisation->member->organisation->australianBusinessNumber ?: '-' }}</div>
    </div>
</div>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Address</div>
        <div class="one-line">
          {{ $organisation->member->address->street ?? '' }}
          {{ $organisation->member->address->locality ?? '' }}
          {{ $organisation->member->address->state->value ?? ''  }}
          {{ $organisation->member->address->postcode ?? ''  }}  
        </div>
    </div>
</div>
<hr class="mt-4 mb-4"/>
@endforeach
