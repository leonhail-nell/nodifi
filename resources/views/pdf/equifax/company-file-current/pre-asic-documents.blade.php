<h3>Pre-ASIC Documents</h3>

@if($documents->toCollection()->isNotEmpty())
<table class="table">
    <thead>
        <tr>
            <th style="width: 20%">ASIC Doc Number</th>
            <th style="width: 30%">Form</th>
            <th style="width: 20%">Received</th>
            <th style="width: 15%">State</th>
            <th style="width: 15%">Document Status</th>
        </tr>
    </thead>
    <tbody>
    @foreach($documents as $document)
      <tr>
          <td>{{ $document->number ?: '-' }}</td>
          <td>{{ $document->formCode ?: '-' }}</td>
          <td>{{ $document->receivedDate?->format('d/m/Y') ?: '-' }}</td>
          <td>{{ $document->state->name ?: '-' }}</td>
          <td>{{ $document->status ?: '-' }}</td>
      </tr>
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
