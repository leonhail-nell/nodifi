@props([
    'displayHeaderBorder' => true
])

<x-mail::table :display-header-border="$displayHeaderBorder">
    {{ $slot }}
</x-mail::table>
