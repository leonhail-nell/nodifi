@props([
  'contextData',
  'userInput',
  'taskPrompt' => null
])

Here is the RAG data containing lender policy information:

<rag_data>
<x-insights.documents :documents="$contextData" />
</rag_data>

Here is the user's question about lending requirements:

<question>
{{ $userInput }}
</question>

@if($taskPrompt)
{{ $taskPrompt }}
@else
@include('prompts.default-task-prompt')
@endif
