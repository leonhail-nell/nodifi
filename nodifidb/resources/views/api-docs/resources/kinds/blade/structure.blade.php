@foreach($parent_kinds as $parent_kind)
<ul>
	<li>
		<span class="kind-id-label">id:</span>
		<span class="kind-id-value">{{ $kind->id }}</span>
		<span class="kind-name-label">name:</span>
		<span class="kind-name-value">{{ $kind->name }}</span>
	</li>
</ul>
@endforeach