<h1>Shares</h1>

<table class="table">
    <thead>
        <tr>
            <th style="width: 40%">Name</th>
            <th style="width: 20%">Class</th>
            <th style="width: 20%">Number Held</th>
            <th style="width: 20%">Beneficially Owned</th>
        </tr>
    </thead>
    <tbody>

    @foreach($shareHoldings as $share)
          <tr>
            <td>{{ $share->member->name ?? '-' }}</td>
            <td>{{ $share->class ?? '-' }}</td>
            <td>{{ $share->numberHeld ?? '-' }}</td>
            <td>{{ $share->beneficiallyOwned ?? '-' }}</td>
        </tr>
    @endforeach

    </tbody>
</table><!-- /.table -->
