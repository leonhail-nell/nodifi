@props([
  'primaryColour',
  'logo',
  'accentColour',
  'name',
  'url',
])

<x-mail::message :$primaryColour :$logo :$accentColour>
    {{ $slot }}

    <x-slot:message-footer>
      @isset($messageFooter)
        {{ $messageFooter }}
      @endisset
    </x-slot:message-footer>
</x-mail::message>
