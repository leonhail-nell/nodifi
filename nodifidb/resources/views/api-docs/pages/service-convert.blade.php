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
				         <th>Slug</th>
				         <th>Description</th>
				      </tr>
				   	</thead>
				   	<tbody>
					  <tr>
				         <td><span class="resource-endpoint"><code>consumer-individual</code></span></td>
				         <td><span class="resource-description">Consumer loan (Individual) with 1 Applicant, who is a person (Individual).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#consumer-individual">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>consumer-joint</code></span></td>
				         <td><span class="resource-description">Consumer loan (Individual) with 2 Applicants, who are people (Individuals).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#consumer-joint">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>commercial-company</code></span></td>
				         <td><span class="resource-description">Commercial loan (Company) with 1 Applicant, which is a business (Company).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#commercial-company">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>commercial-partnership</code></span></td>
				         <td><span class="resource-description">Commercial loan (Partnership) with 1 Applicant, which is a business (Partnership).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#commercial-partnership">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>commercial-payg-chattel-mortgage</code></span></td>
				         <td><span class="resource-description">Commercial loan (Individual) with 1 Applicant, who is a person (Individual).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#commercial-payg-chattel-mortgage">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>commercial-sole-trader</code></span></td>
				         <td><span class="resource-description">Commercial loan (Sole Trader) with 1 Applicant, who is a person (Individual).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#commercial-sole-trader">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>commercial-trust-individual-trustee</code></span></td>
				         <td><span class="resource-description">Commercial loan (Trust) with 1 Applicant, which is a business (Trust) which has 1 Trustee, who is a person (Individual).</span></td>
						 {{-- <td><a class="btn btn-tertiary" href="#commercial-trust-individual-trustee">Go to Example</a></td> --}}
				      </tr>
					  <tr>
				         <td><span class="resource-endpoint"><code>commercial-trust-company-trustee</code></span></td>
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
							<td><span class="resource-description">Converts an existing app into a <strong>consumer joint</strong> app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-1">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Post</span></td>
							<td><span class="resource-endpoint"><code>run/convert</code></span></td>
							<td><span class="resource-description">Converts an existing app into a <strong>commercial company</strong> app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-post-2">Go to Example</a></td>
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
		"to": "consumer-joint",
		"application-id": "{app id}", 		// must be existing app id and user must have UPDATE permission for this app
		"applicant-1-id": "{applicant-1-id}", 	// must be a people record and must belong to app.	
		"applicant-2-id": "{applicant-2-id}"  	// must be a people record and must belong to app.			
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
		"to": "commercial-company",
		"application-id": "{app id}", 		// must be existing app id and user must have UPDATE permission for this app
		"applicant-1-id": "{applicant-1-id}" 	// must be a businesses record of kind "Company" and must belong to app.
	}
}
				</pre>
				<p>Response status: <code>200 OK</code></p>

				Response body: N/A

			</div>

		</div>

	</div>

</div>
