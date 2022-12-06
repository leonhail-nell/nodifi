<div class="section">

	<div class="item">

		<h3 class="item-title">Keywords</h3>

		<div class="item-content">
			
			<p class="mb-3">Some resources and services use keywords to reference specific records in a finance application ( e.g. the quote service utilises keywords when defining its <a href="service-quote#mapping-from-applications">mapping from applications</a> ). 
			</p>
			
			<p class="mb-3">
			Keywords are used in situations where a configuration or block of logic needs to reference a record, but the actual record (id and.or resource) is unknown at the time. As an example, when the primary applicant record is unknown, it can still be referenced in a configuration or block of logic via the keyword <code>primary-applicant</code>. Then at run time, this keyword can be resolved to produce the reference to the actual record, and the logic can execute.
			</p>
			
			<p>
			In addition to providing a functional solution for situations like the one described above, keywords define a consistent, standardised terminology and convention for high-level referencing of key data within a Nodifi finance application. Meaning the relative data can be described accurately, reliably and efficiently, without getting bogged down with the lower-level concerns of record ids, resources and logic.
			</p>
			
			<h3 class="item-title">Definitions</h3>
		
			<div id="part-priorities" class="alert alert-primary" role="alert">
			<h4>Part Priorities</h4>
			<p class="mb-0">The definitions below will make reference to part priorities. These priorities are defined via the <code>priority</code> attribute on the <code>parts</code> resource. In a sense, the value for this field is inverted. The "highest" possible priority is a value of 1. Then any higher values indicate lower priority e.g. a priority of 1 is a higher priority than a value of 2, which is a higher priority than a value of 3, and so on. If <code>parts.priority == null</code> or <code>parts.priority == 0</code> then this indicates the part has no priority which makes it lower priority than any part with a defined priority e.g. priorities of 1, 2, 3, 10, 100 are all higher priorities than a value of null or 0.</p>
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
							
							<!-- Primary Applicant -->
							
							<tr>
								<td colspan="5" class="resource-table-subhead bg-dark" id="category-primary-applicant">Primary Applicant</td>
							</tr>
							<td><span class="keyword-keyword"><code>primary-applicant</code></span></td>
							<td><span class="keyword-resource"><code>(mixed)</code></span></td>
							<td><span class="keyword-description">
								<p>
								The primary applicant on the finance application. 
								</p>
								<p>
								On <b>consumer applications</b>, this will be the <code>people</code> record that has the <code>Applicant</code> part with the highest <a href="#part-priorities" target="_self">priority</a>.</p>
								<p>
								On <b>commercial applications</b> this will be the <code>businesses</code> record that has the <code>Applicant</code> part (there should only ever be 1 <code>Applicant</code> part on a commercial application). 
								But this is not always the case, for example a sole trader app is a commercial app, but the primary applicant is a person.
								</p>
								<p>
								The primary applicant's information is generally of greater importance/priority than any additional entities on the application, so this keyword, and variations of it (see below), are used frequently.
								</p>
								</span>
							</td>
						</tr>
							
						<!-- Primary Person -->
						
						<tr>
							<td colspan="5" class="resource-table-subhead bg-dark" id="category-primary-person">Primary Person</td>
						</tr>
						<tr id="primary-person">
							<td><span class="keyword-keyword"><code>primary-person</code></span></td>
							<td><span class="keyword-resource"><code>people</code></span></td>
							<td><span class="keyword-description">
								<p>
								The primary person ( <code>people</code> record ) on the finance application. 
								</p>
								<p>
								On <b>consumer applications</b> this will be the same record as the <a href="#primary-applicant"><code>primary-applicant</code></a> record e.g. the <code>people</code> record that has the <code>Applicant</code> part with the highest <a href="#part-priorities" target="_self">priority</a>. 
								</p>
								<p>
								On <b>commercial applications</b> this will be the first <code>people</code> record playing a part for the <code>primary-businesses</code> record.
								</p>
								</span>
							</td>
						</tr>
						<tr id="primary-person-current-income">
							<td><span class="keyword-keyword"><code>primary-person-current-income</code></span></td>
							<td><span class="keyword-resource"><code>incomes</code></span></td>
							<td><span class="keyword-description">
								<p>
								The current income for the <a href="#primary-person"><code>primary-person</code></a> on the finance application. 
								</p>
								<p>
								A person's current income is their <code>incomes</code> record where <code>incomes.income-situation == "Current"</code>.
								</p>
								</span>
							</td>
						</tr>
						<tr id="primary-person-previous-income">
							<td><span class="keyword-keyword"><code>primary-person-previous-income</code></span></td>
							<td><span class="keyword-resource"><code>incomes</code></span></td>
							<td><span class="keyword-description">
								<p>
								The previous income for the <a href="#primary-person"><code>primary-person</code></a> on the finance application. 
								</p>
								<p>
								A person's previous income is their <code>incomes</code> record where <code>incomes.income-situation == "Previous"</code>.
								</p>
								</span>
							</td>
						</tr>
						<tr id="primary-person-current-occupancy">
							<td><span class="keyword-keyword"><code>primary-person-current-occupancy</code></span></td>
							<td><span class="keyword-resource"><code>occupancies</code></span></td>
							<td><span class="keyword-description">
								<p>
								The current occupancy for the <a href="#primary-person"><code>primary-person</code></a> on the finance application. 
								</p>
								<p>
								A person's current occupancy is their <code>occupancies</code> record where <code>occupancies.occupancy-situation == "Current"</code>.
								</p>
								</span>
							</td>
						</tr>
						<tr id="primary-person-previous-occupancy">
							<td><span class="keyword-keyword"><code>primary-person-previous-occupancy</code></span></td>
							<td><span class="keyword-resource"><code>occupancies</code></span></td>
							<td><span class="keyword-description">
								<p>
								The previous occupancy for the <a href="#primary-person"><code>primary-person</code></a> on the finance application. 
								</p>
								<p>
								A person's previous occupancy is the most recent <code>occupancies</code> record where <code>occupancies.occupancy-situation == "Previous"</code>. 
								</p>
								<p>
								The most recent occupancy is the <code>occupancies</code> record with the most recent <code>occupancies.end-date</code>.
								</p>
								</span>
							</td>
						</tr>
							
						<!-- Primary Business -->
						
						<tr>
							<td colspan="5" class="resource-table-subhead bg-dark" id="category-primary-business">Primary Business</td>
						</tr>
						<tr id="primary-business">
							<td><span class="keyword-keyword"><code>primary-business</code></span></td>
							<td><span class="keyword-resource"><code>people</code></span></td>
							<td><span class="keyword-description">
								<p>
								The primary business ( <code>businesses</code> record ) on the finance application. 
								</p>
								<p>
								On <b>commercial applications</b> this will be the same record as the <a href="#primary-applicant"><code>primary-applicant</code></a> record e.g. the <code>businesses</code> record that has the <code>Applicant</code> part.
								</p>
								<p>
								<b>consumer applications</b> do not have <code>businesses</code> records, so they therefor do not have a <code>primary-business</code>. 
								</p>
								</span>
							</td>
						</tr>
							
						<!-- Other -->
						
						<tr>
							<td colspan="5" class="resource-table-subhead bg-dark" id="category-other">Other</td>
						</tr>
						<tr id="loan">
							<td><span class="keyword-keyword"><code>loan</code></span></td>
							<td><span class="keyword-resource"><code>loans</code></span></td>
							<td><span class="keyword-description">
								<p>
								The <code>loans</code> record on the finance application. There should always be 1 and only 1 per application.
								</p>
								</span></td>
						</tr>
						<tr id="purchase">
							<td><span class="keyword-keyword"><code>purchase</code></span></td>
							<td><span class="keyword-resource"><code>purchases</code></span></td>
							<td><span class="keyword-description">
								<p>
								The first <code>purchases</code> record on the finance application. Although applications can technically have multiple <code>purchases</code>, in the majority of finance applications, there is only ever 1.
								</p>
								</span>
							</td>
						</tr>
					</tbody>
				</table>
			</div>

		</div>

	</div>

</div>
