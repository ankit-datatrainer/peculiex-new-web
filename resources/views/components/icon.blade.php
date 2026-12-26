@props(['name', 'size' => 20, 'stroke' => 2])
@php
    $brand = \App\Support\Icons::BRAND[$name] ?? null;
    $line = \App\Support\Icons::LINE[$name] ?? '';
@endphp
@if($brand)
<svg {{ $attributes->merge(['class' => 'icon']) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">{!! $brand !!}</svg>
@else
<svg {{ $attributes->merge(['class' => 'icon']) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $line !!}</svg>
@endif
