<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>Operations for the {{ $data['resource']['plural'] }} service. There are a number of ways to run a quote. These are
				detailed in the <a href="#resource-request">requests</a> section.</p>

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
							<td><span class="resource-method">Post</span></td>
							<td><span class="resource-endpoint"><code>run/quote</code></span></td>
							<td><span class="resource-description">Runs a quote from a configuration supplied in the
									request body.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post">Go to Example</a></td>
						</tr>

						<tr>
							<td><span class="resource-method">Post</span></td>
							<td><span
									class="resource-endpoint"><code>quote-settings?run-quote&include=quote</code></span>
							</td>
							<td><span class="resource-description">Runs a quote from the values in the quote
									setting after its created</code>.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-quote-settings">Go to Example</a></td>
						</tr>

						<tr>
							<td><span class="resource-method">Get</span></td>
							<td><span
									class="resource-endpoint"><code>quote-settings/{id}?run-quote&include=quote</code></span>
							</td>
							<td><span class="resource-description">Runs a quote from the values existing in the quote
									setting specified by <code>{id}</code>.</span></td>
							<td><a class="btn btn-tertiary" href="#example-get-quote-setting">Go to Example</a></td>
						</tr>

						<tr>
							<td><span class="resource-method">Patch</span></td>
							<td><span
									class="resource-endpoint"><code>quote-settings/{id}?run-quote&include=quote</code></span>
							</td>
							<td><span class="resource-description">Runs a quote in the quote
									setting after its updated as specified by <code>{id}</code>.</span></td>
							<td><a class="btn btn-tertiary" href="#example-patch-quote-settings">Go to Example</a></td>
						</tr>

						<tr>
							<td><span class="resource-method">Get</span></td>
							<td><span
									class="resource-endpoint"><code>applications/{id}?run-quote&include=quote</code></span>
							</td>
							<td><span class="resource-description">Runs a quote from the values existing in the
									application and supporting FAM records, specified by <code>{id}</code>.</span></td>
							<td><a class="btn btn-tertiary" href="#example-get-application">Go to Example</a></td>
						</tr>

					</tbody>
				</table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-post">
				<h6><span class="example-method">Post</span> <code>run/quote</code></span></h6>
				<p>

					See sample request body in QuoteSetting Resource

				<pre>
					<code>
						@include('api-docs.resources.quotes.blade.post-request')
					</code>
				</pre>

				</p>

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				<pre>
					<code>
						@include('api-docs.resources.quotes.blade.response')
					</code>
				</pre>

				</p>

			</div>

			<div class="example" id="example-post-quote-settings">
				<h6><span class="example-method">Post</span>
					<code>quote-settings?run-quote&include=quote</code></span></h6>
				<p>

					See sample request body in QuoteSetting Resource

				</p>

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				<pre>
					<code>
						@include('api-docs.resources.quotes.blade.from-quote-settings')
					</code>
				</pre>

				</p>

			</div>

			<div class="example" id="example-get-quote-setting">
				<h6><span class="example-method">Get</span>
					<code>quote-settings/{id}?run-quote&include=quote</code></span></h6>
				<p>

					Request body: N/A

				</p>

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				<pre>
					<code>
						@include('api-docs.resources.quotes.blade.from-quote-settings')
					</code>
				</pre>

				</p>

			</div>

			<div class="example" id="example-patch-quote-settings">
				<h6><span class="example-method">Patch</span>
					<code>quote-settings/{id}?run-quote&include=quote</code></span></h6>
				<p>

					Request body: N/A

				</p>

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				<pre>
					<code>
						@include('api-docs.resources.quotes.blade.from-quote-settings')
					</code>
				</pre>

				</p>

			</div>

			<div class="example" id="example-get-application">
				<h6><span class="example-method">Get</span>
					<code>applications/{id}?run-quote&include=quote</code></span></h6>
				<p>

					Request body: N/A

				</p>

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				<pre>
					<code>
@include('api-docs.resources.quotes.blade.from-applications')
					</code>
				</pre>

				</p>

			</div>

		</div>

	</div>

</div>