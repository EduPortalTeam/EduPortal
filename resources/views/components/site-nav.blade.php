
<nav class="navbar navbar-expand-lg site-nav sticky-top" aria-label="Main navigation">
    <div class="container">
        <a class="brand-mark" href="{{ route('home') }}" aria-label="BangaloreEducation.com home">
            <span class="brand-symbol" aria-hidden="true">B</span><span class="brand-word">Bangalore<span>Education.com</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNavigation" aria-controls="siteNavigation" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="siteNavigation">
            <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-1">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="{{ route('site.categories') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">Explore</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('site.categories') }}">All categories</a></li>
                        <li><a class="dropdown-item" href="{{ route('site.institutions') }}">Institutions</a></li>
                        <li><a class="dropdown-item" href="{{ route('site.courses') }}">Courses & services</a></li>
                        <li><a class="dropdown-item" href="{{ route('site.localities') }}">Bangalore localities</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('site.institutions') }}">Institutions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('site.courses') }}">Courses & services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('site.updates') }}">Updates</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('site.about') }}">About</a>
                </li>
            </ul>

            <div class="nav-actions d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <a class="nav-icon-link" href="{{ route('site.favourites') }}" aria-label="Favourites">♡</a>

                <a class="btn btn-light btn-sm nav-login" href="{{ route('site.login') }}">Log in</a>

                <a class="btn btn-dark btn-sm nav-cta" href="{{ route('site.institution-register') }}">
                    List your institution <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </div>
</nav>
