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
							<td><span class="resource-endpoint"><code>quote-settings?run-quote&include=quote</code></span>
							</td>
							<td><span class="resource-description">Runs a quote from the values in the quote
									setting after its created</code>.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-quote-settings">Go to Example</a></td>
						</tr>

						<tr>
							<td><span class="resource-method">Patch</span></td>
							<td><span class="resource-endpoint"><code>quote-settings/{id}?run-quote&include=quote</code></span>
							</td>
							<td><span class="resource-description">Runs a quote in the quote
									setting after its updated as specified by <code>{id}</code>.</span></td>
							<td><a class="btn btn-tertiary" href="#example-patch-quote-settings">Go to Example</a></td>
						</tr>

						<tr>
							<td><span class="resource-method">Patch</span></td>
							<td><span class="resource-endpoint"><code>applications/{id}?run-quote&include=quote</code></span>
							</td>
							<td><span class="resource-description">Runs a quote in the applications after its updated as specified by <code>{id}</code>. It gets its values from the application and supporting <a href="help-glossary#fam">FAM</a> records.</span></td>
							<td><a class="btn btn-tertiary" href="#example-get-application">Go to Example</a></td>
						</tr>

					</tbody>
				</table>
			</div>

			<!-- Attributes -->

			<h4 id="attributes">Attributes</h4>

			<p class="mb-3">When the quote is run via the route service ( <code>run/quote</code> ) the request body must contain a payload of quote settings.</p>

			<p class="mb-3">The quote settings are represented as attributes and fall under 3 categories</p>
			<ul class="mb-6">
				<li><a href="#required-attributes" target="_self">Required Attributes</a> - must be defined in request payload.</li>
				<li><a href="#conditionally-required-attributes" target="_self">Conditionally Required Attributes</a> - must be defined in request payload when conditions are met and should not be defined in request payload when conditions are not met. Conditions are respective to each conditional attribute.</li>
				<li><a href="#optional-attributes" target="_self">Optional Attributes</a> - not required to be defined in request payload.</li>
			</ul>

			<div class="alert alert-primary" role="alert">
				<h4>Quote Accuracy</h4>
				<p class="mb-0">While the <a href="#optional-attributes" target="_self">Optional Attributes</a> are not required, including them in the payload will increase the accuracy of the quote.</p>
			</div>

			<p>The attributes for each category are detailed below.</p>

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

						<!-- Required Attributes -->

						<tr>
							<td colspan="3" class="resource-table-subhead bg-dark" id="required-attributes">Required Attributes</td>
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
							<td><span class="resource-attribute"><code>credit-score-range</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td><span class="resource-description">The comprehensive credit score for the primary person on the application.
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

									Note: The <code>sub-asset-type</code> field is conditional on this field's value. See <a href="#conditionally-required-attributes" target="_self">Conditionally Required Attributes</a> for details.
								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>vendor-type</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">
									Vendor type for the primary purchase on the application.
									<br>
									Accepted values are:

									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.sale_types')])

								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>vehicle-condition</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">
									Vehicle condition for the primary purchase on the application.
									<br>
									Accepted values are:

									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.conditions')])

								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>vehicle-year</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td><span class="resource-description">
									Year of manufacture for the primary purchase on the application (YYYY).
								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>requested-broker-fee</code></span></td>
							<td><span class="resource-value"><code>float</code></span></td>
							<td>
								<span class="resource-description">Requested broker fee ($).</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>residential-status</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">
									Residential status for the primary person on the application.
									<br>
									Accepted values are:

									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.residential_situations')])

								</span>
							</td>
						</tr>


						<!-- Conditionally Required Attributes -->

						<tr>
							<td colspan="3" class="resource-table-subhead bg-dark" id="conditionally-required-attributes">Conditionally Required Attributes</td>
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
							<td><span class="resource-attribute"><code>sub-asset-type</code></span></td>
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
						<tr>
							<td><span class="resource-attribute"><code>requested-writing-rate</code></span></td>
							<td><span class="resource-value"><code>float</code></span></td>
							<td>
								<span class="resource-description">Requested writing rate (%).</span>
								<br>
								Required if <code>loan-product == "Commercial Asset"</code>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>customer-discount-rate</code></span></td>
							<td><span class="resource-value"><code>float</code></span></td>
							<td>
								<span class="resource-description">Customer discount rate (%).</span>
								<br>
								Required if <code>loan-product == "Consumer Asset"</code>
							</td>
						</tr>

						<!-- Optional Attributes -->

						<tr>
							<td colspan="3" class="resource-table-subhead bg-dark" id="optional-attributes">Optional Attributes</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>nvic</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">NVIC for the primary purchase on the application.</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>trade-low</code></span></td>
							<td><span class="resource-value"><code>float</code></span></td>
							<td><span class="resource-description">Trade low value for the primary purchase on the application ($).</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>trade-value</code></span></td>
							<td><span class="resource-value"><code>float</code></span></td>
							<td><span class="resource-description">Trade value for the primary purchase on the application ($).</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>retail-value</code></span></td>
							<td><span class="resource-value"><code>float</code></span></td>
							<td><span class="resource-description">Retail value for the primary purchase on the application ($).</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>dealer-retail</code></span></td>
							<td><span class="resource-value"><code>float</code></span></td>
							<td><span class="resource-description">Dealer retail value for the primary purchase on the application ($).</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>vehicle-rrp</code></span></td>
							<td><span class="resource-value"><code>float</code></span></td>
							<td><span class="resource-description">Recommended retail price for the primary purchase on the application ($).</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>term-current-employment</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td><span class="resource-description">The duration of current employment for the primary person on the application (months).</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>previous-bankrupt</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td>
								<span class="resource-description">The previous bankruptcy status for the primary person on the application e.g. has the person ever been bankrupt?
									<br>
									Accepted values are:
									@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.boolean')])
								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>abn-registered-term</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td>
								<span class="resource-description">The duration that the primary business on the application has had a registered abn (months).
									<br>
									Note: this will only affect the quote if <code>loan-product == "Commercial Asset"</code>
								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>gst-registered-term</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td>
								<span class="resource-description">The duration that the primary business on the application has been registered fo GST (months).
									<br>
									Note: this will only affect the quote if <code>loan-product == "Commercial Asset"</code>
								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>gap-between-jobs</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td><span class="resource-description">The duration between current employment and previous employment for the primary person on the application (weeks).</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>deposit</code></span></td>
							<td><span class="resource-value"><code>float</code></span></td>
							<td><span class="resource-description">The deposit on the primary purchase on the application ($).</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>vehicle-purchase-price</code></span></td>
							<td><span class="resource-value"><code>float</code></span></td>
							<td><span class="resource-description">The purchase price of the primary purchase on the application ($).</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>payout-amount</code></span></td>
							<td><span class="resource-value"><code>float</code></span></td>
							<td><span class="resource-description">The payout amount of the primary purchase on the application ($).</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>trade-in-amount</code></span></td>
							<td><span class="resource-value"><code>float</code></span></td>
							<td><span class="resource-description">The trade-in amount of the primary purchase on the application ($).</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>term-previous-employment</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td><span class="resource-description">The duration of previous employment for the primary person on the application (months).</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>term-current-residential</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td><span class="resource-description">The duration of occupancy at the current address for the primary person on the application (months).</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>term-previous-residential</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td><span class="resource-description">The duration of occupancy at the previous address for the primary person on the application (months).</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>client-age</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td><span class="resource-description">The age of the primary person on the application (years).</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>date-of-birth</code></span></td>
							<td><span class="resource-value"><code>date</code></span></td>
							<td><span class="resource-description">The date of birth of the primary person on the application (YYYY-MM-DD).</td>
						</tr>


					</tbody>
				</table>
			</div>

			<!-- Lender Keys -->
			<div class="table-responsive mb-5">

				<h4 id="lender" style="margin-bottom:40px;">Lenders</h4>

				<p>When running the quote via query service on the <code>applications</code> resource ( <code>applications/{id}?run-quote&include=quote</code> ), lender keys should be defined on what lenders will be included in the quotation. Response will be according to the list of lenders selected from the request. </p>

				<p>Every lender has performance costs that will slow down the process of fetching the quotation. If the Performance Cost is “Yes”, expect that it will take time to process your request.</p>
				<div class="table-wrapper overflow-auto  mb-5">
					<div class="table-responsive">
						<table class="table table-striped table-sm v-align-top">
							<thead>
								<tr>
									<th>Lender Key</th>
									<th>Performance Cost
									</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td><span class="lender-key"><code>nod-asset-anz-edge</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-anz-other-wheels</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-macquarie</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-pepper</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-metro</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-capital</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-first-mac</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-nab</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-westpac</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-plenti</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-pepper-consumer</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-liberty</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-ammf</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-afs</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-latitude</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-wisr-auto</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-asset-resimac</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>nod-personal-wisr</code></span></td>
									<td><span class="lender-performance-cost">No</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>api-personal-society-one</code></span></td>
									<td><span class="lender-performance-cost">Yes</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>api-personal-plenti</code></span></td>
									<td><span class="lender-performance-cost">Yes</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>api-personal-now-finance</code></span></td>
									<td><span class="lender-performance-cost">Yes</span></td>
								</tr>
								<tr>
									<td><span class="lender-key"><code>api-asset-plenti</code></span></td>
									<td><span class="lender-performance-cost">Yes</span></td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>

			<h4 id="mapping" style="margin-bottom:40px;">Mapping</h4>

			<h3 id="mapping-from-applications">Mapping from Applications</h3>

			<p>As mentioned in the <strong>Requests</strong> section, when the quote is run via the query service on the <code>applications</code> resource ( <code>applications/{id}?run-quote&include=quote</code> ) the service gets the data from the application's <a href="help-glossary#fam">FAM</a> records and maps these values into attributes needed to produce a quote. This means that the attributes do not need to be defined in the request payload.</p>

			<p>The rules of <a href="#required-attributes" target="_self">required attributes</a>, <a href="#conditionally-required-attributes" target="_self">conditionally required attributes</a> and <a href="#optional-attributes" target="_self">optional attributes</a> still apply, so if these fields are required in the payload on the route service, then their mapped values are required to be populated in the <a href="help-glossary#fam">FAM</a> records on the query service.</p>

			<div class="table-wrapper overflow-auto  mb-5">

				<div class="table-responsive" style="min-width: 1400px;">
					<table class="table table-striped table-sm v-align-top">
						<thead>
							<tr>
								<th>FAM Resource</th>
								<th>FAM Record (keyword)</th>
								<th>FAM Field</th>
								<th>Quote Attribute</th>
								<th>Description</th>
							</tr>
						</thead>
						<tbody>

							<!-- Businesses -->

							<tr>
								<td colspan="5" class="resource-table-subhead bg-dark" id="fam-mapping-businesses">Businesses</td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>businesses</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-business"><code>primary-business</code></a></span></td>
								<td><span class="resource-fam-field"><code>income-verification-method</code></span></td>
								<td><span class="resource-quote-attribute"><code>business-income-verification-method</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>businesses</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-business"><code>primary-business</code></a></span></td>
								<td><span class="resource-fam-field">See description.</span></td>
								<td><span class="resource-quote-attribute"><code>abn-registered-term</code></span></td>
								<td>
									<span class="resource-description">
										<code>abn-registered-term</code> maps from the <code>date-registered-abn</code> field.
										<br>
										Mapping logic:
										<br>
										<pre><code>
// get days from dates
days = today - primary-business.date-registered-abn
// convert days to months
return days / 365 * 12
</code></pre>
									</span>
								</td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>businesses</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-business"><code>primary-business</code></a></span></td>
								<td><span class="resource-fam-field">See description.</span></td>
								<td><span class="resource-quote-attribute"><code>gst-registered-term</code></span></td>
								<td>
									<span class="resource-description">
										<code>gst-registered-term</code> maps from the <code>date-registered-gst</code> field.
										<br>
										Mapping logic:
										<br>
										<pre><code>
// get days from dates
days = today - primary-business.date-registered-gst
// convert days to months
return days / 365 * 12
</code></pre>
									</span>
								</td>
							</tr>

							<!-- Incomes -->

							<tr>
								<td colspan="5" class="resource-table-subhead bg-dark" id="fam-mapping-incomes">Incomes</td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>incomes</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-person-current-income"><code>primary-person-current-income</code></a></span></td>
								<td><span class="resource-fam-field"><code>employment-job-status</code></span></td>
								<td><span class="resource-quote-attribute"><code>employment-type</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>incomes</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-person-current-income"><code>primary-person-current-income</code></a></span></td>
								<td><span class="resource-fam-field">See description.</span></td>
								<td><span class="resource-quote-attribute"><code>term-current-employment</code></span></td>
								<td>
									<span class="resource-description">
										<code>term-current-employment</code> mapping prioritises the more accurate dates data if available. Else, it will use the estimated field value.
										<br>
										Mapping logic:
										<br>
										<pre><code>
x = primary-person-current-income
if (x.start-date != null && x.end-date != null) {
	// get days from dates
	days = x.end-date - x.start-date 
	// convert days to months
	return days / 365 * 12
} else {
	return x.estimated-term-in-months
}
</code></pre>
									</span>
								</td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>incomes</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-person-previous-income"><code>primary-person-previous-income</code></a></span></td>
								<td><span class="resource-fam-field"><code>estimated-gap-before-in-weeks</code></span></td>
								<td><span class="resource-quote-attribute"><code>gap-between-jobs</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>incomes</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-person-previous-income"><code>primary-person-previous-income</code></a></span></td>
								<td><span class="resource-fam-field">See description.</span></td>
								<td><span class="resource-quote-attribute"><code>term-previous-employment</code></span></td>
								<td>
									<span class="resource-description">
										<code>term-previous-employment</code> mapping prioritises the more accurate dates data if available. Else, it will use the estimated field value.
										<br>
										Mapping logic:
										<br>
										<pre><code>
x = primary-person-previous-income
if (x.start-date != null && x.end-date != null) {
	// get days from dates
	days = x.end-date - x.start-date 
	// convert days to months
	return days / 365 * 12
} else {
	return x.estimated-term-in-months
}
</code></pre>
									</span>
								</td>
							</tr>

							<!-- Loans -->

							<tr>
								<td colspan="5" class="resource-table-subhead bg-dark" id="fam-mapping-loans">Loans</td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>loans</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#loan"><code>loan</code></a></span></td>
								<td><span class="resource-fam-field">See description.</span></td>
								<td><span class="resource-quote-attribute"><code>loan-product</code></span></td>
								<td>
									<span class="resource-description">
										<code>loan-product</code> maps from the <code>loans</code> record's related <code>kinds</code> record's <code>id</code>.
										<br>
										Mapping logic:
										<br>
										<pre><code>
if (loan.kind.id == "2-5") {
	// is "Individual" loan kind
	return "Consumer Asset"
} else {
	return "Commercial Asset"
}
</code></pre>
									</span>
								</td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>loans</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#loan"><code>loan</code></a></span></td>

								{{-- Note: Planned FAM field change  "requested-payment-terms" --}}
								<td><span class="resource-fam-field"><code>quoted-payment-terms</code></span></td>

								<td><span class="resource-quote-attribute"><code>payment-terms</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>loans</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#loan"><code>loan</code></a></span></td>
								<td><span class="resource-fam-field"><code>sale-type</code></span></td>
								<td><span class="resource-quote-attribute"><code>vendor-type</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>loans</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#loan"><code>loan</code></a></span></td>
								<td><span class="resource-fam-field"><code>requested-broker-fee</code></span></td>
								<td><span class="resource-quote-attribute"><code>requested-broker-fee</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>loans</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#loan"><code>loan</code></a></span></td>
								<td><span class="resource-fam-field"><code>requested-broker-fee</code></span></td>
								<td><span class="resource-quote-attribute"><code>requested-broker-fee</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>loans</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#loan"><code>loan</code></a></span></td>
								<td><span class="resource-fam-field"><code>requested-writing-rate</code></span></td>
								<td><span class="resource-quote-attribute"><code>requested-writing-rate</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>loans</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#loan"><code>loan</code></a></span></td>
								<td><span class="resource-fam-field"><code>customer-discount-rate</code></span></td>
								<td><span class="resource-quote-attribute"><code>customer-discount-rate</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>

							<!-- Occupancies -->

							<tr>
								<td colspan="5" class="resource-table-subhead bg-dark" id="fam-mapping-occupancies">Occupancies</td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>occupancies</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-person-current-occupancy"><code>primary-person-current-occupancy</code></a></span></td>
								<td><span class="resource-fam-field"><code>residential-situation</code></span></td>
								<td><span class="resource-quote-attribute"><code>residential-status</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>occupancies</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-person-current-occupancy"><code>primary-person-current-occupancy</code></a></span></td>
								<td><span class="resource-fam-field">See description.</span></td>
								<td><span class="resource-quote-attribute"><code>term-current-residential</code></span></td>
								<td>
									<span class="resource-description">
										<code>term-current-residential</code> mapping prioritises the more accurate dates data if available. Else, it will use the estimated field value.
										<br>
										Mapping logic:
										<br>
										<pre><code>
x = primary-person-current-occupancy
if (x.start-date != null && x.end-date != null) {
	// get days from dates
	days = x.end-date - x.start-date 
	// convert days to months
	return days / 365 * 12
} else {
	return x.estimated-term-in-months
}
</code></pre>
									</span>
								</td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>occupancies</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-person-previous-occupancy"><code>primary-person-previous-occupancy</code></a></span></td>
								<td><span class="resource-fam-field">See description.</span></td>
								<td><span class="resource-quote-attribute"><code>term-previous-residential</code></span></td>
								<td>
									<span class="resource-description">
										<code>term-previous-residential</code> mapping prioritises the more accurate dates data if available. Else, it will use the estimated field value.
										<br>
										Mapping logic:
										<br>
										<pre><code>
x = primary-person-previous-occupancy
if (x.start-date != null && x.end-date != null) {
	// get days from dates
	days = x.end-date - x.start-date 
	// convert days to months
	return days / 365 * 12
} else {
	return x.estimated-term-in-months
}
</code></pre>
									</span>
								</td>
							</tr>

							<!-- People -->

							<tr>
								<td colspan="5" class="resource-table-subhead bg-dark" id="fam-mapping-people">People</td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>people</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-person"><code>primary-person</code></a></span></td>
								<td><span class="resource-fam-field">See description.</span></td>
								<td><span class="resource-quote-attribute"><code>client-age</code></span></td>
								<td>
									<span class="resource-description">
										<code>client-age</code> maps from the <code>date-of-birth</code> field.
										<br>
										Mapping logic:
										<br>
										<pre><code>
// get days from dates
days = today - primary-person.date-of-birth
// convert days to years
return days / 365
</code></pre>
									</span>
								</td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>people</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-person"><code>primary-person</code></a></span></td>
								<td><span class="resource-fam-field"><code>date-of-birth</code></span></td>
								<td><span class="resource-quote-attribute"><code>date-of-birth</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>people</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-person"><code>primary-person</code></a></span></td>
								<td><span class="resource-fam-field"><code>credit-status</code></span></td>
								<td><span class="resource-quote-attribute"><code>credit-history</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>people</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-person"><code>primary-person</code></a></span></td>
								<td><span class="resource-fam-field"><code>comprehensive-credit-score</code></span></td>
								<td><span class="resource-quote-attribute"><code>credit-score-range</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>people</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#primary-person"><code>primary-person</code></a></span></td>
								<td><span class="resource-fam-field"><code>previous-bankrupt</code></span></td>
								<td><span class="resource-quote-attribute"><code>previous-bankrupt</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>

							<!-- Purchases -->

							<tr>
								<td colspan="5" class="resource-table-subhead bg-dark" id="fam-mapping-businesses">Purchases</td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>purchases</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#purchase"><code> purchase</code></a></span></td>

								{{-- Note: Planned FAM field change to  "requested-required-loan-amount" --}}
								<td><span class="resource-fam-field"><code>required-loan-amount</code></span></td>

								<td><span class="resource-quote-attribute"><code>amount-required</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>purchases</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#purchase"><code> purchase</code></a></span></td>

								{{-- Note: Planned FAM field change  "requested-term-months" --}}
								<td><span class="resource-fam-field"><code>quoted-term-months</code></span></td>

								<td><span class="resource-quote-attribute"><code>term-requested</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>purchases</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#purchase"><code> purchase</code></a></span></td>

								{{-- Note: Planned FAM field change  "requested-balloon" --}}
								<td><span class="resource-fam-field"><code>quoted-balloon</code></span></td>

								<td><span class="resource-quote-attribute"><code>balloon-requested</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>purchases</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#purchase"><code> purchase</code></a></span></td>
								<td><span class="resource-fam-field">See description.</span></td>
								<td><span class="resource-quote-attribute"><code>asset-type</code></span></td>
								<td>
									<span class="resource-description">
										<code>asset-type</code> is mapped from the <code>purchase.kind</code> relationship.
										<br>
										Mapping logic:
										<pre><code>
if (!purchase.kind.children) {
	// purchase.kind is a lowest-depth-kind
	return purchase.kind.parent.name 
} else {
	return purchase.kind.name 
}
</code></pre>
									</span>
								</td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>purchases</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#purchase"><code> purchase</code></a></span></td>
								<td><span class="resource-fam-field">See description.</span></td>
								<td><span class="resource-quote-attribute"><code>sub-asset-type</code></span></td>
								<td>
									<span class="resource-description">
										<code>sub-asset-type</code> is mapped from the <code>purchase.kind</code> relationship.
										<br>
										Mapping logic:
										<pre><code>
if (!purchase.kind.children) {
	// purchase.kind is a lowest-depth-kind
	return purchase.kind.name 
} 
</code></pre>
									</span>
								</td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>purchases</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#purchase"><code> purchase</code></a></span></td>
								<td><span class="resource-fam-field"><code>condition</code></span></td>
								<td><span class="resource-quote-attribute"><code>vehicle-condition</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>purchases</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#purchase"><code> purchase</code></a></span></td>
								<td><span class="resource-fam-field"><code>year-of-manufacture</code></span></td>
								<td><span class="resource-quote-attribute"><code>vehicle-year</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>purchases</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#purchase"><code> purchase</code></a></span></td>
								<td><span class="resource-fam-field"><code>nvic</code></span></td>
								<td><span class="resource-quote-attribute"><code>nvic</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>purchases</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#purchase"><code> purchase</code></a></span></td>
								<td><span class="resource-fam-field"><code>cash-deposit</code></span></td>
								<td><span class="resource-quote-attribute"><code>deposit</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>purchases</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#purchase"><code> purchase</code></a></span></td>
								<td><span class="resource-fam-field"><code>purchase-price</code></span></td>
								<td><span class="resource-quote-attribute"><code>vehicle-purchase-price</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>purchases</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#purchase"><code> purchase</code></a></span></td>
								<td><span class="resource-fam-field"><code>payout-amount</code></span></td>
								<td><span class="resource-quote-attribute"><code>payout-amount</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>
							<tr>
								<td><span class="resource-fam-resource"><code>purchases</code></span></td>
								<td><span class="resource-fam-record"><a href="keywords#purchase"><code> purchase</code></a></span></td>
								<td><span class="resource-fam-field"><code>trade-in-amount</code></span></td>
								<td><span class="resource-quote-attribute"><code>trade-in-amount</code></span></td>
								<td><span class="resource-description"></span></td>
							</tr>


							{{--

							// note: these fields need to be added to the purchases record before we can map them
							
							trade-low
							trade-value
							retail-value
							dealer-retail
							vehicle-rrp
							
							--}}

						</tbody>
					</table>
				</div>

			</div>

			<h3 id="mapping-from-quote-settings">Mapping from Quote Settings</h3>

			<p>As mentioned in the <strong>Requests</strong> section, when the quote is run via the query service on a <code>quote-settings</code> resource ( <code>quote-settings/{id}?run-quote</code> ) the service gets the data from the <code>quote-settings</code> record and maps these values into the attributes needed to produce a quote. This means that the attributes do not need to be defined in the request payload.</p>

			<p>The rules of <a href="#required-attributes" target="_self">required attributes</a>, <a href="#conditionally-required-attributes" target="_self">conditionally required attributes</a> and <a href="#optional-attributes" target="_self">optional attributes</a> still apply, so if these fields are required in the payload on the route service, then their mapped values are required to be populated in the <code>quote-settings</code> record on the query service.</p>

			<div class="alert alert-primary" role="alert" style="margin-bottom: 40px;">
				<h4>Work in Progress</h4>
				<p class="mb-0">The mapping from the <code>quote-settings</code> resource is yet to be documented, though logical assumptions can be made in most cases.</p>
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
					<code>quote-settings?run-quote&include=quote</code></span>
				</h6>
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
					<code>quote-settings/{id}?run-quote&include=quote</code></span>
				</h6>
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
					<code>applications/{id}?run-quote&include=quote</code></span>
				</h6>
				<p>Request body:

				<pre>
					<code>			
@include('api-docs.resources.quotes.blade.from-application-request')
					</code>
				</pre>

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