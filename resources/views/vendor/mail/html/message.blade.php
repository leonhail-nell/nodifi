<x-mail::layout :$accentColour :$logo>
    {{-- Header --}}
    <x-slot:header>
        <x-mail::header :url="config('app.url')">
            {{ config('app.name') }}
        </x-mail::header>
    </x-slot:header>

    @isset($logo)
    {{-- Message Header --}}
    <x-slot:message-header>
        <x-mail::message-header :$logo />
    </x-slot:message-header>
    @endisset


    {{-- Body --}}
    {{ $slot }}

    {{-- Subcopy --}}
    @isset($subcopy)
        <x-slot:subcopy>
            <x-mail::subcopy>
                {{ $subcopy }}
            </x-mail::subcopy>
        </x-slot:subcopy>
    @endisset

    {{-- Message Footer --}}
    @isset($messageFooter)
        <x-slot:message-footer>
            <x-mail::message-footer>
                {{ $messageFooter }}
            </x-mail::message-footer>
        </x-slot:message-footer>
    @endisset

    {{-- Footer --}}
    <x-slot:footer>
        <x-mail::footer />
    </x-slot:footer>
</x-mail::layout>
