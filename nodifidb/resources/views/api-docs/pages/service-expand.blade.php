<div class="section">

	<div class="item">

		<h3 class="item-title">Expand</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The Expand service is an easy way to transform leads to full apps. This can be achieved via using the <code>run-expand</code> query in a <strong>patch</strong> request e.g. <code>leads/{lead id}?run-expand={slug}</code> where <code>{lead id}</code> is the id of the lead and <code>{slug}</code> is the slug for one of the predefined templates listed below.</p>
			<p>When this query is used, the API will build out the supporting records and relationships defined in the template. This will also map the existing lead fields to the corresponding fields in the <a href="<?php echo url(config('api.docs.path').'/help-glossary#fam') ?>">FAM</a> resources. This can be used in combination with the <code>include</code> query to retrieve the data for the additional records along with the application in the 1 request (see <a href="relationships" target="self">relationships</a> for more about that).
			
			<p>The list of available templates (for full apps) that we can expand to can be seen here <a href="<?php echo url(config('api.docs.path').'/service-template') ?>">templates</a></p>

			@include('api-docs.bits.resource-headers', ['data' => $data])

			<h4 id="resource-request">Requests</h4>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Method</th>
							<th>Endpoint</th>
							<th>Description</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><span class="resource-method">Patch</span></td>
							<td><span class="resource-endpoint"><code>leads/{id}?run-expand</code></span></td>
							<td><span class="resource-description">Expands the created leads into a full app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-patch-1">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Patch</span></td>
							<td><span class="resource-endpoint"><code>leads/{id}?run-expand&include=application</code></span></td>
							<td><span class="resource-description">Expands the created leads into a full app <b>and</b> includes the application in the response payload.</span></td>
							<td><a class="btn btn-tertiary" href="#example-patch-2">Go to Example</a></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-patch-1">
				<h6><span class="example-method">Patch</span> <code>leads/{id}?run-expand</code></span></h6>
				<p>

				Request body: N/A

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.leads.blade.patch-leads-expand')

				</p>

			</div>

			<div class="example" id="example-patch-2">
				<h6><span class="example-method">Patch</span> <code>leads/{id}?run-expand&include=application</code></span></h6>
				<p>

				Request body: N/A

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.leads.blade.patch-leads-expand-include')

				</p>

			</div>

		</div>

	</div>

</div>
