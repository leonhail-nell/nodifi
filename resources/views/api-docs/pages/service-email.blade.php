

<div class="section">
	<div class="item" id="introduction">

		<h3 class="item-title">Email</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The email service is a way of easily sending mail to a user by providing an available template slug.</p>
			<p>This will only work on <code>users</code> resource and on <code>PATCH</code> requests.</p>
			<p>It's called using a query parameter <code>(PATCH) users/{id}?run-email[template]={templateName}</code></p>

			<h4 class="pb-5">List of Available Templates</h4>

			 <div class="table-responsive mb-5">
			    <table class="table table-striped table-sm">

				   	<thead>
				      <tr>
				         <th>Slug</th>
				         <th>Sample Endpoint</th>
				         <th>Description</th>
				      </tr>
				   	</thead>

				   	<tbody>

					  <tr>
				         <td><span class="resource-slug"><code>welcome</code></span></td>
				         <td><span class="resource-endpoint"><code>(patch) users/1?run-email[template]=welcome</code></span></td>
				         <td><span class="resource-description">Sends a welcome email to a user</span></td>
				      </tr>

					</tbody>

			    </table>
			 </div>
		</div>

	</div>
</div>
