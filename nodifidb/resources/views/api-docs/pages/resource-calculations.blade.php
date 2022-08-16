
<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>Read operations for the read-only {{ $data['resource']['plural'] }} resource. The values for this resource are populated from the application's data after the user runs the <code>calculate</code> service. Read more about that on the <a href="<?php echo url(config('api.docs.path').'/service-calculate') ?>">Calculate</a> page.</p>


			<h4 class="pb-3">Attributes</h4>

			 <div class="table-responsive mb-5">
			    <table class="table table-striped table-sm">
				   	<thead>
				      <tr>
				         <th>Attribute</th>
				         <th>Description</th>
				      </tr>
				   	</thead>
				   	<tbody>
					  <tr>
				         <td><span class="filter-example-request"><code>application-type</code></span></td>
				         <td><span class="filter-example-description">The application type. This is for Nodifi's categorisation purposes.</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>loan-amount</code></span></td>
				         <td><span class="filter-example-description">The total loan amount (once all purchases, deposits, trade-ins etc have been taken into account)</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>primary-applicant-id</code></span></td>
				         <td><span class="filter-example-description">The record id of the application's primary applicant</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>primary-applicant-type</code></span></td>
				         <td><span class="filter-example-description">The type (resource) of the application's primary applicant</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>primary-applicant-name</code></span></td>
				         <td><span class="filter-example-description">The name of the application's primary applicant. This is calculated from the primary person or primary business, depending on the application type</span></td>
				      </tr>
					  <tr>
				         <td><span class="filter-example-request"><code>app-loan-type</code></span></td>
				         <td><span class="filter-example-description">Combined summary of the application type and loan type.
						 <span class="resource-description">		
						 <br>
								Possible values are:

								@include('api-docs.bits.resource-enum-list', ['enumValues' => config('values.app_loan_types')])
						 </span></td>
				      </tr>
					</tbody>
			    </table>
			 </div>


			@include('api-docs.bits.resource', ['data' => $data])

		</div>

	</div>

</div>
