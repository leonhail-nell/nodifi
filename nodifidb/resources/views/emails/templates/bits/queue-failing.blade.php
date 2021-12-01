
<div style="font-family: Helvetica,Arial,sans-serif; color: black; background: #f6f8fb; padding: 30px; font-size:15px;">

	<div style="border-radius: 16px; background: #fff; padding: 40px;">

		<img src="{{ URL::to('/assets/tenant/'.$body['tenant'].'/img/logo.png') }}" style="width:200px; margin-bottom: 26px;">

		<div>
			<h1 style="margin-bottom: 30px;">Something's broke.</h1>
			<p> While the queue was processing, a job has failed.</p>
			<br />
			<p>Job ID: {{ $body['job_id'] }}</p>

			@if($body['data']['error'])
				<p>Message: {{ $body['data']['error']  }}</p>
			@else
				<h4> Other info </h4>
				<p>Message: {{ $body['data']['error_message']  }}</p>
				<p>Tenant: {{ $body['data']['domain'] }}</p>
				<p>App ID: {{ $body['data']['app_id'] }}</p>
				<p>App GUID: {{ $body['data']['app_guid'] }}</p>
				<p>App owner ID: {{ $body['data']['app_owner_id'] }}</p>
				<p>App owner username: {{ $body['data']['app_owner_username'] }}</p>
				<p>App owner email: {{ $body['data']['app_owner_email'] }}</p>
				<p>App submitter ID: {{ $body['data']['app_submitter_id'] }}</p>
				<p>App submitter username: {{ $body['data']['app_submitter_username'] }}</p>
				<p>App submitter email: {{ $body['data']['app_submitter_email'] }}</p>
				<br />
			@endif

			<p>I retried it 3 times, before giving up.</p>
			<p>It's now in the failed_jobs table.</p>
		</div>

	</div>

</div>
