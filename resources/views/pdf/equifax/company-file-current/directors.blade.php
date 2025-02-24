<h1>Directors</h1>

<table class="table">
    <thead>
        <tr>
            <th style="width: 70%">Name</th>
            <th style="width: 23%">Appointed</th>
        </tr>
    </thead>
    <tbody>

    @php
      $directors = $officers->filter(fn($officer) => $officer->role === 'Director');
    @endphp
    
    @foreach($directors as $director)
        <tr>
            <td>{{ $director->name }}</td>
            <td>{{ $director->appointmentDate?->format('d/m/Y') ?: '-' }}</td>
        </tr>
    @endforeach

    </tbody>
</table><!-- /.table -->
