
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EduPortal | Find the Right School</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/home.css', 'resources/js/home.js'])
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">

            <!-- Brand -->
            <a class="brand-name" href="/">
                Edu<span>Portal.</span>
            </a>

            <!-- Mobile Menu -->
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation Links -->
            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#schools">Explore Schools</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#compare">Compare</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#about">About Us</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>

                <!-- Account Actions -->
                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    <a href="#" class="btn login-btn">Login</a>
                    <a href="#" class="school-btn">List Your School</a>
                </div>

            </div>
        </div>
    </nav>


    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">

                <!-- Hero Content -->
                <div class="col-lg-6">

                    <span class="hero-tag">
                        DISCOVER. EXPLORE. CHOOSE.
                    </span>

                    <h1>
                        Find the Right School
                        for Your Child's
                        <span>Bright Future.</span>
                    </h1>

                    <p>
                        Every child deserves the right learning environment.
                        Discover schools, explore facilities and compare
                        educational opportunities — all in one place.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="#schools" class="primary-btn">
                            Explore Schools →
                        </a>

                        <a href="#compare" class="secondary-btn">
                            Compare Schools
                        </a>
                    </div>

                </div>

                <!-- Hero Visual Placeholder -->
                <div class="col-lg-6">
                    <div class="hero-visual">

                        <div class="visual-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5>Find Your School</h5>
                                <span>🎓</span>
                            </div>

                            <p class="text-secondary small">
                                Explore educational opportunities near you.
                            </p>

                            <div class="visual-line"></div>
                            <div class="visual-line" style="width: 80%;"></div>
                            <div class="visual-line" style="width: 60%;"></div>

                            <div class="mt-4">
                                <span class="badge text-bg-light p-2">
                                    Explore Schools
                                </span>
                                <span class="badge text-bg-light p-2">
                                    Compare
                                </span>
                            </div>
                        </div>

                    </div>
                </div>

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

                <template x-for="(message, index) in messages"
                          :key="index">
                    <div class="chat-message"
                         :class="message.role === 'user'
                            ? 'user-message' : 'assistant-message'">

                        <div class="chat-bubble"
                             x-text="message.content">
                        </div>
                    </div>
                </template>

                <div class="chat-message assistant-message"
                     x-show="loading">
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

            <form class="ai-chat-input"
                  @submit.prevent="sendMessage()">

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

<!-- School Search Section -->

<section class="school-search py-5" id="schools">
    <div class="container">

        <div class="text-center mb-4">
            <span class="text-secondary fw-semibold small">
                START YOUR SEARCH
            </span>

            <h2 class="fw-bold mt-2">
                Find Schools That Fit Your Needs
            </h2>

            <p class="text-secondary">
                Search and discover schools based on your preferences.
            </p>
        </div>

        <div class="search-box p-4 p-lg-5">

            <form @submit.prevent="searchSchools()"
                  x-data="schoolSearch">

                <div class="row g-3 align-items-end">

                    <!-- School Name -->
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-semibold">
                            School Name
                        </label>

                        <input type="text"
                               class="form-control search-input"
                               x-model="schoolName"
                               placeholder="Enter school name">
                    </div>

                    <!-- Location -->
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-semibold">
                            Location
                        </label>

                        <input type="text"
                               class="form-control search-input"
                               x-model="location"
                               placeholder="Enter city or area">
                    </div>

                    <!-- School Type -->
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-semibold">
                            School Type
                        </label>

                        <select class="form-select search-input"
                                x-model="schoolType">
                            <option value="">All Types</option>
                            <option>Public</option>
                            <option>Private</option>
                            <option>International</option>
                        </select>
                    </div>

                    <!-- Education Board -->
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-semibold">
                            Education Board
                        </label>

                        <select class="form-select search-input"
                                x-model="board">
                            <option value="">All Boards</option>
                            <option>CBSE</option>
                            <option>ICSE</option>
                            <option>State Board</option>
                            <option>IB</option>
                        </select>
                    </div>

                    <!-- Search Button -->
                    <div class="col-lg-2 col-md-12">
                        <button type="submit"
                                class="btn search-btn w-100">
                            Search Schools
                        </button>
                        <button type="button"
                                class="btn btn-outline-secondary w-100 mt-2"
                                @click="resetSearch()">
                            Clear Filters
                        </button>
                    </div>

                </div>
            </form>

        </div>

    </div>
</section>

<!-- Featured Schools Section -->

<section class="featured-schools py-5" id="featured-schools">
    <div class="container">

        <!-- Section Heading -->
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <span class="section-label">EXPLORE EDUCATION</span>
                <h2 class="section-heading mt-2">
                    Featured Schools
                </h2>
                <p class="text-secondary mb-0">
                    Discover schools that offer great learning environments.
                </p>
            </div>

            <a href="#schools" class="view-all-link mt-3">
                Explore All Schools →
            </a>
        </div>

        <!-- School Cards and Comparison -->
        <div class="row g-4" x-data="schoolCompare">

            <!-- Comparison Counter -->
            <div class="col-12">
                <div class="d-flex justify-content-end">
                    <span class="text-secondary">
                        Selected for comparison:
                        <strong x-text="selectedSchools.length">0</strong> / 3
                    </span>
                </div>
            </div>

            <!-- Compare Selected Button -->
            <div class="col-12 text-end"
                 x-show="selectedSchools.length >= 2"
                 x-cloak>

                <button type="button"
                        class="btn btn-dark px-4 py-2"
                        @click="showComparison = true">
                    Compare Selected Schools
                </button>
            </div>
            <!-- No Results Message -->
<div class="col-12 text-center py-5"
     x-show="
        !$store.schoolFilter.matches({
            name: 'Example International School',
            location: 'Bengaluru, Karnataka',
            board: 'CBSE',
            type: 'International'
        })
        &&
        !$store.schoolFilter.matches({
            name: 'Green Valley Public School',
            location: 'Mysuru, Karnataka',
            board: 'ICSE',
            type: 'Public'
        })
        &&
        !$store.schoolFilter.matches({
            name: 'Bright Future Academy',
            location: 'Bengaluru, Karnataka',
            board: 'State Board',
            type: 'Private'
        })
     "
     x-cloak>

    <h5 class="text-secondary">No Schools Found</h5>

    <p class="text-secondary mb-0">
        Try changing your school name, location or education board.
    </p>

</div>

            <!-- School 1 -->
            <div class="col-lg-4 col-md-6"
                 x-show="$store.schoolFilter.matches({
                    name: 'Example International School',
                    location: 'Bengaluru, Karnataka',
                    board: 'CBSE',
                    type: 'International'
                 })">

                <div class="school-card">

                    <div class="school-image school-image-one">
                        <span class="school-tag">Featured</span>
                    </div>

                    <div class="school-card-body">
                        <span class="school-board">CBSE BOARD</span>

                        <h5>Example International School</h5>

                        <p class="school-location">
                            <span>📍</span> Bengaluru, Karnataka
                        </p>

                        <div class="school-features">
                            <span>Smart Classrooms</span>
                            <span>Sports</span>
                            <span>Library</span>
                        </div>

                        <div class="school-card-footer">
                            <a href="#" class="details-btn">View Details</a>

                            <button type="button"
                                    class="compare-btn"
                                    @click="toggleSchool('Example International School')"
                                    x-text="isSelected('Example International School') ? '✓ Added' : '+ Compare'">
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- School 2 -->
            <div class="col-lg-4 col-md-6"
                 x-show="$store.schoolFilter.matches({
                    name: 'Green Valley Public School',
                    location: 'Mysuru, Karnataka',
                    board: 'ICSE',
                    type: 'Public'
                 })">

                <div class="school-card">

                    <div class="school-image school-image-two">
                        <span class="school-tag">Featured</span>
                    </div>

                    <div class="school-card-body">
                        <span class="school-board">ICSE BOARD</span>

                        <h5>Green Valley Public School</h5>

                        <p class="school-location">
                            <span>📍</span> Mysuru, Karnataka
                        </p>

                        <div class="school-features">
                            <span>Science Lab</span>
                            <span>Transport</span>
                            <span>Library</span>
                        </div>

                        <div class="school-card-footer">
                            <a href="#" class="details-btn">View Details</a>

                            <button type="button"
                                    class="compare-btn"
                                    @click="toggleSchool('Green Valley Public School')"
                                    x-text="isSelected('Green Valley Public School') ? '✓ Added' : '+ Compare'">
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- School 3 -->
            <div class="col-lg-4 col-md-6"
                 x-show="$store.schoolFilter.matches({
                    name: 'Bright Future Academy',
                    location: 'Bengaluru, Karnataka',
                    board: 'State Board',
                    type: 'Private'
                 })">

                <div class="school-card">

                    <div class="school-image school-image-three">
                        <span class="school-tag">Featured</span>
                    </div>

                    <div class="school-card-body">
                        <span class="school-board">STATE BOARD</span>

                        <h5>Bright Future Academy</h5>

                        <p class="school-location">
                            <span>📍</span> Bengaluru, Karnataka
                        </p>

                        <div class="school-features">
                            <span>Playground</span>
                            <span>Activities</span>
                            <span>Labs</span>
                        </div>

                        <div class="school-card-footer">
                            <a href="#" class="details-btn">View Details</a>

                            <button type="button"
                                    class="compare-btn"
                                    @click="toggleSchool('Bright Future Academy')"
                                    x-text="isSelected('Bright Future Academy') ? '✓ Added' : '+ Compare'">
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- School Comparison Table -->
            <div class="col-12 mt-4"
                 x-show="showComparison && selectedSchools.length >= 2"
                 x-cloak>

                <div class="school-card p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">School Comparison</h4>

                        <button type="button"
                                class="btn btn-outline-secondary"
                                @click="showComparison = false">
                            Close
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered text-center align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>Details</th>

                                    <template x-for="school in selectedSchools" :key="school">
                                        <th x-text="school"></th>
                                    </template>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <th>Education Board</th>

                                    <template x-for="school in selectedSchools" :key="school">
                                        <td x-text="getSchoolDetails(school).board"></td>
                                    </template>
                                </tr>

                                <tr>
                                    <th>Location</th>

                                    <template x-for="school in selectedSchools" :key="school">
                                        <td x-text="getSchoolDetails(school).location"></td>
                                    </template>
                                </tr>

                                <tr>
                                    <th>Facilities</th>

                                    <template x-for="school in selectedSchools" :key="school">
                                        <td x-text="getSchoolDetails(school).facilities"></td>
                                    </template>
                                </tr>
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>


<!-- Why Choose EduPortal Section -->
<section class="why-eduportal py-5" id="about">
    <div class="container">

        <!-- Heading -->
        <div class="text-center mb-5">
            <span class="section-label">WHY EDUPORTAL</span>

            <h2 class="section-heading mt-2">
                Making School Selection Easier
            </h2>

            <p class="text-secondary mx-auto" style="max-width: 650px;">
                Choosing the right school is an important decision.
                We bring useful school information together to help
                parents make informed choices.
            </p>
        </div>

        <!-- Features -->
        <div class="row g-4">

            <!-- Feature 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="benefit-card">
                    <div class="benefit-icon">🔎</div>

                    <h5>Easy School Discovery</h5>

                    <p>
                        Discover schools based on location, education
                        board, school type and your preferences.
                    </p>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="benefit-card">
                    <div class="benefit-icon">⚖️</div>

                    <h5>Compare Schools</h5>

                    <p>
                        Review important school information side by side
                        to understand your available options.
                    </p>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="benefit-card">
                    <div class="benefit-icon">🏫</div>

                    <h5>Detailed School Profiles</h5>

                    <p>
                        Explore school facilities, infrastructure,
                        academics and other important information.
                    </p>
                </div>
            </div>

            <!-- Feature 4 -->
            <div class="col-lg-4 col-md-6">
                <div class="benefit-card">
                    <div class="benefit-icon">📚</div>

                    <h5>Academic Information</h5>

                    <p>
                        Understand available education boards,
                        classes and academic programs.
                    </p>
                </div>
            </div>

            <!-- Feature 5 -->
            <div class="col-lg-4 col-md-6">
                <div class="benefit-card">
                    <div class="benefit-icon">📍</div>

                    <h5>Location-Based Search</h5>

                    <p>
                        Find schools in preferred cities and nearby
                        areas to simplify your search.
                    </p>
                </div>
            </div>

            <!-- Feature 6 -->
            <div class="col-lg-4 col-md-6">
                <div class="benefit-card">
                    <div class="benefit-icon">🤝</div>

                    <h5>Direct School Enquiries</h5>

                    <p>
                        Find school contact information and connect
                        with institutions about admissions.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- School Categories Section -->
<section class="category-section py-5" id="categories">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">EXPLORE BY CATEGORY</span>
            <h2 class="section-heading mt-2">
                Find Schools That Match Your Needs
            </h2>
            <p class="text-secondary mx-auto" style="max-width: 650px;">
                Explore different school categories and discover
                the right learning environment for your child.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <a href="#schools" class="category-card">
                    <div class="category-icon">🧸</div>
                    <h5>Preschool</h5>
                    <p>Early learning and development for young children.</p>
                    <span>Explore Schools →</span>
                </a>
            </div>

            <div class="col-lg-4 col-md-6">
                <a href="#schools" class="category-card">
                    <div class="category-icon">📖</div>
                    <h5>Primary Schools</h5>
                    <p>Build strong foundations through quality education.</p>
                    <span>Explore Schools →</span>
                </a>
            </div>

            <div class="col-lg-4 col-md-6">
                <a href="#schools" class="category-card">
                    <div class="category-icon">🎓</div>
                    <h5>High Schools</h5>
                    <p>Support academic growth and essential life skills.</p>
                    <span>Explore Schools →</span>
                </a>
            </div>

            <div class="col-lg-4 col-md-6">
                <a href="#schools" class="category-card">
                    <div class="category-icon">🏫</div>
                    <h5>Senior Secondary</h5>
                    <p>Prepare students for higher education and future careers.</p>
                    <span>Explore Schools →</span>
                </a>
            </div>

            <div class="col-lg-4 col-md-6">
                <a href="#schools" class="category-card">
                    <div class="category-icon">🌍</div>
                    <h5>International Schools</h5>
                    <p>Explore globally oriented learning environments.</p>
                    <span>Explore Schools →</span>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- How EduPortal Works -->
<section class="how-it-works py-5" id="how-it-works">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">SIMPLE PROCESS</span>
            <h2 class="section-heading mt-2">
                How EduPortal Works
            </h2>
            <p class="text-secondary mx-auto" style="max-width: 650px;">
                Finding the right school for your child is easier
                with these three simple steps.
            </p>
        </div>

        <div class="row g-4 text-center">

            <div class="col-lg-4 col-md-6">
                <div class="process-card">
                    <div class="process-number">01</div>
                    <div class="process-icon">🔍</div>
                    <h5>Search Schools</h5>
                    <p>
                        Search for schools using location, school type
                        and education board.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="process-card">
                    <div class="process-number">02</div>
                    <div class="process-icon">⚖️</div>
                    <h5>Explore & Compare</h5>
                    <p>
                        Explore school profiles and compare important
                        details to understand your options.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="process-card">
                    <div class="process-number">03</div>
                    <div class="process-icon">🤝</div>
                    <h5>Connect With Schools</h5>
                    <p>
                        Find school contact information and enquire
                        about admissions.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Advertise With EduPortal -->
<section class="school-promotion py-5" id="advertise">
    <div class="container">
        <div class="promotion-box">
            <div class="row align-items-center">

                <div class="col-lg-8">
                    <span class="promotion-label">
                        FOR SCHOOLS & INSTITUTIONS
                    </span>

                    <h2>
                        Give Your School the Visibility It Deserves.
                    </h2>

                    <p>
                        Showcase your school's facilities, academic
                        programs and achievements. Help parents discover
                        your institution and connect with your school.
                    </p>

                    <a href="#contact" class="promotion-btn">
                        List Your School →
                    </a>
                </div>

                <div class="col-lg-4 text-center mt-4 mt-lg-0">
                    <div class="promotion-visual">
                        <span>🏫</span>
                        <h5>Grow Your School's Reach</h5>
                        <p>Connect with parents through EduPortal.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


<!-- Contact Section -->
<section class="contact-section py-5" id="contact">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">GET IN TOUCH</span>
            <h2 class="section-heading mt-2">
                Let's Connect
            </h2>
            <p class="text-secondary mx-auto" style="max-width: 600px;">
                Have questions about EduPortal or want to list your
                school? Send us a message.
            </p>
        </div>

        <div class="row g-5 align-items-start">

            <div class="col-lg-5">
                <div class="contact-info">
                    <h4>We'd Love to Hear From You</h4>

                    <p>
                        Whether you're a parent looking for the right
                        school or a school interested in joining
                        EduPortal, we're here to help.
                    </p>

                    <div class="contact-detail">
                        <span>📩</span>
                        <div>
                            <h6>Email</h6>
                            <p>Contact details will be added soon.</p>
                        </div>
                    </div>

                    <div class="contact-detail">
                        <span>🏫</span>
                        <div>
                            <h6>School Partnerships</h6>
                            <p>Connect with us to showcase your institution.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-form-box">
                    <h4>Send Us a Message</h4>

                    {{-- Non-JavaScript fallback feedback (server rendered) --}}
                    @if (session('contact_success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('contact_success') }}
                            @if (session('contact_reference'))
                                <br>Your reference number: <strong>{{ session('contact_reference') }}</strong>
                            @endif
                        </div>
                    @endif
                    @if (session('contact_error'))
                        <div class="alert alert-danger" role="alert">{{ session('contact_error') }}</div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" novalidate
                        x-data="contactForm" @submit.prevent="submit($el)">
                        @csrf

                        {{-- Honeypot: hidden from people, irresistible to bots --}}
                        <div style="position:absolute;left:-9999px;" aria-hidden="true">
                            <label for="contact-website">Leave this field empty</label>
                            <input type="text" id="contact-website" name="website"
                                tabindex="-1" autocomplete="off">
                        </div>
                        {{-- Signed render time, used for bot timing checks --}}
                        <input type="hidden" name="form_token"
                            value="{{ \App\Services\Contact\SpamGuard::issueToken() }}">

                        {{-- Live status message (JS) --}}
                        <div x-cloak x-show="status.message" class="alert"
                            :class="status.type === 'success' ? 'alert-success' : 'alert-danger'"
                            role="alert" aria-live="polite">
                            <span x-text="status.message"></span>
                            <template x-if="status.reference">
                                <span><br>Your reference number:
                                    <strong x-text="status.reference"></strong></span>
                            </template>
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label" for="contact-name">Full Name</label>
                                <input type="text" id="contact-name" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    :class="{ 'is-invalid': errors.name }"
                                    value="{{ old('name') }}" maxlength="100" required
                                    placeholder="Enter your name">
                                <div class="invalid-feedback d-block" x-cloak x-show="errors.name"
                                    x-text="errors.name"></div>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="contact-email">Email Address</label>
                                <input type="email" id="contact-email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    :class="{ 'is-invalid': errors.email }"
                                    value="{{ old('email') }}" maxlength="255" required
                                    placeholder="Enter your email">
                                <div class="invalid-feedback d-block" x-cloak x-show="errors.email"
                                    x-text="errors.email"></div>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="contact-phone">Phone Number (optional)</label>
                                <input type="tel" id="contact-phone" name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    :class="{ 'is-invalid': errors.phone }"
                                    value="{{ old('phone') }}" maxlength="20"
                                    placeholder="Enter your phone number">
                                <div class="invalid-feedback d-block" x-cloak x-show="errors.phone"
                                    x-text="errors.phone"></div>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="contact-category">Category</label>
                                <select id="contact-category" name="category"
                                    class="form-select @error('category') is-invalid @enderror"
                                    :class="{ 'is-invalid': errors.category }" required>
                                    <option value="">Select a category</option>
                                    @foreach (\App\Enums\EnquiryCategory::options() as $value => $label)
                                        <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback d-block" x-cloak x-show="errors.category"
                                    x-text="errors.category"></div>
                                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label" for="contact-subject">Subject</label>
                                <input type="text" id="contact-subject" name="subject"
                                    class="form-control @error('subject') is-invalid @enderror"
                                    :class="{ 'is-invalid': errors.subject }"
                                    value="{{ old('subject') }}" maxlength="150" required
                                    placeholder="What is your message about?">
                                <div class="invalid-feedback d-block" x-cloak x-show="errors.subject"
                                    x-text="errors.subject"></div>
                                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label" for="contact-message">Message</label>
                                <textarea id="contact-message" name="message" rows="5"
                                    class="form-control @error('message') is-invalid @enderror"
                                    :class="{ 'is-invalid': errors.message }"
                                    maxlength="5000" required
                                    placeholder="Write your message here...">{{ old('message') }}</textarea>
                                <div class="invalid-feedback d-block" x-cloak x-show="errors.message"
                                    x-text="errors.message"></div>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <button type="submit" class="contact-submit-btn"
                                    :disabled="loading" :aria-busy="loading">
                                    <span x-show="!loading">Send Message →</span>
                                    <span x-cloak x-show="loading">Sending...</span>
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Footer Section -->
<footer class="eduportal-footer">
    <div class="container">

        <div class="row g-4 py-5">

            <!-- Brand -->
            <div class="col-lg-4 col-md-6">
                <a href="#" class="footer-brand">
                    Edu<span>Portal.</span>
                </a>

                <p class="footer-description">
                    Helping parents discover, explore and compare
                    schools to make informed decisions about their
                    child's education.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h6>Quick Links</h6>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#schools">Explore Schools</a></li>
                    <li><a href="#featured-schools">Featured Schools</a></li>
                    <li><a href="#about">About Us</a></li>
                </ul>
            </div>

            <!-- For Parents -->
            <div class="col-lg-3 col-md-6">
                <h6>For Parents</h6>
                <ul>
                    <li><a href="#categories">School Categories</a></li>
                    <li><a href="#how-it-works">How It Works</a></li>
                    <li><a href="#schools">Find a School</a></li>
                    <li><a href="#contact">Contact Us</a></li>
                </ul>
            </div>

            <!-- For Schools -->
            <div class="col-lg-3 col-md-6">
                <h6>For Schools</h6>
                <ul>
                    <li><a href="#advertise">Advertise With Us</a></li>
                    <li><a href="#advertise">List Your School</a></li>
                    <li><a href="#contact">School Enquiries</a></li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© 2026 EduPortal. All rights reserved.</p>

            <div class="footer-bottom-links">
                <a href="#contact">Privacy Policy</a>
                <a href="#contact">Terms & Conditions</a>
            </div>
        </div>

    </div>
</footer>




    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
