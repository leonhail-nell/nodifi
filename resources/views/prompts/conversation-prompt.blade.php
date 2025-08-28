@props([
  'contextData',
  'userInput'
])

# Background Data, Documents and Images

<x-insights.documents :documents="$contextData" />

# User Query

{{ $userInput }}
