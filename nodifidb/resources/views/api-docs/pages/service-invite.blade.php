

<div class="section">
	<div class="item" id="introduction">

		<h3 class="item-title">Invite to Application</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The service provides a way for an app user to invite an additional user (existing or new) to edit his application. </p>
			<p>This is a <code>route service</code> which means this runs in a separate request i.e. <code>POST run/invite</code>.</p>

			<h4 id="request">Sample request</h4>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Method</th>
							<th>Endpoint</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><span class="method">Post</span></td>
							<td><span class="endpoint"><code>run/invite</code></span></td>
						</tr>
					</tbody>
				</table>
			</div>

			<p>

				<h5>Request body:</h5>

				<pre>
					<code>
@include('api-docs.resources.services.invite-to-app')
					</code>
				</pre>

				<b>Notes:</b>

				<p>
					<code>application</code> and <code>email</code> are required data, the rest are optional.
				</p>

			</p>

		</div>

	</div>
</div>
