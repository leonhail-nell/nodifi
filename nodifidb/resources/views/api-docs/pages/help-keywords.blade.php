<div class="section">

	<div class="item">

		<h3 class="item-title">Keywords</h3>

		<div class="item-content">
			
			<p>Some resources and services use keywords to reference specific records in a finance application. For example, when the primary applicant record is unknown, it can still be referenced in a configuration via the keyword <code>primary-applicant</code>. Then at run time, this keyword can be resolved to provide the reference to the actual record.
			
			<div id="part-priorities" class="alert alert-primary" role="alert">
			<h4>Part Priorities</h4>
			<p class="mb-0">The table below will make reference to part priorities. These priorities are defined via the <code>priority</code> attribute on the <code>parts</code> resource. The value for this field is inverted, in a sense. So the "highest" possible priority is a value of 1. Then any higher values indicate lower priority e.g. a priority of 1 is a higher priority than a value of 2, which is a high priority than a value of 3, and so on. If <code>parts.priority == null</code> or <code>parts.priority == 0</code> then this indicates the part has no priority which makes it lower priority than any part with its priority set e.g. priorities of 1, 2, 3 or 4 are all higher priorities than a value of null or 0.</p>
			</div>
			
			<div class="table-responsive mb-5">
				<table class="table table-striped table-sm  v-align-top">
					<thead>
						<tr>
							<th style="width:25%;">Keyword</th>
							<th style="width:15%;">Resource</th>
							<th style="width:60%;">Description</th>
						</tr>
					</thead>
					<tbody>
						<tr id="primary-applicant">
							<td><span class="keyword-keyword"><code>primary-applicant</code></span></td>
							<td><span class="keyword-resource"><code>mixed</code></span></td>
							<td><span class="keyword-description">
								<p>
								The primary applicant on the finance application. 
								</p>
								<p>
								On <b>consumer applications</b>, this will be the <code>people</code> record that has the <code>Applicant</code> part with the highest <a href="#part-priorities" target="_self">priority</a>.</p>
								<p>
								On <b>commercial applications</b> this will be a <code>businesses</code> record that has the <code>Applicant</code> part (there should only ever be 1 <code>Applicant</code> part on a commercial application). 
								</p>
								<p>
								The primary applicant's information is generally of greater importance/priority than any additional entities on the application, so this keyword, and variations of it (see below), are used frequently.
								</p>
								</span></td>
						</tr>
						<tr id="primary-person">
							<td><span class="keyword-keyword"><code>primary-person</code></span></td>
							<td><span class="keyword-resource"><code>people</code></span></td>
							<td><span class="keyword-description">
								<p>
								The primary person ( <code>people</code> record ) on the finance application. 
								</p>
								<p>
								On <b>consumer applications</b> this will be the same record as the <a href="#primary-applicant"><code>primary-applicant</code></a> record. 
								</p>
								<p>
								On <b>commercial applications</b> this will be the first <code>people</code> record playing a part for the <code>primary-businesses</code> record.
								</p>
								</span></td>
						</tr>
						<tr id="primary-business">
							<td><span class="keyword-keyword"><code>primary-business</code></span></td>
							<td><span class="keyword-resource"><code>people</code></span></td>
							<td><span class="keyword-description">
								<p>
								The primary business ( <code>businesses</code> record ) on the finance application. 
								</p>
								<p>
								On <b>commercial applications</b> this will be the same record as the <a href="#primary-applicant"><code>primary-applicant</code></a> record. 
								</p>
								<p>
								<b>consumer applications</b> do not have <code>businesses</code> records, so they therefor do not have a <code>primary-business</code>. 
								</p>
								</span></td>
						</tr>
					</tbody>
				</table>
			</div>

		</div>

	</div>

</div>
