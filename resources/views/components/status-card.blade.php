@props(['count' => 0, 'label' => '', 'color' => 'gray', 'icon' => '', 'route' => ''])

@php
    $accentMap = [
        'text-blue-600' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'hover' => 'hover:text-blue-700'],
        'text-yellow-600' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'hover' => 'hover:text-amber-700'],
        'text-green-600' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'hover' => 'hover:text-emerald-700'],
        'text-emerald-600' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'hover' => 'hover:text-green-800'],
    ];
    $accent = $accentMap[$color] ?? ['bg' => 'bg-gray-50', 'text' => 'text-gray-600', 'hover' => 'hover:text-gray-700'];
@endphp

<div class="metric-card">
    <div class="metric-label">
        @if($icon)
            <span class="{{ $accent['text'] }}">{!! $icon !!}</span>
        @endif
        {{ $label }}
    </div>
    <div class="metric-value">{{ $count }}</div>
    @if($route)
        <div class="mt-3">
            <a href="{{ $route }}" class="text-[13px] {{ $accent['text'] }} {{ $accent['hover'] }} font-medium">
                Lihat semua &rarr;
            </a>
        </div>
    @endif
</div>
