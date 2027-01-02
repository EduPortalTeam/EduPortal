@extends('layouts.app')

@section('title', 'BangaloreEducation.com | Your Complete Educational Discovery Platform in Bangalore')

@section('content')
    @php
        $categories = array_slice(config('education.categories'), 0, 8);
        $localities = ['Indiranagar', 'Whitefield', 'Jayanagar', 'Koramangala', 'Hebbal', 'Yelahanka'];
    @endphp

    <section class="hero-section">
        <div class="container hero-container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6 hero-copy">
                    <div class="eyebrow"><span class="eyebrow-line"></span> BANGALORE, LEARNING, CONNECTED</div>
                    <h1>Find a learning path that <span>feels right.</span></h1>
                    <p class="hero-tagline">Your Complete Educational Discovery Platform in Bangalore.</p>
                    <p class="hero-description">Explore schools, colleges, courses and education services across Bangalore, all in one considered place.</p>
                    <div class="hero-actions"><a class="btn btn-dark btn-lg" href="{{ route('site.institutions') }}">Explore education <span aria-hidden="true">↗</span></a><button class="quiet-link btn btn-link" type="button" data-bs-toggle="modal" data-bs-target="#howBangaloreEducationWorks">How it works <span aria-hidden="true">→</span></button></div>
                    <div class="hero-footnote"><span class="mini-mark">B</span><span>Made for every stage of the Bangalore learning journey</span></div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-art" aria-label="Abstract architectural illustration">
                        <div class="art-sun"></div><div class="art-block art-block-one"></div><div class="art-block art-block-two"></div><div class="art-block art-block-three"></div><div class="art-line"></div>
                        <div class="art-caption"><span class="art-caption-mark">BE</span><span>Room to find<br>your next step.</span><span class="art-caption-arrow">↗</span></div>
                        <div class="art-note">EDUCATION, IN THE CITY</div>
                    </div>
                </div>
            </div>
            <x-education-search />
        </div>
        <div class="hero-index" aria-hidden="true">12°58' N · 77°35' E</div>
    </section>

    <section class="section-block category-section" id="categories">
        <div class="container">
            <div class="section-head"><div><span class="section-kicker">A PLACE TO BEGIN</span><h2>Explore by education type</h2><p>From a first classroom to a new professional direction.</p></div><a class="text-link" href="{{ route('site.categories') }}">All categories <span>↗</span></a></div>
            <div class="row g-3">
                @foreach ($categories as $category)
                    <div class="col-sm-6 col-lg-3"><x-category-card :category="$category" :index="$loop->index" /></div>
                @endforeach
            </div>
        </div>
    </section>

<!-- AI Conversational Search -->
<section class="ai-chat-section py-5" id="ai-assistant">
    <div class="container">

        <div class="text-center mb-4">
            <span class="section-label">EDUPORTAL AI ASSISTANT</span>
            <h2 class="section-heading mt-2">
                Find Your Ideal Institution
            </h2>
            <p class="text-secondary">
                Tell us what you are looking for. Our AI assistant
                will understand your requirements.
            </p>
        </div>

        <div class="ai-chat-box" x-data="chatbot">

            <div class="ai-chat-header">
                <div>
                    <h5 class="mb-1">🎓 EduPortal AI</h5>
                    <small>Educational discovery assistant</small>
                </div>
                <span class="ai-online-status">● Online</span>
            </div>

            <div class="ai-chat-messages" x-ref="messages">
                <template x-for="(message, index) in messages" :key="index">
                    <div class="chat-message"
                         :class="message.role === 'user' ? 'user-message' : 'assistant-message'">
                        <div class="chat-bubble" x-text="message.content"></div>
                    </div>
                </template>

                <div class="chat-message assistant-message" x-show="loading">
                    <div class="chat-bubble typing-indicator">
                        AI is thinking...
                    </div>
                </div>
            </div>

            <div class="ai-chat-error"
                 x-show="error"
                 x-text="error"
                 x-cloak>
            </div>

            <form class="ai-chat-input" @submit.prevent="sendMessage()">
                <input type="text"
                       class="form-control"
                       x-model="input"
                       placeholder="Example: I need a CBSE school in Bengaluru..."
                       :disabled="loading"
                       maxlength="2000"
                       autocomplete="off">

                <button type="submit"
                        class="btn btn-primary"
                        :disabled="loading || !input.trim()">
                    Send
                </button>
            </form>

            <div class="text-center mt-2">
                <small class="text-secondary">
                    AI-generated responses may need verification.
                </small>
            </div>

        </div>
    </div>
</section>

    <section class="section-block featured-section" id="institutions">
        <div class="container">
            <div class="section-head"><div><span class="section-kicker">FEATURED EDUCATION INSTITUTIONS</span><h2>Find a place to learn</h2><p>Browse providers and compare the details that matter to you.</p></div><a class="text-link" href="{{ route('site.institutions') }}">Open directory <span>↗</span></a></div>
            <div class="row g-3">
                @foreach ([['01', 'School education', 'Indiranagar'], ['02', 'Degree colleges', 'Whitefield'], ['03', 'Engineering & technology', 'Jayanagar']] as [$number, $type, $area])
                    <div class="col-md-6 col-xl-4"><article class="demo-listing-card"><div class="demo-listing-art"><span>{{ $number }}</span><small>ILLUSTRATIVE UI SAMPLE</small></div><div class="demo-listing-body"><span class="demo-label">DEMO LISTING · NOT A REAL INSTITUTION</span><h2>Demo listing {{ $number }}</h2><p>{{ $type }} · {{ $area }} (sample)</p><a class="btn btn-outline-dark" href="{{ route('site.institutions') }}">Browse directory</a></div></article></div>
                @endforeach
            </div>
            <p class="content-note"><span aria-hidden="true">ⓘ</span> These clearly labelled samples show the institution card layout only. No real institution, rating or review information is presented.</p>
        </div>
    </section>

    <section class="home-status-section"><div class="container"><div class="home-status-grid"><article><span class="section-kicker">TOP-RATED INSTITUTIONS</span><h2>Ratings will appear with verified reviews.</h2><p>No institution scores are published until real reviews are received and moderated.</p><a href="{{ route('site.reviews') }}">How reviews work <span>↗</span></a></article><article><span class="section-kicker">NEWLY REGISTERED</span><h2>Browse recently published profiles.</h2><p>New registration data is not connected yet; no listing count is displayed.</p><a href="{{ route('site.institutions') }}">Open institution directory <span>↗</span></a></article></div></div></section>

    <section class="locality-section section-block">
        <div class="container"><div class="locality-layout"><div><span class="section-kicker">CLOSER TO HOME</span><h2>Explore Bangalore<br>neighbourhood by neighbourhood.</h2><p>Browse education options around the places you know.</p><a class="text-link" href="{{ route('site.localities') }}">View all localities <span>↗</span></a></div><div class="locality-list">@foreach ($localities as $index => $locality)<a href="{{ route('site.localities', ['area' => $locality]) }}"><span class="locality-count">0{{ $index + 1 }}</span><span>{{ $locality }}</span><span class="locality-arrow">↗</span></a>@endforeach</div></div></div>
    </section>

    <section class="section-block course-section">
        <div class="container"><div class="section-head"><div><span class="section-kicker">LEARN SOMETHING NEW</span><h2>Courses, classes & services</h2><p>Education includes every way we choose to grow.</p></div><a class="text-link" href="{{ route('site.courses') }}">Explore learning <span>↗</span></a></div><div class="course-strip"><a href="{{ route('site.courses', ['type' => 'it-training']) }}"><span>01</span><strong>IT & technology training</strong><i>↗</i></a><a href="{{ route('site.courses', ['type' => 'tuition']) }}"><span>02</span><strong>Tuition & academic support</strong><i>↗</i></a><a href="{{ route('site.courses', ['type' => 'vocational']) }}"><span>03</span><strong>Vocational & career skills</strong><i>↗</i></a><a href="{{ route('site.courses', ['type' => 'coaching']) }}"><span>04</span><strong>Coaching & exam preparation</strong><i>↗</i></a></div></div>
    </section>

    <section class="updates-band section-block">
        <div class="container"><div class="updates-grid"><article class="update-panel"><div class="panel-top"><span class="section-kicker">FROM THE LEARNING DESK</span><span class="panel-symbol">↗</span></div><h2>Education updates,<br>when they matter.</h2><p>Admissions information, education news and useful city updates in one place.</p><a class="text-link" href="{{ route('site.updates') }}">Browse updates <span>↗</span></a><span class="empty-preview">New updates will appear here when published.</span></article><article class="event-panel"><div class="panel-top"><span class="section-kicker">MAKE A DATE</span><span class="calendar-mark">CALENDAR</span></div><h2>Admissions & upcoming events</h2><p>Keep an eye on open days, application windows and education events across Bangalore.</p><a class="btn btn-outline-dark" href="{{ route('site.events') }}">Explore the calendar <span>↗</span></a><div class="event-line"><span>EVENTS</span><span>Published dates will be listed here</span></div></article></div></div>
    </section>

    <section class="section-block articles-preview-section"><div class="container"><div class="section-head"><div><span class="section-kicker">GUIDES FOR YOUR NEXT STEP</span><h2>Education & career guidance</h2><p>Helpful articles will be published here after editorial content is available.</p></div><a class="text-link" href="{{ route('site.articles') }}">Browse articles <span>↗</span></a></div><div class="article-empty"><span class="article-empty-mark">B/E</span><div><strong>No articles published yet</strong><p>We’ll feature education guides, admissions explainers and career resources here.</p></div></div></div></section>

    <section class="section-block sponsored-section">
        <div class="container"><div class="section-head"><div><span class="section-kicker">SPONSORED SPACES</span><h2>Education advertising, clearly labelled.</h2><p>Registered providers and external advertisers have separate placement types.</p></div><a class="text-link" href="{{ route('site.advertise') }}">Advertise with us <span>↗</span></a></div><div class="sponsored-types"><article><span class="sponsored-label">SPONSORED · REGISTERED CLIENT</span><h3>Institution placements</h3><p>Promoted profiles from registered education providers will appear in this space.</p><span class="placement-state">No registered client advertisements published</span></article><article><span class="sponsored-label">ADVERTISEMENT · EXTERNAL</span><h3>External education partners</h3><p>External organisation placements will be identified separately from institution listings.</p><span class="placement-state">External advertisement service pending</span></article></div><p class="content-note">Paid content will keep a visible Sponsored or Advertisement label.</p></div>
    </section>

    <section class="section-block why-section" id="about">
        <div class="container"><div class="why-heading"><span class="section-kicker">A MORE CONSIDERED SEARCH</span><h2>Education choices deserve<br>a clearer starting point.</h2></div><div class="row g-4"><div class="col-md-4"><article class="why-card"><span class="why-number">01</span><h3>Made for the whole journey</h3><p>Explore learning at every age, from school years to professional skills.</p></article></div><div class="col-md-4"><article class="why-card"><span class="why-number">02</span><h3>Focused on Bangalore</h3><p>Look across the city and narrow your search by neighbourhood and interest.</p></article></div><div class="col-md-4"><article class="why-card"><span class="why-number">03</span><h3>Built for informed choices</h3><p>Compare useful details and connect with providers as verified profiles become available.</p></article></div></div></div>
    </section>

    <section class="section-block process-section"><div class="container"><div class="section-head"><div><span class="section-kicker">A SIMPLE PLACE TO START</span><h2>How BangaloreEducation.com works</h2></div></div><div class="process-row"><div><span>01</span><h3>Explore</h3><p>Choose an education type or search by interest.</p></div><div><span>02</span><h3>Shortlist</h3><p>Save profiles and compare details that matter.</p></div><div><span>03</span><h3>Connect</h3><p>Send an enquiry to a provider when contact options are available.</p></div></div></div></section>

    <section class="institution-cta-section"><div class="container"><div class="institution-cta"><div><span class="section-kicker">FOR EDUCATORS & PROVIDERS</span><h2>Make your institution easier to discover.</h2><p>Register your organisation and prepare a clear, useful profile for Bangalore learners.</p></div><a class="btn btn-light btn-lg" href="{{ route('site.institution-register') }}">Register your institution <span>↗</span></a></div></div></section>

    <section class="section-block contact-home" id="contact"><div class="container"><div class="section-head"><div><span class="section-kicker">GET IN TOUCH</span><h2>We’re here to help.</h2><p>Questions about discovering education or listing your institution?</p></div><a class="text-link" href="{{ route('site.contact') }}">Contact page <span>↗</span></a></div>@include('components.contact-form')</div></section>

    <x-info-modal id="howBangaloreEducationWorks" title="A clearer way to explore." eyebrow="BANGALOREEDUCATION.COM" :action-href="route('site.categories')" action-label="Explore categories"><p>Start with an education category or search across Bangalore by interest and locality. Save and compare clearly labelled interface samples while provider profiles are prepared.</p><p class="mb-0">Verified institution information, reviews and admissions details will appear when connected services provide them.</p></x-info-modal>
@endsection
