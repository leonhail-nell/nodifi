@if($isEnabled)
    <div @class(['page-break' => $hasPageBreak]) @style(['margin-bottom: 48px' => !$hasPageBreak])>
        {{ $slot }}
    </div>
@endif
