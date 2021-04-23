

<div class="section">

<!-- 	<h2 class="section-title">Getting Started</h2> -->

	<!-- item -->

	<div class="item" id="introduction">

		<h3 class="item-title">Template</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The template service is a way of easily creating the initial scaffolding of common finance application structures, in a single request. This can be achieved via using the <code>run-template</code> query in a <strong>post</strong> request e.g. <code>applications?run-template={slug}</code> where <code>{slug}</code> is the slug for one of the predefined templates listed below.</p>
			<p>When this query is used, the API will build out the supporting records and relationships defined in the template. This can be used in combination with the <code>include</code> query to retrieve the data for the additional records along with the application in the 1 request (see <a href="relationships" target="self">relationships</a> for more about that).

			<h4 class="pb-5">List of Available Templates</h4>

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

			<h4 id="resource-request">Sample Requests</h4>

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
							<td><span class="resource-endpoint"><code>applications?run-template=consumer-individual&include=loan,people,parts</code></span></td>
							<td><span class="resource-description">Creates a scaffold of a Consumer Individual Application and includes the newly created related records.</span></td>
							<td><a class="btn btn-tertiary" href="#example-1">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Post</span></td>
							<td><span class="resource-endpoint"><code>applications?run-template=commercial-trust-individual-trustee&include=loan,businesses,people,parts</code></span></td>
							<td><span class="resource-description">Creates a scaffold of a Commercial Trust Individual Trustee Application and includes the newly created related records.</span></td>
							<td><a class="btn btn-tertiary" href="#example-2">Go to Example</a></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-1">
				<h6><span class="example-method">Post</span> <code>applications?run-template=consumer-individual&include=loan,people,parts</code></span></h6>
				<p>

				Request body:

				@include('api-docs.resources.applications.blade.empty-attributes-request-body')

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.applications.blade.consumer-individual-response-payload')

				</p>

			</div>

			<div class="example" id="example-2">
				<h6><span class="example-method">Post</span> <code>applications?run-template=commercial-trust-individual-trustee&include=loan,businesses,people,parts</code></span></h6>
				<p>

				Request body:

				@include('api-docs.resources.applications.blade.empty-attributes-request-body')

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.applications.blade.commercial-trust-individual-trustee-response-payload')

				</p>

			</div>

		</div>

	</div>




</div>
