@php
    $examples = [
        'guid' => [
            [
                'method'      => 'Get | Patch | Delete',
                'endpoint'    => 'applications/1?key[guid]=18f8543f-6d7d-470a-afa4-03011929',
                'description' => 'Grants access to Guest Application with ID: 1',
            ],
            [
                'method'      => 'Get',
                'endpoint'    => 'applications?key[guid]=18f8543f-6d7d-470a-afa4-03011929,03011929-e58c-4e06-a880-d30442e8a232',
                'description' => 'Returns accessible applications and guest application with the given GUID(s)',
            ],
            [
                'method'      => 'Get',
                'endpoint'    => 'applications/1/loans?key[guid]=18f8543f-6d7d-470a-afa4-03011929',
                'description' => "Grants access to Guest Application's loans (with application ID: 1)",
            ],
            [
                'method'      => 'Get | Patch | Delete',
                'endpoint'    => 'loans/2?key[guid]=18f8543f-6d7d-470a-afa4-03011929',
                'description' => "Grants access to Guest Application's Loan with ID: 2",
            ],
            [
                'method'      => 'Get',
                'endpoint'    => 'people/1/incomes?key[guid]=18f8543f-6d7d-470a-afa4-03011929',
                'description' => "Grants access to Guest Application's person's incomes (with person ID: 1)",
            ],
        ]
    ];
@endphp

<div class="section">
	<div class="item" id="modifier-keys">

		<h3 class="item-title">Keys</h3>

		<div class="item-content">

            <p>Some records are not accessible by default. <strong>Keys</strong> are used to get access to them. It's used as a query param and follows the following format: <code>key[name]=value(s)</code></p>

			<h4>Accessing Guest Apps</h4>

            <p>Guest apps are filtered out in <code>get</code> index requests and are only accessible (<code>get, update, delete</code>) when a <code>guid</code> key is provided.</p>

            <h4 class="pb-3">Example Requests</h4>

            <div class="table-responsive mb-5">
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>Methods</th>
                            <th>Endpoint</th>
                            <th>Description</th>
                            {{-- <th></th> --}}
                        </tr>
                    </thead>
                    <tbody>

                    @foreach($examples['guid'] as $example)

                        <tr>
                            <td><span class="resource-method">{{ $example['method'] }}</span></td>
                            <td><span class="resource-endpoint"><code>{{ $example['endpoint'] }}</code></span></td>
                            <td><span class="resource-description">{{ $example['description'] }}</span></td>
                            {{-- <td><a class="btn btn-tertiary" href="#{{ $example['id'] }}">Go to Example</a></td> --}}
                        </tr>

                    @endforeach


                    </tbody>
                </table>
            </div>
		</div>

	</div>
</div>
