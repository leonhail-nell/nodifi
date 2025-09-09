@props([
  'contextData',
  'userInput',
  'taskPrompt' => null
])

# Document Context

<x-insights.documents :documents="$contextData" />

Example of document structure:
```
<document id="4563" score="0.83">
<content>
Maximum LTV of 110% of Retail value
</content>
</document>
```

# Immediate Task Description or Request

{{ $userInput }}

@if($taskPrompt)
{{ $taskPrompt }}
@else
@include('prompts.default-task-prompt')
@endif
