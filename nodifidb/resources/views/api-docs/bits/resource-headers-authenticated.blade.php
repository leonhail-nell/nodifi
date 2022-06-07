
{{-- <h6><strong>As Authenticated User</strong></h6> --}}

<div class="table-responsive mb-5">
	<table class="table table-striped table-sm">
		<thead>
			<tr>
				<th>Key</th>
				<th>Value</th>
				<th>Description</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td><span class="resource-header-key">Authorization</span></td>
				<td><span class="resource-header-value"><code>Bearer {token}</code></span></td>
				<td><span class="resource-header-description">The bearer token as supplied using the authentication endpoint.</span></td>
			</tr>
			<tr>
				<td><span class="resource-header-key">Content-Type</span></td>
				<td><span class="resource-header-value"><code>application/json</code></span></td>
				<td><span class="resource-header-description">Must be <code>application/json</code></span></td>
			</tr>
			<tr>
				<td><span class="resource-header-key">Accept</span></td>
				<td><span class="resource-header-value"><code>application/json</code></span></td>
				<td><span class="resource-header-description">Must be <code>application/json</code></span></td>
			</tr>
			@unless (empty($data['headers'] ?? []))
				@foreach ($data['headers'] as $header)
					<tr>
						<td><span class="resource-header-key">{{ $header['header'] ?? null }}</span></td>
						<td><span class="resource-header-value"><code>{{ $header['value'] ?? null }}</code></span></td>
						<td><span class="resource-header-description">{!! $header['description'] ?? null !!}</span></td>
					</tr>
				@endforeach
			@endforelse
		</tbody>
	</table>
</div>
