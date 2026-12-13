@props([
    'for',
    'label',
    'help' => null,
    'width' => 'col-title-11',
])

<div class="col-auto {{ $width }}">
    <label for="{{ $for }}" class="warning">{{ $label }}</label>@if($help)<span class="slang-help">&nbsp;<i class="{{ $_style['icon_question_circle'] }}" data-tooltip="{{ $help }}"></i></span>@endif
</div>
