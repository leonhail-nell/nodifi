@props([
  'documents',
])

@if($documents->isEmpty())
No relevant documents found for this query.
@else
<documents>
@foreach($documents as $document)
<document id="{{ $document->metadata->sourceId }}" score="{{ $document->score }}">
<content>
{{ $document->text }}
</content>
</document>
@endforeach
</documents>
@endif
