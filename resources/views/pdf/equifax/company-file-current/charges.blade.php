<div class="section-header">
  <h3>Charges</h3>
</div>

@foreach($charges as $charge)
<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">ASIC Charge Number</div>
        <div class="one-line">{{ $charge->number ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Registered Date</div>
        <div class="one-line">{{ $charge->registeredDate?->format('d/m/Y') ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Created Date</div>
        <div class="one-line">{{ $charge->createdDate?->format('d/m/Y') ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Expiry Date</div>
        <div class="one-line">{{ $charge->expiryDate?->format('d/m/Y') ?: '-' }}</div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-3 mt-2">
        <div class="strong one-line">Pre ASIC Charge Number</div>
        <div class="one-line">{{ $charge->preAsicChargeNumber ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Charge Status</div>
        <div class="one-line">{{ $charge->chargeStatus ?: '-' }}</div>
    </div>
</div>
@endforeach

<table class="table">
    <thead>
        <tr>
            <th style="width: 30%">Charge Type</th>
            <th style="width: 70%">Description</th>
        </tr>
    </thead>
    <tbody>
      @foreach($charges as $charge)
        <tr>
            <td>{{ $charge->chargeType ?: '-' }}</td> 
            <td>{{ $charge->chargeTypeDescription ?: '-' }}</td>
        </tr>
      @endforeach
    </tbody>
</table><!-- /.table -->

<h4>Chargees</h4>
@php
  $chargees = $charges->toCollection()->flatMap(fn($charge) => $charge->chargees->toCollection());
@endphp

@foreach($chargees as $chargee)
@if($chargee->type->name === 'Individual')
<div class="strong one-line">{{ $chargee->chargeeName ?: '-' }}</div>
<div class="row">
    <div class="col-3 mt-2">
        <div class="strong one-line">Date of Birth</div>
        <div class="one-line">{{ $chargee->birthDetails->date?->format('d/m/Y') ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Suburb</div>
        <div class="one-line">{{ $chargee->birthDetails->locality ?: '-' }}</div>
    </div>

    <div class="col-3 mt-2"> 
        <div class="strong one-line">State or Country</div>
        <div class="one-line">{{ $chargee->birthDetails->state ?: '-' }}</div>
    </div>
</div>
@else
<div class="strong one-line">{{ $chargee->chargeeName ?: '-' }}</div>
<div class="row">
    <div class="col-3 mt-2"> 
        <div class="strong one-line">{{ $chargee->organisationNumberHeading }}</div>
        <div class="one-line">{{ $chargee->organisationNumber ?: '-' }}</div>
    </div>
</div>
@endif

<hr class="mt-4 mb-4"/>
@endforeach

<h4>Charge Documents</h4>
@php
  $chargeDocuments = $charges->toCollection()->flatMap(fn($charge) => $charge->documents->toCollection());
@endphp

@if($chargeDocuments->isNotEmpty())
<table class="table">
    <thead>
        <tr>
            <th style="width: 16.65%">ASIC Doc Number</th>
            <th style="width: 16.65%">Form</th>
            <th style="width: 16.65%">Pages</th>
            <th style="width: 16.65%">Lodged</th>
            <th style="width: 16.65%">Processed</th>
        </tr>
    </thead>
    <tbody>
    @foreach($chargeDocuments as $document)
        @if($document?->additionalDocuments->toCollection()->isNotEmpty())
          <tr>
            <td style="border: none">{{ $document->number ?: '-' }}</td>
            <td style="border: none">{{ $document->formCode ?: '-' }}</td>
            <td style="border: none">{{ $document->numberOfPages ?: '-' }}</td>
            <td style="border: none">{{ $document->lodgedDate?->format('d/m/Y') ?: '-' }}</td>
            <td style="border: none">{{ $document->processedDate?->format('d/m/Y') ?: '-' }}</td>
          </tr>
          <tr>
              <td style="border: none"></td>
              <td colspan="4" style="border: none">
                <div class="text-muted">Additional Documents</div>
              </td>
          </tr>
            @foreach($document?->additionalDocuments as $additionalDocument)
              <tr>
                  <td @if(!$loop->last) style="border: none" @endif></td>
                  <td class="text-sm">{{ $additionalDocument->subFormCode ?: '-' }}</td>
                  <td class="text-sm" colspan="3">{{ $additionalDocument->description ?: '-'  }}</td>
              </tr>
            @endforeach
          @else
            <tr>
                <td>{{ $document->number ?: '-' }}</td>
                <td>{{ $document->formCode ?: '-' }}</td>
                <td>{{ $document->numberOfPages ?: '-' }}</td>
                <td>{{ $document->lodgedDate?->format('d/m/Y') ?: '-' }}</td>
                <td>{{ $document->processedDate?->format('d/m/Y') ?: '-' }}</td>
            </tr>
          @endif
      @endforeach
    </tbody>
</table><!-- /.table -->
@else
<div class="row">
    <div class="col-12 mt-2">
        <div class="one-line">No documents.</div>
    </div>
</div> 
@endif
