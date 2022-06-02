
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
			@unless (empty($data))
				@foreach ($data as $header)
					<tr>
						<td><span class="resource-header-key">{{ $header['header'] }}</span></td>
						<td><span class="resource-header-value"><code>{{ $header['value'] }}</code></span></td>
						<td><span class="resource-header-description">{!! $header['description'] !!}</span></td>
					</tr>
				@endforeach
			@endforelse
		</tbody>
	</table>
</div>
