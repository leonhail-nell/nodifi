

<div class="section">
	<div class="item" id="introduction">

		<h3 class="item-title">Bid PDF Generation</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The service generates a PDF of the application's bid. You can include the bid resource to see the <code>bid.file_url</code> to access the pdf.</p>
			<p>This is a <code>query service</code> which <b>only</b> runs on a <code>PATCH applications</code> resource request.</p>

			<h4 id="request">Sample request</h4>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Method</th>
							<th>Endpoint</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><span class="method">Patch</span></td>
							<td><span class="endpoint"><code>applications/1?run-bid&include=bid</code></span></td>
						</tr>
					</tbody>
				</table>
			</div>

			<p>

				<h5>Request Body:</h5>

				@include('api-docs.resources.applications.blade.simple-patch-request')

			</p>

			<p>

				<h5>Response:</h5>

				<pre>
					<code>
@include('api-docs.resources.services.bid')
					</code>
				</pre>

				<b>Notes:</b>

				<p>
					The only thing data you need to access the pdf is the <code>file_url</code>.
				</p>

			</p>
		</div>
	</div>
</div>
