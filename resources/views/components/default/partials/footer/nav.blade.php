<nav {{ $attributes->class(['my-footer-nav']) }}>
    @foreach (config('myapp.headerNav') as $key => $val)
        @php
            $hasRoute = filled($val['name'] ?? null);

            $href = $hasRoute ? route($val['name'], $val['params'] ?? []) : $val['anchor'] ?? '#';

            $label = __($val['label'] ?? '');

            $classes = collect([
                'my-menu-item',
                ($val['name'] ?? 'anchor') . '-' . ($val['uri'] ?? $key),
                'item-' . $key,
            ])->implode(' ');
        @endphp
        <a class="{{ $classes }}" title="{{ $label }}" href="{{ $href }}">{{ $label }}</a>
    @endforeach

</nav>
