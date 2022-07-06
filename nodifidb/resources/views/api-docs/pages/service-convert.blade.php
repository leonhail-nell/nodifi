<div class="section">

	<div class="item">

		<h3 class="item-title">Convert</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The Convert service provides users the ability to change an application (and supporting record structure) from one type to another. This can be achieved via the <code>run/convert</code> route in a <strong>post</strong> request.</p>
			<p>When the Convert service is run, the API will dismantle any existing top-level applicant, partnership or trust (excluding company) structures, create and set the necessary records and data and reconstruct them into the specified application type's structure. It also runs the <a href="<?php echo url(config('api.docs.path').'/service-calculate') ?>">calculate</a> service on the application. The list of application types which you can convert to are listed in the table below.</p>

			<h4 class="pb-5">List of Application Types</h4>

			 <div class="table-responsive mb-5">
			    <table class="table table-striped table-sm">
				   	<thead>
				      <tr>
				         <th>Application Type</th>
				         <th>Description</th>
				      </tr>
				   	</thead>
				   	<tbody>
					  <tr>
				         <td><span class="resource-endpoint"><code>Consumer Individual</code></span></td>
				         <td><span class="resource-description">Consumer loan (Individual) with 1 Applicant, who is a person (Individual).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#consumer-individual">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>Consumer Joint</code></span></td>
				         <td><span class="resource-description">Consumer loan (Individual) with 2 Applicants, who are people (Individuals).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#consumer-joint">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>Consumer Individual Non Borrowing Spouse</code></span></td>
				         <td><span class="resource-description">Consumer loan (Individual) with 1 Applicant and 1 Non-borrowing spouse, who are people (Individuals).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#consumer-individual-non-borrowing-spouse">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>Commercial Company</code></span></td>
				         <td><span class="resource-description">Commercial loan (Company) with 1 Applicant, which is a business (Company).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#commercial-company">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>Commercial Partnership</code></span></td>
				         <td><span class="resource-description">Commercial loan (Partnership) with 1 Applicant, which is a business (Partnership).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#commercial-partnership">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>Commercial Payg Chattel Mortgage</code></span></td>
				         <td><span class="resource-description">Commercial loan (Individual) with 1 Applicant, who is a person (Individual).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#commercial-payg-chattel-mortgage">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>Commercial Sole Trader</code></span></td>
				         <td><span class="resource-description">Commercial loan (Sole Trader) with 1 Applicant, who is a person (Individual).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#commercial-sole-trader">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>Commercial Trust Individual Trustee</code></span></td>
				         <td><span class="resource-description">Commercial loan (Trust) with 1 Applicant, which is a business (Trust) which has 1 Trustee, who is a person (Individual).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#commercial-trust-individual-trustee">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>Commercial Trust Company Trustee</code></span></td>
				         <td><span class="resource-description">Commercial loan (Trust) with 1 Applicant, which is a business (Trust) which has 1 Trustee, which is a business (Company).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#commercial-trust-company-trustee">Go to Example</a></td> --}}
				      </tr>
					</tbody>
			    </table>
			 </div>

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
							<td><span class="resource-endpoint"><code>run/convert</code></span></td>
							<td><span class="resource-description">Converts an existing app into a <strong>consumer individual</strong> app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-1">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Post</span></td>
							<td><span class="resource-endpoint"><code>run/convert</code></span></td>
							<td><span class="resource-description">Converts an existing app into a <strong>consumer joint</strong> app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-2">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Post</span></td>
							<td><span class="resource-endpoint"><code>run/convert</code></span></td>
							<td><span class="resource-description">Converts an existing app into a <strong>consumer individual non borrowing spouse</strong> app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-3">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Post</span></td>
							<td><span class="resource-endpoint"><code>run/convert</code></span></td>
							<td><span class="resource-description">Converts an existing app into a <strong>commercial company</strong> app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-4">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Post</span></td>
							<td><span class="resource-endpoint"><code>run/convert</code></span></td>
							<td><span class="resource-description">Converts an existing app into a <strong>commercial partnership</strong> app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-5">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Post</span></td>
							<td><span class="resource-endpoint"><code>run/convert</code></span></td>
							<td><span class="resource-description">Converts an existing app into a <strong>commercial payg chattel mortgage</strong> app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-6">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Post</span></td>
							<td><span class="resource-endpoint"><code>run/convert</code></span></td>
							<td><span class="resource-description">Converts an existing app into a <strong>commercial sole trader</strong> app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-7">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Post</span></td>
							<td><span class="resource-endpoint"><code>run/convert</code></span></td>
							<td><span class="resource-description">Converts an existing app into a <strong>commercial trust individual trustee</strong> app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-8">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Post</span></td>
							<td><span class="resource-endpoint"><code>run/convert</code></span></td>
							<td><span class="resource-description">Converts an existing app into a <strong>commercial trust company trustee</strong> app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-9">Go to Example</a></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-post-1">
				<h6><span class="example-method">Post</span> <code>run/convert</code></span></h6>
				<p>

				Request body:
				<pre>

{
	"data": {
		"application-type": "Consumer Individual",
		"loan-type": "Unsecured", // please refer to loan type enums
		"application-id": "{app id}", 		// must be existing app id and user must have UPDATE permission for this app
		"applicant-1-id": "{applicant-1-id}" 	// must be a people record and must belong to app.
	}
}
				</pre>

				<p>Response status: <code>200 OK</code></p>

				Response body: N/A

			</div>

			<div class="example" id="example-post-2">
				<h6><span class="example-method">Post</span> <code>run/convert</code></span></h6>
				<p>

				Request body:
				<pre>

{
	"data": {
		"application-type": "Consumer Joint",
		"loan-type": "Unsecured", // please refer to loan type enums
		"application-id": "{app id}", 		// must be existing app id and user must have UPDATE permission for this app
		"applicant-1-id": "{applicant-1-id}", 	// must be a people record and must belong to app.
		"applicant-2-id": "{applicant-2-id}"  	// must be a people record and must belong to app.
	}
}
				</pre>

				<p>Response status: <code>200 OK</code></p>

				Response body: N/A

			</div>

			<div class="example" id="example-post-3">
				<h6><span class="example-method">Post</span> <code>run/convert</code></span></h6>
				<p>

				Request body:
				<pre>

{
	"data": {
		"application-type": "Consumer Individual Non Borrowing Spouse",
		"loan-type": "Unsecured", // please refer to loan type enums
		"application-id": "{app id}",					// must be existing app id and user must have UPDATE permission for this app
		"applicant-1-id": "{applicant-1-id}",				// must be a people record and must belong to app.
		"non-borrowing-spouse-1-id": "{non-borrowing-spouse-1-id}"  	// must be a people record and must belong to app.
	}
}
				</pre>

				<p>Response status: <code>200 OK</code></p>

				Response body: N/A

			</div>

			<div class="example" id="example-post-4">
				<h6><span class="example-method">Post</span> <code>run/convert</code></span></h6>
				<p>

				Request body:
				<pre>

{
	"data": {
		"application-type": "Commercial Company",
		"loan-type": "Asset Finance",  // please refer to loan type enums
		"application-id": "{app id}", 		// must be existing app id and user must have UPDATE permission for this app
		"applicant-1-id": "{applicant-1-id}" 	// must be a businesses record of kind "Company" and must belong to app.
	}
}
				</pre>
				<p>Response status: <code>200 OK</code></p>

				Response body: N/A

			</div>

			<div class="example" id="example-post-5">
				<h6><span class="example-method">Post</span> <code>run/convert</code></span></h6>
				<p>

				Request body:
				<pre>

{
	"data": {
		"application-type": "Commercial Partnership",
		"loan-type": "Asset Finance",  // please refer to loan type enums
		"application-id": "{app id}", 		// must be existing app id and user must have UPDATE permission for this app
		"applicant-1-id": "{applicant-1-id}" 	// must be a businesses record of kind "Partnership" and must belong to app.
	}
}
				</pre>
				<p>Response status: <code>200 OK</code></p>

				Response body: N/A

			</div>

			<div class="example" id="example-post-6">
				<h6><span class="example-method">Post</span> <code>run/convert</code></span></h6>
				<p>

				Request body:
				<pre>

{
	"data": {
		"application-type": "Commercial Payg Chattel Mortgage",
		"loan-type": "Asset Finance",  // please refer to loan type enums
		"application-id": "{app id}", 			// must be existing app id and user must have UPDATE permission for this app
		"applicant-1-id": "{applicant-1-id}" 		// must be a people record and must belong to app.
	}
}
				</pre>
				<p>Response status: <code>200 OK</code></p>

				Response body: N/A

			</div>

			<div class="example" id="example-post-7">
				<h6><span class="example-method">Post</span> <code>run/convert</code></span></h6>
				<p>

				Request body:
				<pre>

{
	"data": {
		"application-type": "Commercial Sole Trader",
		"loan-type": "Asset Finance",  // please refer to loan type enums
		"application-id": "{app id}", 			// must be existing app id and user must have UPDATE permission for this app
		"applicant-1-id": "{applicant-1-id}" 		// must be a people record and must belong to app.
	}
}
				</pre>
				<p>Response status: <code>200 OK</code></p>

				Response body: N/A

			</div>

			<div class="example" id="example-post-8">
				<h6><span class="example-method">Post</span> <code>run/convert</code></span></h6>
				<p>

				Request body:
				<pre>

{
	"data": {
		"application-type": "Commercial Trust Individual Trustee",
		"loan-type": "Asset Finance",  // please refer to loan type enums
		"application-id": "{app id}", 			// must be existing app id and user must have UPDATE permission for this app
		"applicant-1-id": "{applicant-1-id}" 		// must be a businesses record of kind "Trust" and must belong to app.
		"trustee-1-id": "{trustee-1-id}" 		// must be a people record and must belong to app.
	}
}
				</pre>
				<p>Response status: <code>200 OK</code></p>

				Response body: N/A

			</div>

			<div class="example" id="example-post-9">
				<h6><span class="example-method">Post</span> <code>run/convert</code></span></h6>
				<p>

				Request body:
				<pre>

{
	"data": {
		"application-type": "Commercial Trust Company Trustee",
		"loan-type": "Asset Finance",  // please refer to loan type enums
		"application-id": "{app id}", 			// must be existing app id and user must have UPDATE permission for this app
		"applicant-1-id": "{applicant-1-id}" 		// must be a businesses record of kind "Trust" and must belong to app.
		"trustee-1-id": "{trustee-1-id}" 		// must be a businesses record of kind "Company" and must belong to app.
	}
}
				</pre>
				<p>Response status: <code>200 OK</code></p>

				Response body: N/A

			</div>

		</div>

	</div>

</div>
