<div class="section-header">
  <h3>Share Holdings</h3>
</div>

@foreach($shareHoldings as $share)
  <div class="row">
      <div class="col-3 mt-2">
          <div class="strong one-line">Class Code</div>
          <div class="one-line">{{ $share->class ?: '-' }}</div>
      </div>
  
      <div class="col-3 mt-2">
          <div class="strong one-line">Number Held</div>
          <div class="one-line">{{ $share->numberHeld ?: '-' }}</div>
      </div>
  
      <div class="col-3 mt-2">
          <div class="strong one-line">Beneficially Owned</div>
          <div class="one-line">{{ $share->beneficiallyOwned->name ?: '-' }}</div> 
      </div>
    
      <div class="col-3 mt-2">
          <div class="strong one-line">Fully Paid</div>
          <div class="one-line">{{ $share->fullyPaid->name ?: '-' }}</div> 
      </div>
  </div>

  <h4>Members</h4>

  @php
    $individualMembers = $share->members->toCollection()->filter(fn($member) => $member->type->name === 'Individual');
  @endphp

  @foreach($individualMembers as $individual)
  <div class="strong one-line">{{ $individual->name ?: '-' }}</div>

  <div class="row  mb-4">
      <div class="col-3 mt-2">
          <div class="strong one-line">Type</div>
          <div class="one-line">{{ $individual->type->name ?: '-' }}</div>
      </div>

      <div class="col-3 mt-2">
          <div class="strong one-line">Joint Holder</div>
          <div class="one-line">{{ $individual->jointHolder->name ?: '-' }}</div>
      </div>

      <div class="col-3 mt-2"> 
          <div class="strong one-line">Address</div>
          <div>
            {{ $individual->address->street ?? '' }}
            {{ $individual->address->locality ?? '' }}
            {{ $individual->address->state->value ?? ''  }}
            {{ $individual->address->postcode ?: '-'  }}  
          </div>
      </div>
  </div>
  <hr class="mt-4 mb-4"/>
  @endforeach

  @php
    $organisations = $share->members->toCollection()->filter(fn($member) => $member->type->name === 'Organisation');
  @endphp

  @foreach($organisations as $organisation)

  <div class="strong one-line">{{ $organisation->organisation->memberName ?: '-' }}</div>

  <div class="row">
      <div class="col-3 mt-2">
          <div class="strong one-line">Type</div> 
          <div class="one-line">{{ $organisation->type->name ?: '-' }}</div>
      </div>

      <div class="col-3 mt-2"> 
          <div class="strong one-line">Joint Holder</div>
          <div class="one-line">{{ $organisation->jointHolder->name ?: '-' }}</div>
      </div>

      <div class="col-3 mt-2"> 
          <div class="strong one-line">{{ $organisation->organisation->numberHeading === 'ACN' ? 'ACN' : 'ABN' }}</div>
          <div class="one-line">{{ $organisation->organisation->number ?: '-' }}</div>
      </div>
  </div>

  <div class="row">
      <div class="col-3 mt-2">
          <div class="strong one-line">Address</div>
          <div >
            {{ $organisation->address->street ?? '' }}
            {{ $organisation->address->locality ?? '' }}
            {{ $organisation->address->state->value ?? ''  }}
            {{ $organisation->address->postcode ?: '-'  }}  
          </div>
      </div>
  </div>
  <hr class="mt-4 mb-4"/>
  @endforeach

@endforeach
