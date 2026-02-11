@props(['type' => 'info'])
<div {{ $attributes->merge(['class' => "alert alert-{$type}"]) }} role="alert">
    @if (isset($title))
        <h4 class="alert-heading">{{ $title }}</h4>
    @endif
    {{ $slot }}
</div>
