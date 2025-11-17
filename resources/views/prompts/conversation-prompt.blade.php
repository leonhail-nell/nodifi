@props([
  'contextData',
  'userInput'
])

# Document Context

<x-insights.documents :documents="$contextData" />

## Current Time
{{ NOW()->format('Y-m-d H:i:s') }}

# User Query

{{ $userInput }}

Use the scratchpad for your analysis:
<scratchpad>
[Analyse the user's question, identify key criteria, and review the RAG data to categorise lenders into groups]
</scratchpad>

Then provide your response in <response> tags.
