@php
    $breadcrumbListItems = collect($items ?? [])
        ->filter(fn ($item) => filled($item['label'] ?? null))
        ->values()
        ->map(function (array $item, int $index): array {
            $listItem = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['label'],
            ];

            if (! empty($item['url'])) {
                $listItem['item'] = $item['url'];
            }

            return $listItem;
        })
        ->all();

    $breadcrumbStructuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumbListItems,
    ];

    $breadcrumbJsonFlags = JSON_UNESCAPED_UNICODE
        | JSON_UNESCAPED_SLASHES
        | JSON_HEX_TAG
        | JSON_HEX_AMP
        | JSON_HEX_APOS
        | JSON_HEX_QUOT;
@endphp

@if (count($breadcrumbListItems) > 0)
    <script type="application/ld+json">{!! json_encode($breadcrumbStructuredData, $breadcrumbJsonFlags) !!}</script>
@endif
