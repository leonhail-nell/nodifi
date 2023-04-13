{{-- Updated Docs to use Complex Filter (FLEX1-5467) --}}

<div class="section">

<!-- 	<h2 class="section-title">Getting Started</h2> -->

	<!-- item -->

	<div class="item" id="introduction">

		<h3 class="item-title">Filtering</h3>

		<div class="item-content">

			<h4>Filtering by Attribute</h4>

			<p>Requests can be filtered using the <code>filter</code> query e.g. <strong>get</strong> <code>assets?filter[]=[{attribute}={value}]</code>. You can also filter for multiple attributes e.g. <strong>get</strong> <code>assets?filter[]=[{attribute1}={value1};{attribute2}={value2}]</code></p>

			<h4>Filtering by Related Records</h4>

			<p class="mb-3">Requests can be filtered by related records e.g. <strong>get</strong> <code>assets?filter[]=[{relationship}={related record id}]</code>.

			<p class="mb-3">Requests can also be filtered by related records like these:</p>

			<ul>
				<li><code>assets?filter[]=[{relationship}=null]</code>, which gets all resources that <b>DO NOT HAVE</b> a related record(s) with that relationship.</li>
				<li><code>assets?filter[]=[{relationship}!=null]</code>, which gets all resources that <b>DOES HAVE</b> a related record(s) with that relationship.</li>
			</ul>

			<h4>Filtering by Attributes on Related Record</h4>

			<p>Requests can be filtered by attributes on related records e.g. <strong>get</strong> <code>assets?filter[]=[{relationship}.{attribute}={value}]</code>.</p>

			<h4>Logical Filtering</h4>

			<p class="mb-3">Requests can also be filtered using logical conditions. Following the usual filter query, <code> resource?filter[]=[{condition}] </code> where <strong>condition</strong> can be: </p>

			<ul>
				<li> EQUALS (=). e.g. <code>[attribute=null], [relationship.attribute=404]</code></li>
				<li> NOT (!=). e.g. <code>[relationship.attribute!=null], [attribute!=3000]</code></li>
				<li> Greater/Less than (> <) e.g. <code>[attribute>29], [attribute<30]</code></li>
				<li> Greater than or Equal / Less than or Equal (>= <=) e.g. <code>[attribute>=29], [attribute<=30]</code></li>
				<li> LIKE (~) e.g. <code>[attribute~gmail], [attribute~Infringements]</code></li>
				<li> NOT LIKE (!~) e.g. <code>[relationship.attribute!~hotmail], [relationship.attribute!~Infringements]</code></li>
			</ul>

			<p class="mb-3">These logical conditions can be combined together to create more complex filters. Using the following symbols for the logical operators: </p>

			<ul>
				<li>OR - using a comma( , ) e.g. <code>[attribute!=null,attribute<=19]</code></li>
				<li>AND - using a semi-colon( ; ) e.g. <code>[attribute>=18;attribute<30]</code></li>
			</ul>

			<p class="mb-3">These conditions can also be nested to create a more robust filter. Examples below:</p>

			<ul>
				<li>[[condition1;condition2],condition3]</li>
				<li>[[condition1;condition2],[condition3;condition4]]</li>
			</ul>

			<p><strong>NOTE:</strong> Nested conditions can only be two levels deep. (i.e. <code>[[second-level-conditions],first-level-conditions]</code>). Anything deeper than this is not supported by the system and we suggest to refactor the filter desired.</p>

			<h4 class="pb-3">Examples</h4>

			 <div class="table-responsive mb-5">
			    <table class="table table-striped table-sm">
				   	<thead>
				      <tr>
				         <th>Request</th>
				         <th>Description</th>
				      </tr>
				   	</thead>
				   	<tbody>
					  <tr>
				         <td><span class="filter-example-request"><code>applications?filter[]=[guid=b666a296-4686-4eec-9b07-f82704ee627c]</code></span></td>
				         <td><span class="filter-example-description">Filters applications by guid</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>people?filter[]=[first-name=John;last-name=Smith]</code></span></td>
				         <td><span class="filter-example-description">Filters for people named John Smith</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>loans?filter[]=[requested-required-loan-amount=55000]</code></span></td>
				         <td><span class="filter-example-description">Filters for loans with a $55,000 loan amount</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>applications?filter[]=[users=11]</code></span></td>
				         <td><span class="filter-example-description">Filters for applications that are related to users id 11</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>applications?filter[]=[owner=22]</code></span></td>
				         <td><span class="filter-example-description">Filters for applications who's owner is users id 22. Note that <code>owner</code> is the name of the relationship on the <code>applications</code> resource, as opposed to being the related resource name <code>users</code></span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>assets?filter[]=[application=88,application=99]</code></span></td>
				         <td><span class="filter-example-description">Filters for assets that belong to application id 88 or 99. Note that <code>application</code> is the name of the relationship on the <code>assets</code> resource, as opposed to being the related resource name <code>applications</code></span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>applications?filter[]=[users.username=mike123]</code></span></td>
				         <td><span class="filter-example-description">Filters for applications that belong to a user with username <code>mike123</code>.
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>assets?filter[]=[asset-value=null]</code></span></td>
				         <td><span class="filter-example-description">Filters for assets that <strong>DON'T</strong> have an asset value</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>assets?filter[]=[asset-value!=null]</code></span></td>
				         <td><span class="filter-example-description">Filters for assets that have an asset value</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>assets?filter[]=[asset-value=5000,asset-value=6500,asset-value=8000]</code></span></td>
				         <td><span class="filter-example-description">Filters for assets that have an asset value of either 5000, 6500, <strong>or</strong> 8000</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>assets?filter[]=[asset-value>5000]</code></span></td>
				         <td><span class="filter-example-description">Filters for assets that have an asset value of <strong>greater than</strong> 5000</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>assets?filter[]=[asset-value<=8000]</code></span></td>
				         <td><span class="filter-example-description">Filters for assets that have an asset value of <strong>less than equal</strong> 8000</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>assets?filter[]=[asset-value>5000;asset-value<=8000]</code></span></td>
				         <td><span class="filter-example-description">Filters for assets that have an asset value of <strong>greater than</strong> 5000</span> <strong>AND</strong> <strong>less than equal</strong> 8000</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>occupancies?filter[]=[start-date>2020-01-01]</code></span></td>
				         <td><span class="filter-example-description">Filters for occupancies that have a start date <strong>later than</strong> 2020-01-01</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>occupancies?filter[]=[start-date>2020-02-29;end-date=null;residential-category!=Renting]</code></span></td>
				         <td><span class="filter-example-description">Filters for occupancies that have a start date <strong>later than</strong> 2020-02-29 <strong>AND</strong> without an end date <strong>AND</strong> residential category that <strong>IS NOT</strong> Renting</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>users?filter[]=[email~gmail]</code></span></td>
				         <td><span class="filter-example-description">Filters for users whose emails are <strong>LIKE</strong> gmail</span> (e.g. their value contains the substring "gmail")</td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>people?filter[]=[credit-status~Infringements;first-name~John]</code></span></td>
				         <td><span class="filter-example-description">Filters for people where credit-status is <strong>LIKE</strong> Infringements <strong>and</strong> first-name is <strong>LIKE</strong> John</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>applications?filter[]=[assets=null,assets=1,assets=2]</code></span></td>
				         <td><span class="filter-example-description">Filters for applications with related records with the id of 1 or 2 OR applications WITHOUT assets</td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>assets?filter[]=[[asset-value>5000;asset-value<=8000],[financial-institution=AdelaideBank;asset-value!=null]]</code></span></td>
				         <td><span class="filter-example-description">Filters for assets that either have an asset value of <strong>greater than</strong> 5000</span> and <strong>less than equal</strong> 8000</span> <strong>OR</strong> a financial institution of AdelaideBank and which asset value's not null. </td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>applications?filter[]=[[assets.asset-value>5000;assets.asset-value<=8000],[assets.financial-institution=AdelaideBank;assets.asset-value!=null]]</code></span></td>
				         <td><span class="filter-example-description">Same logic as the one above but retrieves the applications with the asset filter.</td>
				      </tr>
					</tbody>
			    </table>
			 </div>


		</div>

	</div>



</div>
