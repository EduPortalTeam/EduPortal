@props(['icon' => 'B/E', 'title', 'description', 'href' => null, 'action' => null])

<div {{ $attributes->class(['empty-state']) }}>
    <span class="empty-state-icon" aria-hidden="true">{{ $icon }}</span>
    <h2>{{ $title }}</h2>
    <p>{{ $description }}</p>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @elseif ($href && $action)
        <a class="btn btn-outline-dark" href="{{ $href }}">{{ $action }} ↗</a>
    @endif
</div>
