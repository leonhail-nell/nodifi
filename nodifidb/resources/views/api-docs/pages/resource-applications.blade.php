
<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>CRUD operations for the {{ $data['resource']['plural'] }} resource.</p>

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

				   	@foreach($data['examples'] as $example)

					  <tr>
				         <td><span class="resource-method">{{ $example['method'] }}</span></td>
				         <td><span class="resource-endpoint"><code>{{ $example['endpoint-dynamic'] }}</code></span></td>
				         <td><span class="resource-description">{{ $example['description'] }}</span></td>
				         <td><a class="btn btn-tertiary" href="#{{ $example['id'] }}">Go to Example</a></td>
				      </tr>

				    @endforeach

					</tbody>
			    </table>
			 </div>

			@include('api-docs.bits.resource-auto-set-value', ['data' => $data])
			
			@include('api-docs.bits.resource-relationships', ['data' => $data])

			@include('api-docs.bits.resource-examples', ['data' => $data])