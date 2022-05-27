

<div class="section">

<!-- 	<h2 class="section-title">Getting Started</h2> -->

	<!-- item -->

	<div class="item" id="introduction">

		<h3 class="item-title">Services</h3>

		<div class="item-content">

			<p>Services are custom routes or queries that perform specific tasks. They include things like running quotes, fetching data from third-party proxy services (like Glasses Guide or ABN lookups) and useful tools to calculate and transform your finance application data.</p>

			<p>Services may be run via query on a resource, and/or directly via their dedicated route.</p>

			<ul>
				<li>When used via their dedicated route, they are found in the <code>run/</code> sub-path e.g. <code>run/{service}</code></li>
				<li>When used via their query, the query is prefixed with <code>run-</code> e.g. <code>applications/1?run-{service}</code>.</li>
			</ul>

			<h3 class="item-title">Examples</h3>

			<h4 class="item-title">Route Services</h3>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Example</th>
							<th>Description</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><span class="filter-example-request"><code>run/quote</code></span></td>
							<td><span class="filter-example-description">Runs the <code>quote</code> service on the request payload.</span></td>
						</tr>
						<tr>
							<td><span class="filter-example-request"><code>run/glasses-guide</code></span></td>
							<td><span class="filter-example-description">Runs the <code>glasses-guide</code> service on the request payload.</span></td>
						</tr>
						<tr>
							<td><span class="filter-example-request"><code>run/init-data</code></span></td>
							<td><span class="filter-example-description">Runs the <code>init-data</code> service on the request payload.</span></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4 class="item-title">Query Services</h3>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Example</th>
							<th>Description</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><span class="filter-example-request"><code>quote-settings/1?run-quote</code></span></td>
							<td><span class="filter-example-description">Runs the <code>quote</code> service on the <code>quote-settings</code> record where id is 1.</span></td>
						</tr>
						<tr>
							<td><span class="filter-example-request"><code>applications/1?run-quote</code></span></td>
							<td><span class="filter-example-description">Runs the <code>quote</code> service on the <code>applications</code> record where id is 1.</span></td>
						</tr>
						<tr>
							<td><span class="filter-example-request"><code>applications/1?run-calculate</code></span></td>
							<td><span class="filter-example-description">Runs the <code>calculate</code> service on the <code>applications</code> record where id is 1.</span></td>
						</tr>
						<tr>
							<td><span class="filter-example-request"><code>leads/1?run-expand="consumer-individual"</code></span></td>
							<td><span class="filter-example-description">Runs the <code>expand</code> service. with the "consumer-individual" setting, on the <code>leads</code> record where id is 1.</span></td>
						</tr>
						<tr>
							<td><span class="filter-example-request"><code>applications/1?run-init-statuses[flow]="b2c-consumer-asset-3"</code></span></td>
							<td><span class="filter-example-description">Runs the <code>init-statuses[flow]</code> service. with the "b2c-consumer-asset-3" setting, on the <code>applications</code> record where id is 1.</span></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4 class="item-title">More Info on Services</h3>

			<p>Each service is documented in detail on its page, found under the <strong>Services</strong> category in the left sidebar menu.</p>


		</div>

	</div>



</div>
