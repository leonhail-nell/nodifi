<h3>External Administration Documents</h3>

@if($documents->toCollection()->isNotEmpty())
<table class="table">
    <thead>
        <tr>
            <th style="width: 16.65%">ASIC Doc Number</th>
            <th style="width: 16.65%">Form</th>
            <th style="width: 16.65%">Pages</th>
            <th style="width: 16.65%">Received</th>
            <th style="width: 16.65%">Processed</th>
            <th style="width: 16.65%">Effective</th>
        </tr>
    </thead>
    <tbody>
        @foreach($documents as $document)
          <tr>
              <td>{{ $document->number ?? '-' }}</td>
              <td>{{ $document->formCode ?? '-' }}</td>
              <td>{{ $document->numberOfPages }}</td>
              <td>{{ $document->receivedDate?->format('d/m/Y') ?? '-' }}</td>
              <td>{{ $document->processedDate?->format('d/m/Y') ?? '-' }}</td>
              <td>{{ $document->effectiveDate?->format('d/m/Y') ?? '-' }}</td>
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
