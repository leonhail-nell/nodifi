

<div class="section">
	<div class="item" id="introduction">

		<h3 class="item-title">Application Summary</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>
				The service provides details of summary <code>applications</code>, <code>loans</code> and total calculation of all financial objects.
				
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
						  <td><span class="resource-endpoint"><code>run/application-summary</code></span></td>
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
				The service returns <code>data</code> json object consisting these keys: 
				<a href="#key-information"><code>key-information</code></a>,
				<a href="#loan-details"><code>loan-details</code></a> and 
				<a href="#finance-position"><code>finance-position.</code></a>
				<br>
				This also returns <code>meta links</code> resources for update. <a href="#example-post">See example below.</a>
			</p>
			
			<h5 id="key-information"><strong>Key Information</strong></h5>
			<p>Consist of officer's name, date and total commission of an application.</p>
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
							<td><span class="resource-attribute"><code>submitted-date</code></span></td>
							<td><span class="resource-value"><code>date</code></span></td>
							<td>
								<span class="resource-description">
									Date when the application was submitted.
									<br>
									<b>Note:</b> This field is conditional depending on <a href="values#value-list-application_targets" target="_blank"><code>application.target</code></a>. This is mapped to <code>application.submitted_to_{target}_date</code>
								</span>
							</td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>credit-officer-name</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Credit Officer's name</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>settlement-officer-name</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Settlement Officer's name</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>settlement-date</code></span></td>
							<td><span class="resource-value"><code>date</code></span></td>
							<td><span class="resource-description">Date when the application has been settled.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>approval-date</code></span></td>
							<td><span class="resource-value"><code>date</code></span></td>
							<td><span class="resource-description">Date when the application has been approved.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>approval-condition</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Approval conditions.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>settlement-docs-req</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Settlment document requirement.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>updated-at</code></span></td>
							<td><span class="resource-value"><code>date</code></span></td>
							<td><span class="resource-description">Date when the application was updated.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-total-commission</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Sum of <code>loans.actual_broker_fee</code> and <code>loans.actual_broker_commission_inc_gst</code>.</span></td>
						</tr>
					</tbody>
				</table>
			</div>
			
			<h5 id="loan-details"><strong>Loan Details</strong></h5>
			<p>Consist of selected lender's logo and its actual quote results.</p>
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
							<td><span class="resource-attribute"><code>budgeted-payment-amount</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Budgeted payment amount.</span></td>
						</tr>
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
							<td><span class="resource-attribute"><code>actual-payment-frequency</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual payment frequency.</span></td>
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
							<td><span class="resource-attribute"><code>actual-payment-terms</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual payment terms.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-balloon</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual balloon amount.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-base-rate</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual base rate.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-customer-rate</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual customer rate.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-broker-commission-inc-gst</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual broker commission.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-bank-fees</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual bank fees.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-broker-fee</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual broker fee.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-lender-reference</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual lender reference.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>other-lender-name</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Other lender name.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-partner-split</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual partner split.</span></td>
						</tr>
						<tr>
							<td><span class="resource-attribute"><code>actual-total-amount-financed</code></span></td>
							<td><span class="resource-value"><code>string</code></span></td>
							<td><span class="resource-description">Actual total amount financed.</span></td>
						</tr>
					</tbody>
				</table>
			</div>
			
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

			 <h4>Example</h4>
			 
			 <div class="example" id="example-post">
				<h6><span class="example-method">Post</span> <code>run/application-summary</code></span></h6>
				Request body: ( for both Consumer and Commercial App )

				@include('api-docs.resources.services.application-summary.request')

				<p>Response status: <code>200 Ok</code></p>

				<p>Response body: ( for Consumer App )

					@include('api-docs.resources.services.application-summary.response-consumer')

				</p>
				
				<p>Response body: ( for Commercial App )

					@include('api-docs.resources.services.application-summary.response-commercial')

				</p>

				</p>

			</div>
			
			</div>
		</div>	

	</div>
</div>
