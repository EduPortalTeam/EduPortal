@props(['label', 'title', 'description'])

<article {{ $attributes->merge(['class' => 'dashboard-stat']) }}>
    <span>{{ $label }}</span>
    <strong>{{ $title }}</strong>
    <p>{{ $description }}</p>
</article>
