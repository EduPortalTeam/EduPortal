<form class="hero-search" action="{{ route('site.search') }}" method="GET" x-data="searchForm" @submit="rememberSearch">
    <div class="search-intro"><span class="search-icon" aria-hidden="true">⌕</span><div><strong>What are you looking for?</strong><small>Start with a subject, institution or area</small></div></div>
    <label class="visually-hidden" for="hero-query">Search education</label>
    <input id="hero-query" class="form-control search-query" name="q" type="search" placeholder="Try engineering or Whitefield" value="{{ request('q') }}">
    <label class="visually-hidden" for="hero-category">Education category</label>
    <select id="hero-category" name="category" class="form-select search-category"><option value="">All education</option>@foreach (config('education.categories') as $category)<option value="{{ $category['slug'] }}" @selected(request('category') === $category['slug'])>{{ $category['name'] }}</option>@endforeach</select>
    <label class="visually-hidden" for="hero-locality">Bangalore locality</label>
    <select id="hero-locality" name="locality" class="form-select search-locality"><option value="">All Bangalore</option>@foreach (['Whitefield', 'Electronic City', 'Marathahalli', 'Indiranagar', 'Jayanagar', 'Rajajinagar', 'Malleshwaram', 'Yelahanka', 'Hebbal', 'Koramangala', 'HSR Layout', 'Banashankari', 'Basavanagudi', 'Sarjapur Road', 'Vijayanagar'] as $area)<option @selected(request('locality') === $area)>{{ $area }}</option>@endforeach</select>
    <button class="btn btn-dark search-submit" type="submit">Search <span aria-hidden="true">→</span></button>
</form>
