

<div class="section">
	<div class="item" id="introduction">

		<h3 class="item-title">Application Snapshot</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>
				The service provides application information of consumer app, commercial app and total calculation of all financial objects.
			</p>
			 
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
						  <td><span class="resource-endpoint"><code>run/application-snapshot</code></span></td>
						  <td><span class="resource-description">Returns a json object.</span></td>
						  <td><a class="btn btn-tertiary" href="#example-post">Go To Example</a></td>
					   </tr>
					</tbody>
				 </table>
			 </div>
			

			<h4>Request Payload</h4>
			<div class="attributes" id="attributes">
					<table class="table table-striped table-sm v-align-top">
					<thead>
						<tr>
							<th>Attribute</th>
							<th>Data&nbsp;Type</th>
							<th>Description</th>
						</tr>
					</thead>
					<tbody>

						<!-- Required Attributes -->

						<tr>
							<td><span class="resource-attribute"><code>application</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Required. Must be the <code>guid</code> of an existing application that the user can access.</span></td>
						</tr>
					</tbody>
				</table>
				
			</div>
			
			<h4>Response Payload</h4>
			<p>
				The service returns <code>data</code> json object consisting these key:
				<a href="#calculations-info"><code>primary-applicant</code></a>,
				<a href="#calculations-info"><code>partner-name</code></a>,
				<a href="#calculations-info"><code>application-type</code></a>,
				<a href="#calculations-info"><code>app-loan-type</code></a>,
				<a href="#calculations-info"><code>app-submission-type</code></a>, 
				<a href="#partner-selection"><code>partner-selection</code></a>,
				<a href="#actual-selection"><code>actual-selection</code></a>, 
				<a href="#finance-position"><code>finance-position</code></a> and 
				<a href="#role-tree"><code>role-tree</code>.</a>
			</p>
			
			<h5 id="calculations-info"><strong>Other Applications Info</strong></h5>
			<p>These keys are other application info.</p>
			<div class="attributes" id="attributes">
				<table class="table table-striped table-sm v-align-top">
					<thead>
						<tr>
							<th>Attribute</th>
							<th>Data&nbsp;Type</th>
							<th>Description</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><span class="resource-attribute"><code>primary-applicant</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Application name.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>partner-name</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Application group name.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>application-type</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Application type.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>app-loan-type</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Application loan type.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>app-submission-type</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Application submission type.</span></td>
						</tr>
					</tbody>
				</table>
			</div>
			
			<br>
			<h5 id="partner-selection"><strong>Partner Selection</strong></h5>
			<p>Consist of selected lender's quoted details.</p>
			<div class="attributes" id="attributes">
				<table class="table table-striped table-sm v-align-top">
					<thead>
						<tr>
							<th>Attribute</th>
							<th>Data&nbsp;Type</th>
							<th>Description</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><span class="resource-attribute"><code>quoted-lender-selected</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Lender's quote algorithm slug. See sample lender slugs <a href="resource-lender-quote-algorithms" target="_blank">here.</a></span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>quoted-term-months</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td><span class="resource-description">Quoted term in months.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>quoted-monthly-payments</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Quoted monthly payments.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>quoted-balloon</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Quoted balloon amount.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>quoted-broker-commission-inc-gst</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Quoted broker commission.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>quoted-broker-fee</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Quoted broker fee.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>requested-required-loan-amount</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Requested required loan amount.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>quoted-total-commission</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Sum of <code>loans.quoted_broker_fee</code> and <code>loans.quoted_broker_commission_inc_gst</code>.</span></td>
						</tr>
					</tbody>
				</table>
			</div>
			
			<br>
			<h5 id="actual-selection"><strong>Actual Selection</strong></h5>
			<p>Consist of selected lender's actual details.</p>
			<div class="attributes" id="attributes">
				<table class="table table-striped table-sm v-align-top">
					<thead>
						<tr>
							<th>Attribute</th>
							<th>Data&nbsp;Type</th>
							<th>Description</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><span class="resource-attribute"><code>selected-lender-quote-algorithm-slug</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Lender's slug. See sample lender slug <a href="resource-lender-quote-algorithms" target="_blank">here.</a></span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-required-loan-amount</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual required loan amount.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-term-months</code></span></td>
							<td><span class="resource-value"><code>integer</code></span></td>
							<td><span class="resource-description">Actual term in months.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-monthly-payments</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual monthly payments.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-balloon</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual balloon amount.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-broker-commission-inc-gst</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual broker commission.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-broker-fee</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual broker fee.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-total-commission</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Sum of <code>loans.actual_broker_fee</code> and <code>loans.actual_broker_commission_inc_gst</code>.</span></td>
						</tr>
					</tbody>
				</table>
			</div>
			
			<br>
			<h5 id="finance-position"><strong>Finance Position</strong></h5>
			<p>
				Consist of <code>servicing</code> and <code>asset-position</code> json object with total calculation of all financial objects.
				<br>
				<strong>NOTE: </strong> This is only available when the application is <strong>Consumer</strong>.
			</p>
			<div class="attributes" id="attributes">
				<table class="table table-striped table-sm v-align-top">
					<thead>
						<tr>
							<th>Attribute</th>
							<th>Data&nbsp;Type</th>
							<th>Description</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><span class="resource-attribute"><code>servicing</code></span></td>
							<td><span class="resource-value"><code>json</code></span></td>
							<td><span class="resource-description">Consist of <code>total-income</code>, <code>total-expenses</code>, <code>commitment</code> and <code>total-surplus.</code></span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>total-income</code></span></td>
							<td><span class="resource-value"><code>json</code></span></td>
							<td><span class="resource-description">Consist of 2 <code>applications.people</code> record. (Primary and Secondary Applicant)</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>{Primary Applicant's name}</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Sum of all current and secondary <code>incomes</code> of primay applicant.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>{Secondary/Spouse Applicant's name}</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Sum of all current and secondary <code>incomes</code> of secondary/spouse applicant.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>total-expenses</code></span></td>
							<td><span class="resource-value"><code>json</code></span></td>
							<td><span class="resource-description">Consist of <code>general-expenses</code> and <code>financial-expenses</code>.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>general-expenses</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Sum of all living expenses and <strong>monthly</strong> <code>expenses</code> <strong>without</strong> related <code>liabilities</code>.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>financial-expenses</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Sum of all <code>expenses</code> <strong>with</strong> related <code>liabilities</code>.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>commitment</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Value of the actual repayment of the new loan amount</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>total-surplus</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Difference of <code>loans.actual_monthly_payments</code> and total incomes of both primary and secondary/spouse applicant.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>asset-position</code></span></td>
							<td><span class="resource-value"><code>json</code></span></td>
							<td><span class="resource-description">Consist of <code>total-assets</code> and <code>total-liabilities</code>.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>total-assets</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Sum of all <code>assets</code> value.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>total-liabilities</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Sum of all <code>liabilities</code> amount owing <strong>with no</strong> to be paid out.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>total-net-position</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Difference of <code>total-assets</code> and <code>total-liabilities</code>.</span></td>
						</tr>
					</tbody>
				</table>
			</div>
			
			<br>
			<h5 id="role-tree"><strong>Role Tree</strong></h5>
			<div>
				This is a json <code>data</code> object consists <code>applications</code> with included <code>businesses</code>, <code>people</code> and <code>parts</code>.
				<br>
				<strong>NOTE: </strong>
				<ul>
					<li>This is available when the application is <strong>Commercial</strong>.</li>
					<li>This is <strong>NOT</strong> available when the application type is <strong>Commercial - Sole Trader</strong> and <strong>Commercial - PAYG Chattel Mortgage</strong>.</li>
					<li><code>people</code> can only have related <code>parent-parts</code>.</li>
				</ul>
			</div>
			
			
			<br>
			 <h4>Example</h4>
			 
			 <div class="example" id="example-post">
				<h6><span class="example-method">Post</span> <code>run/application-snapshot</code></span></h6>
				Request body: ( for both Consumer and Commercial App )

				@include('api-docs.resources.services.application-snapshot.request')

				<p>Response status: <code>200 Ok</code></p>

				<p>Response body: ( for Consumer App )

					@include('api-docs.resources.services.application-snapshot.response-consumer')

				</p>
				
				<p>Response body: ( for Commercial App )

					@include('api-docs.resources.services.application-snapshot.response-commercial')

				</p>
				
				<p>Response body: ( for Commercial App - Sole Trader and PAYG Chattel Mortgage )

					@include('api-docs.resources.services.application-snapshot.response-commercial-individual')

				</p>

				</p>

			</div>
			
			</div>
		</div>	

	</div>
</div>
