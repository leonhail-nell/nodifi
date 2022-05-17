@php
	$templatePath = url(config('api.docs.path').'/service-template');
@endphp
<div class="section">

	<div class="item">

		<h3 class="item-title">Expand</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>The Expand service is an easy way to transform leads to full apps. This can be achieved via using the <code>run-expand</code> query in a <strong>patch</strong> request e.g. <code>leads/{lead id}?run-expand</code> where <code>{lead id}</code> is the id of the lead.</p>
			<p>When this query is used, the API will build out the supporting records and relationships defined in the template. This will also map the existing lead fields to the corresponding fields in the <a href="<?php echo url(config('api.docs.path').'/help-glossary#fam') ?>">FAM</a> resources. This can be used in combination with the <code>include</code> query to retrieve the data for the additional records along with the application in the 1 request (see <a href="relationships" target="self">relationships</a> for more about that).</p>

			<h5>Note:</h5>
			<p> The <code>lead.application-type</code> field will determine what kind of application it'll expand the lead into. Application and related data that will be created are the same with templates. (See <a href="{{$templatePath}}">here</a>)
			<h4 id="resource-request">Templates, Required Attributes and Mapping</h4>

			<p>A minimum set of attributes on the lead are required to run the expansion. During expansion, these values are mapped into the attributes of the created records under the application.</p>

			<h5 class="mb-4"><strong>Template:</strong> <code>Consumer - Individual</code></h5>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Lead Attribute</th>
							<th>Application Attribute</th>
							<th>Notes</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>application-type</code></td>
							<td><code>n/a</code></td>
							<td>Required. Value <b>MUST BE</b> <code>"Consumer - Individual"</code></td>
						</tr>
						<tr>
							<td><code>loan-type</code></td>
							<td><code>application.loan.loan-type</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>finance-for-business-purposes</code></td>
							<td><code>application.loan.finance-for-business-purposes</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-first-name</code></td>
							<td><code>application.people[0].first-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-middle-name</code></td>
							<td><code>application.people[0].middle-name</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-last-name</code></td>
							<td><code>application.people[0].last-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-email</code></td>
							<td><code>application.people[0].email</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-mobile</code></td>
							<td><code>application.people[0].mobile</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-other-phone</code></td>
							<td><code>application.people[0].other-phone</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>n/a</code></td>
							<td><code>application.people[0].occupancies[0].occupancy-situation</code></td>
							<td>Conditionally set to <code>"Current"</code> if <strong>ALL</strong> <code>leads.person-1-address-1-*</code> fields are available and valid</td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-number</code></td>
							<td><code>application.people[0].occupancies[0].address.street-number</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-name</code></td>
							<td><code>application.people[0].occupancies[0].address.street-name</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-type</code></td>
							<td><code>application.people[0].occupancies[0].address.street-type</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-suburb</code></td>
							<td><code>application.people[0].occupancies[0].address.suburb</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-state</code></td>
							<td><code>application.people[0].occupancies[0].address.state</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-postcode</code></td>
							<td><code>application.people[0].occupancies[0].address.postcode</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-country</code></td>
							<td><code>application.people[0].occupancies[0].address.country</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>purchase-1-kind</code></td>
							<td><code>application.purchases[0].kind_id</code></td>
							<td>If <strong>SET</strong> and is <strong>VALID</strong>, creates purchase record else all the other <code>leads.purchase-1-*</code> fields are <strong>IGNORE</strong>.</td>
						</tr>
						<tr>
							<td><code>purchase-1-purchase-price</code></td>
							<td><code>application.purchases[0].purchase-price</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-nvic</code></td>
							<td><code>application.purchases[0].nvic</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-year-of-manufacture</code></td>
							<td><code>application.purchases[0].year-of-manufacture</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-make</code></td>
							<td><code>application.purchases[0].make</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-model</code></td>
							<td><code>application.purchases[0].model</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-variant</code></td>
							<td><code>application.purchases[0].variant</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
					</tbody>
				</table>
			</div>

			<h5 class="mb-4"><strong>Template:</strong> <code>Consumer - Individual - Non Borrowing Spouse</code></h5>
			
			<p> <strong>NOTE: </strong> <code>loans</code>, <code>people</code>, <code>purchases</code> (if any), <code>kinds</code> record for the NBS will be also created, but there are no fields mapped to the NBS' attributes.</p>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Lead Attribute</th>
							<th>Application Attribute</th>
							<th>Notes</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>application-type</code></td>
							<td><code>n/a</code></td>
							<td>Required. Value <b>MUST BE</b> <code>"Consumer - Individual - Non Borrowing Spouse"</code></td>
						</tr>
						<tr>
							<td><code>loan-type</code></td>
							<td><code>application.loan.loan-type</code></td>
							<td></td>
						</tr>
						
						<tr>
							<td><code>finance-for-business-purposes</code></td>
							<td><code>application.loan.finance-for-business-purposes</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>application-type</code></td>
							<td><code>n/a</code></td>
							<td>Required. Value <b>MUST BE</b> <code>"Consumer - Individual"</code></td>
						</tr>
						<tr>
							<td><code>loan-type</code></td>
							<td><code>application.loan.loan-type</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>finance-for-business-purposes</code></td>
							<td><code>application.loan.finance-for-business-purposes</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-first-name</code></td>
							<td><code>application.people[0].first-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-middle-name</code></td>
							<td><code>application.people[0].middle-name</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-last-name</code></td>
							<td><code>application.people[0].last-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-email</code></td>
							<td><code>application.people[0].email</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-mobile</code></td>
							<td><code>application.people[0].mobile</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-other-phone</code></td>
							<td><code>application.people[0].other-phone</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>n/a</code></td>
							<td><code>application.people[0].occupancies[0].occupancy-situation</code></td>
							<td>Conditionally set to <code>"Current"</code> if <strong>ALL</strong> <code>leads.person-1-address-1-*</code> fields are available and valid</td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-number</code></td>
							<td><code>application.people[0].occupancies[0].address.street-number</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-name</code></td>
							<td><code>application.people[0].occupancies[0].address.street-name</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-type</code></td>
							<td><code>application.people[0].occupancies[0].address.street-type</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-suburb</code></td>
							<td><code>application.people[0].occupancies[0].address.suburb</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-state</code></td>
							<td><code>application.people[0].occupancies[0].address.state</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-postcode</code></td>
							<td><code>application.people[0].occupancies[0].address.postcode</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-country</code></td>
							<td><code>application.people[0].occupancies[0].address.country</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>purchase-1-kind</code></td>
							<td><code>application.purchases[0].kind_id</code></td>
							<td>If <strong>SET</strong> and is <strong>VALID</strong>, creates purchase record else all the other <code>leads.purchase-1-*</code> fields are <strong>IGNORE</strong>.</td>
						</tr>
						<tr>
							<td><code>purchase-1-purchase-price</code></td>
							<td><code>application.purchases[0].purchase-price</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-nvic</code></td>
							<td><code>application.purchases[0].nvic</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-year-of-manufacture</code></td>
							<td><code>application.purchases[0].year-of-manufacture</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-make</code></td>
							<td><code>application.purchases[0].make</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-model</code></td>
							<td><code>application.purchases[0].model</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-variant</code></td>
							<td><code>application.purchases[0].variant</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
					</tbody>
				</table>
			</div>

			<h5 class="mb-4"><strong>Template:</strong> <code>Consumer - Joint</code></h5>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Lead Attribute</th>
							<th>Application Attribute</th>
							<th>Notes</th>
						</tr>
					</thead>
					<tbody>
					<th>Notes</th>
						<tr>
							<td><code>application-type</code></td>
							<td><code>n/a</code></td>
							<td>Required. Value <b>MUST BE</b> <code>"Consumer - Joint"</code></td>
						</tr>
						<tr>
							<td><code>loan-type</code></td>
							<td><code>application.loan.loan-type</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>finance-for-business-purposes</code></td>
							<td><code>application.loan.finance-for-business-purposes</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-first-name</code></td>
							<td><code>application.people[0].first-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-last-name</code></td>
							<td><code>application.people[0].last-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-email</code></td>
							<td><code>application.people[0].email</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-mobile</code></td>
							<td><code>application.people[0].mobile</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-other-phone</code></td>
							<td><code>application.people[0].other-phone</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>n/a</code></td>
							<td><code>application.people[0].occupancies[0].occupancy-situation</code></td>
							<td>Conditionally set to <code>"Current"</code> if <strong>ALL</strong> <code>leads.person-1-address-1-*</code> fields are available and valid</td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-number</code></td>
							<td><code>application.people[0].occupancies[0].address.street-number</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-name</code></td>
							<td><code>application.people[0].occupancies[0].address.street-name</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-type</code></td>
							<td><code>application.people[0].occupancies[0].address.street-type</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-suburb</code></td>
							<td><code>application.people[0].occupancies[0].address.suburb</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-state</code></td>
							<td><code>application.people[0].occupancies[0].address.state</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-postcode</code></td>
							<td><code>application.people[0].occupancies[0].address.postcode</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-country</code></td>
							<td><code>application.people[0].occupancies[0].address.country</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>purchase-1-kind</code></td>
							<td><code>application.purchases[0].kind_id</code></td>
							<td>If <strong>SET</strong> and is <strong>VALID</strong>, creates purchase record else all the other <code>leads.purchase-1-*</code> fields are <strong>IGNORE</strong>.</td>
						</tr>
						<tr>
							<td><code>purchase-1-purchase-price</code></td>
							<td><code>application.purchases[0].purchase-price</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-nvic</code></td>
							<td><code>application.purchases[0].nvic</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-year-of-manufacture</code></td>
							<td><code>application.purchases[0].year-of-manufacture</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-make</code></td>
							<td><code>application.purchases[0].make</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-model</code></td>
							<td><code>application.purchases[0].model</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-variant</code></td>
							<td><code>application.purchases[0].variant</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
					</tbody>
				</table>
			</div>

			<h5 class="mb-4"><strong>Template:</strong> <code>Commercial - Company</code></h5>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Lead Attribute</th>
							<th>Application Attribute</th>
							<th>Notes</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>application-type</code></td>
							<td><code>n/a</code></td>
							<td>Required. Value <b>MUST BE</b> <code>"Commercial - Company"</code></td>
						</tr>
						<tr>
							<td><code>loan-type</code></td>
							<td><code>application.loan.loan-type</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>finance-for-business-purposes</code></td>
							<td><code>application.loan.finance-for-business-purposes</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-first-name</code></td>
							<td><code>application.people[0].first-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-last-name</code></td>
							<td><code>application.people[0].last-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-part</code></td>
							<td><code>application.people[0].parent-part.kind.id</code></td>
							<td>Required. Accepted values:<br><code>"3-3"</code> (Beneficial Owner)<br><code>"3-4"</code> (Director)</td>
						</tr>
						<tr>
							<td><code>person-1-email</code></td>
							<td><code>application.people[0].email</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-mobile</code></td>
							<td><code>application.people[0].mobile</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-other-phone</code></td>
							<td><code>application.people[0].other-phone</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>n/a</code></td>
							<td><code>application.people[0].occupancies[0].occupancy-situation</code></td>
							<td>Conditionally set to <code>"Current"</code> if <strong>ALL</strong> <code>leads.person-1-address-1-*</code> fields are available and valid</td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-number</code></td>
							<td><code>application.people[0].occupancies[0].address.street-number</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-name</code></td>
							<td><code>application.people[0].occupancies[0].address.street-name</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-type</code></td>
							<td><code>application.people[0].occupancies[0].address.street-type</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-suburb</code></td>
							<td><code>application.people[0].occupancies[0].address.suburb</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-state</code></td>
							<td><code>application.people[0].occupancies[0].address.state</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-postcode</code></td>
							<td><code>application.people[0].occupancies[0].address.postcode</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-country</code></td>
							<td><code>application.people[0].occupancies[0].address.country</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>purchase-1-kind</code></td>
							<td><code>application.purchases[0].kind_id</code></td>
							<td>If <strong>SET</strong> and is <strong>VALID</strong>, creates purchase record else all the other <code>leads.purchase-1-*</code> fields are <strong>IGNORE</strong>.</td>
						</tr>
						<tr>
							<td><code>purchase-1-purchase-price</code></td>
							<td><code>application.purchases[0].purchase-price</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-nvic</code></td>
							<td><code>application.purchases[0].nvic</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-year-of-manufacture</code></td>
							<td><code>application.purchases[0].year-of-manufacture</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-make</code></td>
							<td><code>application.purchases[0].make</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-model</code></td>
							<td><code>application.purchases[0].model</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-variant</code></td>
							<td><code>application.purchases[0].variant</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
					</tbody>
				</table>
			</div>

			<h5 class="mb-4"><strong>Template:</strong> <code>Commercial - Partnership</code></h5>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Lead Attribute</th>
							<th>Application Attribute</th>
							<th>Notes</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>application-type</code></td>
							<td><code>n/a</code></td>
							<td>Required. Value <b>MUST BE</b> <code>"Commercial - Partnership"</code></td>
						</tr>
						<tr>
							<td><code>loan-type</code></td>
							<td><code>application.loan.loan-type</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>finance-for-business-purposes</code></td>
							<td><code>application.loan.finance-for-business-purposes</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>business-1-abn-number</code></td>
							<td><code>application.businesses[0].abn-number</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>business-1-gst-registered</code></td>
							<td><code>application.businesses[0].gst-registered</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-first-name</code></td>
							<td><code>application.people[0].first-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-last-name</code></td>
							<td><code>application.people[0].last-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-email</code></td>
							<td><code>application.people[0].email</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-mobile</code></td>
							<td><code>application.people[0].mobile</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-other-phone</code></td>
							<td><code>application.people[0].other-phone</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>n/a</code></td>
							<td><code>application.people[0].occupancies[0].occupancy-situation</code></td>
							<td>Conditionally set to <code>"Current"</code> if <strong>ALL</strong> <code>leads.person-1-address-1-*</code> fields are available and valid</td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-number</code></td>
							<td><code>application.people[0].occupancies[0].address.street-number</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-name</code></td>
							<td><code>application.people[0].occupancies[0].address.street-name</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-type</code></td>
							<td><code>application.people[0].occupancies[0].address.street-type</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-suburb</code></td>
							<td><code>application.people[0].occupancies[0].address.suburb</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-state</code></td>
							<td><code>application.people[0].occupancies[0].address.state</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-postcode</code></td>
							<td><code>application.people[0].occupancies[0].address.postcode</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-country</code></td>
							<td><code>application.people[0].occupancies[0].address.country</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>purchase-1-kind</code></td>
							<td><code>application.purchases[0].kind_id</code></td>
							<td>If <strong>SET</strong> and is <strong>VALID</strong>, creates purchase record else all the other <code>leads.purchase-1-*</code> fields are <strong>IGNORE</strong>.</td>
						</tr>
						<tr>
							<td><code>purchase-1-purchase-price</code></td>
							<td><code>application.purchases[0].purchase-price</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-nvic</code></td>
							<td><code>application.purchases[0].nvic</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-year-of-manufacture</code></td>
							<td><code>application.purchases[0].year-of-manufacture</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-make</code></td>
							<td><code>application.purchases[0].make</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-model</code></td>
							<td><code>application.purchases[0].model</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-variant</code></td>
							<td><code>application.purchases[0].variant</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
					</tbody>
				</table>
			</div>

			<h5 class="mb-4"><strong>Template:</strong> <code>Commercial - Trust - Individual Trustee</code></h5>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Lead Attribute</th>
							<th>Application Attribute</th>
							<th>Notes</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>application-type</code></td>
							<td><code>n/a</code></td>
							<td>Required. Value <b>MUST BE</b> <code>"Commercial - Trust - Individual Trustee"</code></td>
						</tr>
						<tr>
							<td><code>loan-type</code></td>
							<td><code>application.loan.loan-type</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>finance-for-business-purposes</code></td>
							<td><code>application.loan.finance-for-business-purposes</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>business-1-abn-number</code></td>
							<td><code>application.businesses[0].abn-number</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>business-1-gst-registered</code></td>
							<td><code>application.businesses[0].gst-registered</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-first-name</code></td>
							<td><code>application.people[0].first-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-last-name</code></td>
							<td><code>application.people[0].last-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-part</code></td>
							<td><code>application.people[0].parent-part.kind.id</code></td>
							<td>Required. Accepted values:<br><code>"3-3"</code> (Beneficial Owner)<br><code>"3-4"</code> (Director)</td>
						</tr>
						<tr>
							<td><code>person-1-email</code></td>
							<td><code>application.people[0].email</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-mobile</code></td>
							<td><code>application.people[0].mobile</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-other-phone</code></td>
							<td><code>application.people[0].other-phone</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>n/a</code></td>
							<td><code>application.people[0].occupancies[0].occupancy-situation</code></td>
							<td>Conditionally set to <code>"Current"</code> if <strong>ALL</strong> <code>leads.person-1-address-1-*</code> fields are available and valid</td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-number</code></td>
							<td><code>application.people[0].occupancies[0].address.street-number</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-name</code></td>
							<td><code>application.people[0].occupancies[0].address.street-name</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-type</code></td>
							<td><code>application.people[0].occupancies[0].address.street-type</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-suburb</code></td>
							<td><code>application.people[0].occupancies[0].address.suburb</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-state</code></td>
							<td><code>application.people[0].occupancies[0].address.state</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-postcode</code></td>
							<td><code>application.people[0].occupancies[0].address.postcode</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-country</code></td>
							<td><code>application.people[0].occupancies[0].address.country</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>purchase-1-kind</code></td>
							<td><code>application.purchases[0].kind_id</code></td>
							<td>If <strong>SET</strong> and is <strong>VALID</strong>, creates purchase record else all the other <code>leads.purchase-1-*</code> fields are <strong>IGNORE</strong>.</td>
						</tr>
						<tr>
							<td><code>purchase-1-purchase-price</code></td>
							<td><code>application.purchases[0].purchase-price</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-nvic</code></td>
							<td><code>application.purchases[0].nvic</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-year-of-manufacture</code></td>
							<td><code>application.purchases[0].year-of-manufacture</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-make</code></td>
							<td><code>application.purchases[0].make</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-model</code></td>
							<td><code>application.purchases[0].model</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-variant</code></td>
							<td><code>application.purchases[0].variant</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
					</tbody>
				</table>
			</div>

			<h5 class="mb-4"><strong>Template:</strong> <code>Commercial - Trust - Company Trustee</code></h5>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Lead Attribute</th>
							<th>Application Attribute</th>
							<th>Notes</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>application-type</code></td>
							<td><code>n/a</code></td>
							<td>Required. Value <b>MUST BE</b> <code>"Commercial - Trust - Company Trustee"</code></td>
						</tr>
						<tr>
							<td><code>loan-type</code></td>
							<td><code>application.loan.loan-type</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>finance-for-business-purposes</code></td>
							<td><code>application.loan.finance-for-business-purposes</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>business-1-abn-number</code></td>
							<td><code>application.businesses[0].abn-number</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>business-1-gst-registered</code></td>
							<td><code>application.businesses[0].gst-registered</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-first-name</code></td>
							<td><code>application.people[0].first-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-last-name</code></td>
							<td><code>application.people[0].last-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-email</code></td>
							<td><code>application.people[0].email</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-mobile</code></td>
							<td><code>application.people[0].mobile</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-other-phone</code></td>
							<td><code>application.people[0].other-phone</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>n/a</code></td>
							<td><code>application.people[0].occupancies[0].occupancy-situation</code></td>
							<td>Conditionally set to <code>"Current"</code> if <strong>ALL</strong> <code>leads.person-1-address-1-*</code> fields are available and valid</td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-number</code></td>
							<td><code>application.people[0].occupancies[0].address.street-number</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-name</code></td>
							<td><code>application.people[0].occupancies[0].address.street-name</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-type</code></td>
							<td><code>application.people[0].occupancies[0].address.street-type</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-suburb</code></td>
							<td><code>application.people[0].occupancies[0].address.suburb</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-state</code></td>
							<td><code>application.people[0].occupancies[0].address.state</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-postcode</code></td>
							<td><code>application.people[0].occupancies[0].address.postcode</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-country</code></td>
							<td><code>application.people[0].occupancies[0].address.country</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>purchase-1-kind</code></td>
							<td><code>application.purchases[0].kind_id</code></td>
							<td>If <strong>SET</strong> and is <strong>VALID</strong>, creates purchase record else all the other <code>leads.purchase-1-*</code> fields are <strong>IGNORE</strong>.</td>
						</tr>
						<tr>
							<td><code>purchase-1-purchase-price</code></td>
							<td><code>application.purchases[0].purchase-price</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-nvic</code></td>
							<td><code>application.purchases[0].nvic</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-year-of-manufacture</code></td>
							<td><code>application.purchases[0].year-of-manufacture</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-make</code></td>
							<td><code>application.purchases[0].make</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-model</code></td>
							<td><code>application.purchases[0].model</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-variant</code></td>
							<td><code>application.purchases[0].variant</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
					</tbody>
				</table>
			</div>

			<h5 class="mb-4"><strong>Template:</strong> <code>Commercial - Sole Trader</code></h5>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Lead Attribute</th>
							<th>Application Attribute</th>
							<th>Notes</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>application-type</code></td>
							<td><code>n/a</code></td>
							<td>Required. Value <b>MUST BE</b> <code>"Commercial - Sole Trader"</code></td>
						</tr>
						<tr>
							<td><code>loan-type</code></td>
							<td><code>application.loan.loan-type</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>finance-for-business-purposes</code></td>
							<td><code>application.loan.finance-for-business-purposes</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-first-name</code></td>
							<td><code>application.people[0].first-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-last-name</code></td>
							<td><code>application.people[0].last-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-email</code></td>
							<td><code>application.people[0].email</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-mobile</code></td>
							<td><code>application.people[0].mobile</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-other-phone</code></td>
							<td><code>application.people[0].other-phone</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>n/a</code></td>
							<td><code>application.people[0].occupancies[0].occupancy-situation</code></td>
							<td>Conditionally set to <code>"Current"</code> if <strong>ALL</strong> <code>leads.person-1-address-1-*</code> fields are available and valid</td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-number</code></td>
							<td><code>application.people[0].occupancies[0].address.street-number</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-name</code></td>
							<td><code>application.people[0].occupancies[0].address.street-name</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-type</code></td>
							<td><code>application.people[0].occupancies[0].address.street-type</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-suburb</code></td>
							<td><code>application.people[0].occupancies[0].address.suburb</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-state</code></td>
							<td><code>application.people[0].occupancies[0].address.state</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-postcode</code></td>
							<td><code>application.people[0].occupancies[0].address.postcode</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-country</code></td>
							<td><code>application.people[0].occupancies[0].address.country</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>purchase-1-kind</code></td>
							<td><code>application.purchases[0].kind_id</code></td>
							<td>If <strong>SET</strong> and is <strong>VALID</strong>, creates purchase record else all the other <code>leads.purchase-1-*</code> fields are <strong>IGNORE</strong>.</td>
						</tr>
						<tr>
							<td><code>purchase-1-purchase-price</code></td>
							<td><code>application.purchases[0].purchase-price</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-nvic</code></td>
							<td><code>application.purchases[0].nvic</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-year-of-manufacture</code></td>
							<td><code>application.purchases[0].year-of-manufacture</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-make</code></td>
							<td><code>application.purchases[0].make</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-model</code></td>
							<td><code>application.purchases[0].model</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-variant</code></td>
							<td><code>application.purchases[0].variant</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
					</tbody>
				</table>
			</div>

			<h5 class="mb-4"><strong>Template:</strong> <code>Commercial - PAYG Chattel Mortgage</code></h5>

			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm">
					<thead>
						<tr>
							<th>Lead Attribute</th>
							<th>Application Attribute</th>
							<th>Notes</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>application-type</code></td>
							<td><code>n/a</code></td>
							<td>Required. Value <b>MUST BE</b> <code>"Commercial - PAYG Chattel Mortgage"</code></td>
						</tr>
						<tr>
							<td><code>loan-type</code></td>
							<td><code>application.loan.loan-type</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>finance-for-business-purposes</code></td>
							<td><code>application.loan.finance-for-business-purposes</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-first-name</code></td>
							<td><code>application.people[0].first-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-last-name</code></td>
							<td><code>application.people[0].last-name</code></td>
							<td>Required.</td>
						</tr>
						<tr>
							<td><code>person-1-email</code></td>
							<td><code>application.people[0].email</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-mobile</code></td>
							<td><code>application.people[0].mobile</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-other-phone</code></td>
							<td><code>application.people[0].other-phone</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>n/a</code></td>
							<td><code>application.people[0].occupancies[0].occupancy-situation</code></td>
							<td>Conditionally set to <code>"Current"</code> if <strong>ALL</strong> <code>leads.person-1-address-1-*</code> fields are available and valid</td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-number</code></td>
							<td><code>application.people[0].occupancies[0].address.street-number</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-name</code></td>
							<td><code>application.people[0].occupancies[0].address.street-name</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-street-type</code></td>
							<td><code>application.people[0].occupancies[0].address.street-type</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-suburb</code></td>
							<td><code>application.people[0].occupancies[0].address.suburb</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-state</code></td>
							<td><code>application.people[0].occupancies[0].address.state</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-postcode</code></td>
							<td><code>application.people[0].occupancies[0].address.postcode</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>person-1-address-1-country</code></td>
							<td><code>application.people[0].occupancies[0].address.country</code></td>
							<td></td>
						</tr>
						<tr>
							<td><code>purchase-1-kind</code></td>
							<td><code>application.purchases[0].kind_id</code></td>
							<td>If <strong>SET</strong> and is <strong>VALID</strong>, creates purchase record else all the other <code>leads.purchase-1-*</code> fields are <strong>IGNORE</strong>.</td>
						</tr>
						<tr>
							<td><code>purchase-1-purchase-price</code></td>
							<td><code>application.purchases[0].purchase-price</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-nvic</code></td>
							<td><code>application.purchases[0].nvic</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-year-of-manufacture</code></td>
							<td><code>application.purchases[0].year-of-manufacture</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-make</code></td>
							<td><code>application.purchases[0].make</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-model</code></td>
							<td><code>application.purchases[0].model</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
						</tr>
						<tr>
							<td><code>purchase-1-variant</code></td>
							<td><code>application.purchases[0].variant</code></td>
							<td>if <code>leads.purchase-1-kind</code> was <strong>SET</strong> and <strong>VALID</strong>, simply map to the purchase resource.</td>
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
							<td><span class="resource-method">Patch</span></td>
							<td><span class="resource-endpoint"><code>leads/{id}?run-expand</code></span></td>
							<td><span class="resource-description">Expands the created leads into a full app.</span></td>
							<td><a class="btn btn-tertiary" href="#example-patch-1">Go to Example</a></td>
						</tr>
						<tr>
							<td><span class="resource-method">Patch</span></td>
							<td><span class="resource-endpoint"><code>leads/{id}?run-expand&include=application</code></span></td>
							<td><span class="resource-description">Expands the created leads into a full app <b>and</b> includes the application in the response payload.</span></td>
							<td><a class="btn btn-tertiary" href="#example-patch-2">Go to Example</a></td>
						</tr>
					</tbody>
				</table>
			</div>

			<h4>Examples</h4>

			<div class="example" id="example-patch-1">
				<h6><span class="example-method">Patch</span> <code>leads/{id}?run-expand</code></span></h6>
				<p>

				Request body:

				@include('api-docs.resources.leads.blade.request-leads-expand')

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.leads.blade.patch-leads-expand')

				</p>

			</div>

			<div class="example" id="example-patch-2">
				<h6><span class="example-method">Patch</span> <code>leads/{id}?run-expand&include=application</code></span></h6>
				<p>

				Request body:

				@include('api-docs.resources.leads.blade.request-leads-expand')

				<p>Response status: <code>200 OK</code></p>

				<p>Response body:

				@include('api-docs.resources.leads.blade.patch-leads-expand-include')

				</p>

			</div>

		</div>

	</div>

</div>
