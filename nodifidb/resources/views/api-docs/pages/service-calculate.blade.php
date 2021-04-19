<div class="section">

	<div class="item">

		<h3 class="item-title">Calculate</h3>

		<div class="item-content">

			<h4>Description</h4>
			The calculate service can be used to create a flattened representation of key data of your application, which is then stored in the <a href="<?php echo url(config('api.docs.path').'/resource-calculations') ?>">calculations</a> resource.</p>
			
			<p>
			<p class="mt-4 mb-4">
				Key data stored includes (but is not limited to):
				<ul>
					<li>The record id of the primary applicant</li>
					<li>The total loan amount (once all purchases, deposits, trade-ins etc have been taken into account)</li>
				</ul>
			</p>
			
			<p>For a full list of calculated values, see the attributes list on the <a href="<?php echo url(config('api.docs.path').'/resource-calculations') ?>">calculations</a> resource page.</p>
			
			<p>The <code>run-calculate</code> query can be used in combination with other queries. For example when used with the <code>include</code> query, the request will calculate the application's data and return the calculations record with the resulting values stored as attributes e.g. <code>applications/{application_id}?run-calculate&include=calculations</code>
			
			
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
							<td><span class="resource-method">Get</span></td>
							<td><span
									class="resource-endpoint"><code>applications/{application_id}?run-calculate</code></span>
							</td>
							<td><span class="resource-description">Calculate the application's data</span></td>
							{{--  <td><a class="btn btn-tertiary" href="#example-run-calculate">Go to Example</a></td>  --}}
						</tr>

						<tr>
							<td><span class="resource-method">Get</span></td>
							<td><span
									class="resource-endpoint"><code>applications/{application_id}?run-calculate&include=calculations</code></span>
							</td>
							<td><span class="resource-description">Calculate the application's data and return the calculations record with the resulting values stored as attributes</span></td>
							{{--  <td><a class="btn btn-tertiary" href="#example-run-calculate-with-calculations">Go to Example</a></td>  --}}
						</tr>
						
						<tr>
							<td><span class="resource-method">Get</span></td>
							<td><span
									class="resource-endpoint"><code>applications?run-calculate&filter[calculations][primary-applicant-id]=999</code></span>
							</td>
							<td><span class="resource-description">Calculate the application's data and filter the results by the application's calculated primary applicant's id. This works just like any related resource filtering. The <code>[calculations]</code> is the name of the relationship on the requested resource <code>applications</code> and the <code>[primary-applicant-id]</code> is the field on the related resource. Read more about filtering on the <a href="<?php echo url(config('api.docs.path').'/filtering') ?>">filtering</a> page.</span></td>
							{{--  <td><a class="btn btn-tertiary" href="#example-run-calculate-with-calculations">Go to Example</a></td>  --}}
						</tr>
						
						<tr>
							<td><span class="resource-method">Get</span></td>
							<td><span
									class="resource-endpoint"><code>applications?run-calculate&filter[calculations][loan-amount]=10000</code></span>
							</td>
							<td><span class="resource-description">Same as above, but this time, filtering the results by the application's calculated loan amount.</span></td>
							{{--  <td><a class="btn btn-tertiary" href="#example-run-calculate-with-calculations">Go to Example</a></td>  --}}
						</tr>

					</tbody>
				</table>
			</div>

		</div>

	</div>

</div>