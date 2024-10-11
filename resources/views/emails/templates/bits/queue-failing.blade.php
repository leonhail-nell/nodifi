<div style="font-family: Helvetica,Arial,sans-serif; color: black; background: #f6f8fb; padding: 30px; font-size:15px;">

	<div style="border-radius: 16px; background: #fff; padding: 40px;">

		<img src="{{ URL::to('/assets/tenant/'.$body['tenant'].'/img/logo.png') }}" style="width:200px; margin-bottom: 26px;">

		<div>
			<h1 style="margin-bottom: 30px;">Something's broke.</h1>
			<p> While the queue was processing, a job has failed.</p>
			<p>Job Name: {{ $body['job_name'] }}</p>
			<p>Job ID: {{ $body['job_id'] }}</p>
			<p>Tenant: {{ $body['tenant'] }}</p>

			@if($body['data']['error'])
				<h4>Summary</h4>
				<p>message: {{ $body['data']['error']  }}</p>
			@else
				<h4>Summary</h4>
				<p>
					message: {{ $body['data']['error_message'] ?? 'N/A'  }}<br>
					tenant: {{ $body['data']['domain'] ?? '' }}
				</p>
				
				@if(isset($body['data']['app_id']))
					<h4>Application</h4>
					<p>
						id: {{ $body['data']['app_id'] }}<br>
						guid: {{ $body['data']['app_guid'] }}
					</p>
					<h4>Application Owner</h4>
					<p>
						id: {{ $body['data']['app_owner_id'] }}<br>
						username: {{ $body['data']['app_owner_username'] }}<br>
						email: {{ $body['data']['app_owner_email'] }}
					</p>
					<h4>Application Submitter</h4>
					<p>
						id: {{ $body['data']['app_submitter_id'] }}<br>
						username: {{ $body['data']['app_submitter_username'] }}<br>
						email: {{ $body['data']['app_submitter_email'] }}
					</p>
				@endif
				<br />
			@endif

			<p>I retried it 3 times, before giving up.</p>
			<p>It's now in the failed_jobs table.</p>
		</div>

	</div>

</div>
