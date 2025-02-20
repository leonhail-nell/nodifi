
<div class="row">
    <div class="col-6">
      <img src="{{  url('assets/lender/img/equifax.svg') }}" width="250">
    </div>
    <div class="col-6 text-right">
      <h1 class="title" style="font-size: 30px; line-height: 1; vertical-align: middle;">Company File Current</h1>
    </div>
</div>

<div class="row">
    <div class="col-12 mt-2">
        <div class="strong one-line">Legal Name</div>
        <div class="one-line">{{ $details?->registrySummary->legalName ?? '-' }}</div>
    </div>
</div>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">ABN</div>
        <div class="one-line">{{ $details?->registrySummary->abn ?? '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">ABN Supplied</div>
        <div class="one-line">{{ $details?->registrySummary->abnSuppliedDate ?? '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">ABN Status</div>
        <div class="one-line">{{ $details?->registrySummary->abnStatus ?? '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Entity Type Indicator</div>
        <div class="one-line">{{ $details?->registrySummary->entityTypeIndicator ?? '-' }}</div>
    </div>
</div>

<div class="row"> 
    <div class="col-3 mt-2">
        <div class="strong one-line">Business Address</div>
        <div class="one-line">
          {{ $details->registrySummary->businessAddress->street ?? '' }}
          {{ $details->registrySummary->businessAddress->locality ?? '' }}
          {{ $details->registrySummary->businessAddress->state ?? ''  }}
          {{ $details->registrySummary->businessAddress->postcode ?? ''  }}
        </div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Detail Type</div>
        <div class="one-line">{{ $details?->registrySummary->businessAddress->type ?? '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">GST Active From</div>
        <div class="one-line">-</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">External Administration Docs</div>
        <div class="one-line">{{ $details?->hasExternalAdminDocuments }}</div>
    </div>
</div>

@php
    $registeredOfficeAddress = $details?->addresses->toCollection()->firstWhere('type', 'Registered Office');
@endphp

<div class="row">
    <div class="col-12 mt-2">
        <div class="strong one-line">Registered Office Address</div>
        <div class="one-line">
          {{ $registeredOfficeAddress->street ?? '' }}
          {{ $registeredOfficeAddress->locality ?? '' }}
          {{ $registeredOfficeAddress->state->value ?? ''  }}
          {{ $registeredOfficeAddress->postcode ?? ''  }}  
        </div>
    </div>
</div>



