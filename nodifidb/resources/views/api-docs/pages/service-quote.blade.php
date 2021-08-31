<div class="section">

	<div class="item">

		<h3 class="item-title">Quote</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>Operations for the quote service. There are a number of ways to run a quote. These are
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
							<td><span class="resource-method">Patch</span></td>
							<td><span
									class="resource-endpoint"><code>quote-settings/{id}?run-quote&include=quote</code></span>
							</td>
							<td><span class="resource-description">Runs a quote in the quote
									setting after its updated as specified by <code>{id}</code>.</span></td>
							<td><a class="btn btn-tertiary" href="#example-patch-quote-settings">Go to Example</a></td>
						</tr>

						<tr>
							<td><span class="resource-method">Patch</span></td>
							<td><span
									class="resource-endpoint"><code>applications/{id}?run-quote&include=quote</code></span>
							</td>
							<td><span class="resource-description">Runs a quote in the applications after its updated as specified by <code>{id}</code>. It gets its values from the application and supporting FAM records.</span></td>
							<td><a class="btn btn-tertiary" href="#example-get-application">Go to Example</a></td>
						</tr>

					</tbody>
				</table>
			</div>
			
			<h4 id="service-payload-attributes">Route Service Attributes</h4>
			
			<p>When the quote is run via the route service ( <code>run/quote</code> ) the request body must contain a payload of quote settings.</p>
			
			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm v-align-top">
					<thead>
						<tr>
							<th>Attribute</th>
							<th>Value</th>
							<th>Description</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td colspan="3" class="resource-table-subhead bg-dark">Required Attributes</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>loan-product</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td>
								<span class="resource-description">Categorisation of the loan.
									<br>
									Accepted values are:  
								
									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.loan_products')])
									
								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>amount-required</code></span></td>
							<td><span class="resource-value"><code>float</code></span></td>
							<td><span class="resource-description">Requested required loan amount ($).</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>term-requested</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td>
								<span class="resource-description">Requested loan term (months).
									<br>
									Accepted values are: 
								
									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.preferred_loan_terms')])
									
								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>balloon-requested</code></span></td>
							<td><span class="resource-value"><code>float</code></span></td>
							<td><span class="resource-description">Requested balloon amount ($).</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>payment-terms</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">
									Requested payment terms.
									<br>
									Accepted values are: 
									
									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.payment_terms')])
									
								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>payment-terms</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">
								Residential status of the primary person on the application.
								<br>
								Accepted values are: 
								
									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.residential_situations')])
									
								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>employment-type</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">
									Employment type for the primary person on the application.
									<br>
									Accepted values are: 
								
									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.employment_job_statuses')])
									
								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>credit-history</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">
									Credit history categorisation for the primary person on the application. 
									<br>
									Accepted values are: 
								
									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.credit_statuses')])
									
								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>comprehensive-credit-score</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td><span class="resource-description">Credit score for the primary person on the application.
								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>asset-type</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">
									Asset categorisation for the primary purchase on the application.
									<br>
									Accepted values are: 
								
									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.asset_types')])
									
								</span>
							</td>
						</tr>
						
						
						
						<! -- Conditionally Required Attributes -->
						
						<tr>
							<td colspan="3" class="resource-table-subhead bg-dark">Conditionally Required Attributes</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>business-income-verification-method</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td>
								<span class="resource-description">
								Income verification method for primary business.
								<br>
								Required if <code>loan-product == "Commercial Asset"</code>
								<br>
								Accepted values are:
								
									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.income_verification_methods')])
									
								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>asset-sub-type</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">
									Asset sub-categorisation for the primary purchase on the application.
									<br>
									
									Required if <code>asset-type == "Heavy Vehicle"</code> 
									<br>
									Accepted values are: 
									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.heavy_vehicle_sub_asset_types')])
									
									Required if <code>asset-type == "Agricultural Machinery"</code> 
									<br>
									Accepted values are: 
									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.agricultural_machinery_sub_asset_types')])
									
									Required if <code>asset-type == "Yellow Goods"</code> 
									<br>
									Accepted values are: 
									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.yellow_goods_sub_asset_types')])
									
									Required if <code>asset-type == "Other Equipment"</code> 
									<br>
									Accepted values are: 
									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.other_equipment_sub_asset_types')])
									
									Required if <code>asset-type == "Leisure Goods"</code> 
									<br>
									Accepted values are: 
									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.leisure_goods_sub_asset_types')])
									
								</span>
							</td>
						</tr>
						
						<! -- Optional Attributes -->
						
						<tr>
							<td colspan="3" class="resource-table-subhead bg-dark">Optional Attributes</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>aaa-bbb</code></span></td>
							<td><span class="resource-value"><code>enum</code></span></td>
							<td><span class="resource-description">aaaa</td>
						</tr>
						
						
					</tbody>
				</table>
			</div>
						
employment-type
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

			<div class="example" id="example-patch-quote-settings">
				<h6><span class="example-method">Patch</span>
					<code>quote-settings/{id}?run-quote&include=quote</code></span></h6>
				<p>

					Request body:

					@include('api-docs.resources.quote-settings.blade.empty-attributes-request-body')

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
				<h6><span class="example-method">Patch</span>
					<code>applications/{id}?run-quote&include=quote</code></span></h6>
				<p>

					Request body:

					@include('api-docs.resources.applications.blade.empty-attributes-request-body')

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