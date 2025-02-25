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

    @php
      $members = $shareHoldings->toCollection()->flatMap(fn($share) => $share->members->toCollection());
    @endphp

    @foreach($members as $member)
      <tr>
        <td>{{ ($member->type->name === 'Organisation' ? $member->organisation->memberName : $member->name) ?: '-' }}</td>
        <td>{{ $member->class ?: '-' }}</td>
        <td>{{ $member->numberHeld ?: '-' }}</td>
        <td>{{ $member->beneficiallyOwned ?: '-' }}</td>
      </tr>
    @endforeach

    </tbody>
</table><!-- /.table -->
