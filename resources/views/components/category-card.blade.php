@props(['category', 'index', 'showSubcategories' => false])

<a {{ $attributes->merge(['class' => 'category-card']) }} href="{{ route('site.category', ['slug' => $category['slug']]) }}">
    <span class="category-number">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
    <span class="category-arrow" aria-hidden="true">↗</span>
    <h2>{{ $category['name'] }}</h2>
    <p>{{ $category['description'] }}</p>
    @if ($showSubcategories)
        <span class="category-cta">{{ count($category['subcategories']) }} subcategories · Explore ↗</span>
    @endif
</a>
