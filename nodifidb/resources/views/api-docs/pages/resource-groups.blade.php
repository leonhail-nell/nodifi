
<div class="section">

	<div class="item">

		<h3 class="item-title">{{ ucfirst($data['resource']['plural']) }}</h3>

		<div class="item-content">

			<h4>Description</h4>
			<p>Read operations for the {{ $data['resource']['plural'] }} resource.</p>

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


					  <tr>
				         <td><span class="resource-method">Get</span></td>
				         <td><span class="resource-endpoint"><code>groups/{id}/event-logs</code></span></td>
				         <td><span class="resource-description">Get all event-logs for a particular group record specified by {id}</span></td>
				         <td><a class="btn btn-tertiary" href="#example-particular">Go to Example</a></td>
				      </tr>

					</tbody>
			    </table>
			 </div>



			@include('api-docs.bits.resource-relationships', ['data' => $data])

			@include('api-docs.bits.resource-examples', ['data' => $data])

			{{-- events/{id}/event-logs --}}

			<div class="example" id="example-particular">
				<h6><span class="example-method">{{ $data['examples']['get-all']['method'] }}</span> <code>groups/{id}/event-logs</code></span></h6>
				<p>

				Request body: N/A
				</p>
				<p>Response status: <code>{{ $data['examples']['get-all']['status'] }}</code></p>
				<p>Response body:
				<pre>
					<code>
						{
	...
	"data": [
		{
			"type": "event-logs",
			"id": "1",
			"attributes": {
				"ip": "127.0.0.1"
			},
			"relationships": {
				"event": {
					"data": {
						"type": "events",
						"id": "1"
					}
				},
				"user": {
					"data": {
						"type": "users",
						"id": "1"
					}
				},
				"group": {
					"data": {
						"type": "groups",
						"id": "1"
					}
				},
				"application": {
					"data": {
						"type": "applications",
						"id": "1"
					}
				},
				"flow": {
					"data": {
						"type": "flows",
						"id": "1"
					}
				}
			}
		}
	]
}
					</code>
				</pre>
				</p>
			</div>

		</div>

	</div>

</div>

		</div>

	</div>

</div>