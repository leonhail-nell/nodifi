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
