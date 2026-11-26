@props([
    'items' => [],
    'margin' => 'mb-6',
])

@php
    $breadcrumbItems = collect($items)
        ->filter(fn ($item) => filled($item['label'] ?? null))
        ->values();
@endphp

@if ($breadcrumbItems->isNotEmpty())
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm text-gray-500 {{ $margin }}">
        @foreach ($breadcrumbItems as $item)
            @if (! $loop->first)
                <i class="fas fa-chevron-right text-xs" aria-hidden="true"></i>
            @endif

            @if ($item['current'] ?? false)
                <span aria-current="page" class="text-gray-700">{{ $item['label'] }}</span>
            @elseif (! empty($item['url']))
                <a href="{{ $item['url'] }}" class="transition hover:text-green-700">{{ $item['label'] }}</a>
            @else
                <span class="text-gray-700">{{ $item['label'] }}</span>
            @endif
        @endforeach
    </nav>
@endif
