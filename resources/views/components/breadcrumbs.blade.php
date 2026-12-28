@props(['items'])

<nav aria-label="Breadcrumb">
    <ol class="page-breadcrumb">
        @foreach ($items as $item)
            <li>
                @if (! $loop->last && isset($item['url']))
                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                @else
                    <span aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
