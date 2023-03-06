<h4 id="resource-request">Auto Generated Fields</h4>

 <div class="table-responsive mb-5">
    <table class="table table-striped table-sm">
	   	<thead>
	      <tr>
	         <th>Field</th>
	         <th>Value</th>
	         <th>When</th>
	         <th></th>
	      </tr>
	   	</thead>
	   	<tbody>
		   	
	   	@foreach($data['resource']['auto-set-fields'] as $fieldSetData)
	   	
		  <tr>
	         <td><span><code>{{ $fieldSetData['field-name'] }}</code></span></td>
	         <td><span>{{ $fieldSetData['value'] }}</span></td>
	         <td><span>{!! $fieldSetData['when'] !!}</span></td>
	      </tr>
	      
	    @endforeach
		 
	      
		</tbody>
    </table>
 </div>
