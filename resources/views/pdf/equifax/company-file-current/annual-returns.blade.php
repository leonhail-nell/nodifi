<div class="section-header">
  <h3>Annual Returns</h3>
</div>

<table class="table">
    <thead>
        <tr>
            <th style="width: 16.65%">Annual Return Year</th>
            <th style="width: 16.65%">Outstanding</th>
            <th style="width: 16.65%">Return Due Date</th>
            <th style="width: 16.65%">Extended Due Date</th>
            <th style="width: 16.65%">AGM Due</th>
            <th style="width: 16.65%">Extended AGM Due</th>
        </tr>
    </thead>
    <tbody>
    @foreach($annualReturns as $return)
      <tr>
          <td>{{ $return->annualReturnYear ?: '-' }}</td>
          <td>{{ $return->outstanding ?: '-' }}</td>
          <td>{{ $return->returnDueDate?->format('d/m/Y') ?: '-' }}</td>
          <td>{{ $return->extendedReturnDueDate?->format('d/m/Y') ?: '-' }}</td>
          <td>{{ $return->agmDueDate?->format('d/m/Y') ?: '-' }}</td>
          <td>{{ $return->extendedAgmDueDate?->format('d/m/Y') ?: '-' }}</td>
      </tr>
    @endforeach
    </tbody>
</table><!-- /.table -->


