<div class="section">

	<div class="item">

		<h3 class="item-title">Clone</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The Clone service provides the user a way to copy an application and all its financial objects. This sets the new application's attribute, <code>clone</code> to 1.</p>
			<p>This creates copies of the following related resources:</p>

			<ul>
				<li>Loan (Only <code>loan-type</code> and <code>finance-for-business-purposes</code> attributes will be copied)</li>
				<li>Address</li>
				<li>Occupancy</li>
				<li>Person</li>
				<li>Business</li>
				<li>Reference</li>
				<li>Asset</li>
				<li>Liability</li>
				<li>Income</li>
				<li>Expense</li>
				<li>Part</li>
			</ul>

			<p>The following related resources are just carried over to the new application:</p>

			<ul>
				<li>User</li>
				<li>Group</li>
				<li>Kind</li>
			</ul>

			<p>These are re-created:</p>

			<ul>
				<li>Calculation</li>
				<li>Sub</li>
			</ul>

			@include('api-docs.bits.resource-headers', ['data' => $data])

			<h4>Examples</h4>

			<div class="example">
				<h6><span class="example-method">Post</span> <code>run/clone</code></span></h6>
				<p>

				Request body:
				<pre>

{
    "data": {
        "source-application-id": 1
    }
}
				</pre>

				<p>Response status: <code>200 OK</code></p>

				<pre>
{
    "message": "Application cloned successfully.",
    "data": {
        "source-application-id": 1,
        "clone-application-id": 2
    }
}
				</pre>

			</div>

		</div>
	</div>
</div>
