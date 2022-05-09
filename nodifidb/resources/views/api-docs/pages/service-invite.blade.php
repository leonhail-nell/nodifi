

<div class="section">
	<div class="item" id="introduction">

		<h3 class="item-title">Invite to Application</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The service provides a way for an app user to invite an additional user (existing or new) to edit his application. </p>
			<p>This is a <code>route service</code> which means this runs in a separate request i.e. <code>POST run/invite</code>.</p>

			<h4 class="pb-5" id="list-email-templates">List of Email Templates</h4>
			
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
				         <td><span class="resource-endpoint"><code>tenant-default</code></span></td>
				         <td><span class="resource-description">This will be the <code>email-template</code> field in the payload request.</span></td>
				      </tr>
					</tbody>
			    </table>
			</div>
			 
			<h4 class="pb-5" id="list-email-templates">List of SMS Templates</h4>
			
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
						  <td><span class="resource-endpoint"><code>tenant-default</code></span></td>
						  <td><span class="resource-description">This will be the <code>sms-template</code> field in the payload request.</span></td>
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
						  <td><span class="resource-endpoint"><code>run/invite</code></span></td>
						  <td><span class="resource-description">Sends an email/sms to the additional applicant to edit an existing application.</span></td>
						  <td><a class="btn btn-tertiary" href="#example-post">Go To Example</a></td>
					   </tr>
					 </tbody>
				 </table>
			 </div>
			
			 <h4>Example</h4>
			 
			 <div class="example" id="example-post">
				<h6><span class="example-method">Post</span> <code>run/abn-lookup</code></span></h6>
				<p>
					<h5>Request body:</h5>
	
					<pre>
						<code>
	@include('api-docs.resources.services.invite-to-app')
						</code>
					</pre>
	
					<b>Notes:</b>
	
					<ul>
						<li><code>email-template</code> can be null if the <code>sms-template</code> have value.</li>
						<li><code>sms-template</code> can be null if the <code>email-template</code> have value.</li>
						<li><code>email-template</code> and <code>sms-template</code> cannot be both null.</li>
					</ul>
				</p>
				
				
				</div>


			

		</div>

	</div>
</div>
