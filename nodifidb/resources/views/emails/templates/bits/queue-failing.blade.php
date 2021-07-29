
<div style="font-family: Helvetica,Arial,sans-serif; color: black; background: #f6f8fb; padding: 30px; font-size:15px;">
	
	<div style="border-radius: 16px; background: #fff; padding: 40px;">
	
		<img src="{{ URL::to('/assets/tenant/'.$body['tenant'].'/img/logo.png') }}" style="width:200px; margin-bottom: 26px;">
		
		<div>
			<h1 style="margin-bottom: 30px;">Something's broke.</h1>
			<p> While the queue was processing, a job has failed.</p>
			<p>Job ID: {{ $body['job_id'] }}</p>
			<p>I retried it 3 times, before giving up.</p>
			<p>It's now in the failed_jobs table.</p>
		</div>
	
	</div>
	
</div>

