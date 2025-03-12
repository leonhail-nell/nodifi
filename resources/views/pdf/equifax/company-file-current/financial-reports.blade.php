<h3>Financial Reports</h3>

<table class="table">
    <thead>
        <tr>
            <th style="width: 16.65%">Balance Date</th>
            <th style="width: 16.65%">Report Due</th>
            <th style="width: 16.65%">AGM Due</th>
            <th style="width: 16.65%">Extended AGM Due</th>
            <th style="width: 16.65%">AGM Held</th>
            <th style="width: 16.65%">Outstanding</th>
        </tr>
    </thead>
    <tbody>
    @foreach($financialReports as $report)
      <tr>
          <td>{{ $report->balancedDate?->format('d/m/Y') ?: '-' }}</td>
          <td>{{ $report->reportDueDate?->format('d/m/Y') ?: '-' }}</td>
          <td>{{ $report->agmDueDate?->format('d/m/Y') ?: '-' }}</td>
          <td>{{ $report->extendedAgmDueDate?->format('d/m/Y') ?: '-' }}</td>
          <td>{{ $report->agmHeldDate?->format('d/m/Y') ?: '-' }}</td>
          <td>{{ $report->outstanding ?: '-' }}</td>
      </tr>
    @endforeach
    </tbody>
</table><!-- /.table -->

@foreach($generalMessages as $message)
<div class="mt-2">
    <div>{{ $message }}</div>
</div>
@endforeach
