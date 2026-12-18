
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

    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #1f2937;
            background: #ffffff;
        }

        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            border-bottom: 1px solid #e5e7eb;
            padding: 18px 0;
        }

        .brand-name {
            font-size: 25px;
            font-weight: 800;
            color: #1f2937;
            text-decoration: none;
            letter-spacing: -1px;
        }

        .brand-name span {
            color: #6b7280;
        }

        .navbar .nav-link {
            color: #4b5563;
            font-weight: 500;
            margin: 0 9px;
        }

        .navbar .nav-link:hover {
            color: #111827;
        }

        .login-btn {
            border: 1px solid #d1d5db;
            color: #374151;
            border-radius: 8px;
            padding: 9px 18px;
            font-weight: 600;
        }

        .login-btn:hover {
            background: #f3f4f6;
        }

        .school-btn {
            background: #374151;
            color: white;
            border-radius: 8px;
            padding: 10px 18px;
            font-weight: 600;
            text-decoration: none;
        }

        .school-btn:hover {
            background: #111827;
            color: white;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(
                120deg,
                #f9fafb 0%,
                #f3f4f6 55%,
                #e5e7eb 100%
            );
            padding: 100px 0;
            overflow: hidden;
        }

        .hero-tag {
            display: inline-block;
            background: #ffffff;
            color: #4b5563;
            border: 1px solid #e5e7eb;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: clamp(38px, 5vw, 58px);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -2px;
            color: #111827;
        }

        .hero h1 span {
            color: #6b7280;
        }

        .hero p {
            color: #6b7280;
            font-size: 17px;
            line-height: 1.8;
            max-width: 540px;
            margin-top: 20px;
        }

        .primary-btn {
            background: #1f2937;
            color: #ffffff;
            padding: 14px 25px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
        }

        .primary-btn:hover {
            background: #111827;
            color: #ffffff;
        }

        .secondary-btn {
            background: #ffffff;
            color: #374151;
            border: 1px solid #d1d5db;
            padding: 14px 25px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
        }

        .secondary-btn:hover {
            background: #f9fafb;
        }

        .hero-visual {
            min-height: 370px;
            border-radius: 24px;
            background: linear-gradient(145deg, #d1d5db, #f9fafb);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.07);
        }

        .visual-card {
            background: rgba(255,255,255,0.9);
            border: 1px solid white;
            border-radius: 18px;
            padding: 28px;
            width: 100%;
            max-width: 320px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.06);
        }

        .visual-card h5 {
            font-weight: 700;
        }

        .visual-line {
            height: 9px;
            background: #e5e7eb;
            border-radius: 10px;
            margin-top: 15px;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .hero {
                padding: 65px 0;
            }

            .hero-visual {
                margin-top: 40px;
                min-height: 280px;
            }

            .navbar .nav-link {
                margin: 5px 0;
            }
        }

/* School Search Section */
.school-search {
    background: linear-gradient(180deg, #ffffff, #f9fafb);
}

.search-box {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 18px;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.05);
}

.search-input {
    min-height: 48px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    color: #374151;
}

.search-input:focus {
    border-color: #6b7280;
    box-shadow: 0 0 0 3px rgba(107, 114, 128, 0.12);
}

.search-btn {
    min-height: 48px;
    background: #374151;
    color: #ffffff;
    font-weight: 600;
    border-radius: 8px;
}

.search-btn:hover {
    background: #111827;
    color: #ffffff;
}

/* Featured Schools */
.featured-schools {
    background: #f9fafb;
}

.section-label {
    color: #6b7280;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;
}

.section-heading {
    color: #111827;
    font-size: 32px;
    font-weight: 800;
    letter-spacing: -1px;
}

.view-all-link {
    color: #374151;
    font-weight: 600;
    text-decoration: none;
}

.view-all-link:hover {
    color: #111827;
}

.school-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    overflow: hidden;
    height: 100%;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.school-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
}

.school-image {
    height: 210px;
    position: relative;
    background-size: cover;
    background-position: center;
}

.school-image-one {
    background-image: url('https://images.unsplash.com/photo-1562774053-701939374585?w=800');
}

.school-image-two {
    background-image: url('https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=800');
}

.school-image-three {
    background-image: url('https://images.unsplash.com/photo-1509062522246-3755977927d7?w=800');
}

.school-tag {
    position: absolute;
    top: 15px;
    left: 15px;
    background: #ffffff;
    color: #374151;
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}

.school-card-body {
    padding: 22px;
}

.school-board {
    color: #6b7280;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
}

.school-card-body h5 {
    font-weight: 700;
    color: #1f2937;
    margin-top: 10px;
}

.school-location {
    color: #6b7280;
    font-size: 14px;
    margin: 12px 0;
}

.school-features {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin-bottom: 20px;
}

.school-features span {
    background: #f3f4f6;
    color: #4b5563;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 500;
}

.school-card-footer {
    border-top: 1px solid #e5e7eb;
    padding-top: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.details-btn {
    background: #374151;
    color: #ffffff;
    text-decoration: none;
    padding: 9px 15px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
}

.details-btn:hover {
    background: #111827;
    color: #ffffff;
}

.compare-btn {
    border: none;
    background: transparent;
    color: #4b5563;
    font-weight: 600;
    font-size: 13px;
}

.compare-btn:hover {
    color: #111827;
}

/* Why Choose EduPortal */
.why-eduportal {
    background: linear-gradient(
        180deg,
        #ffffff 0%,
        #f3f4f6 100%
    );
}

.benefit-card {
    height: 100%;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 15px;
    padding: 30px 25px;
    transition: all 0.3s ease;
}

.benefit-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
    border-color: #d1d5db;
}

.benefit-icon {
    width: 55px;
    height: 55px;
    background: #f3f4f6;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    margin-bottom: 20px;
}

.benefit-card h5 {
    color: #1f2937;
    font-weight: 700;
    font-size: 18px;
    margin-bottom: 12px;
}

.benefit-card p {
    color: #6b7280;
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 0;
}

/* School Categories */
.category-section {
    background: #f3f4f6;
}

.category-card {
    display: block;
    height: 100%;
    padding: 30px 25px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 15px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.07);
    border-color: #d1d5db;
}

.category-icon {
    width: 58px;
    height: 58px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f4f6;
    border-radius: 13px;
    font-size: 27px;
    margin-bottom: 20px;
}

.category-card h5 {
    color: #1f2937;
    font-size: 19px;
    font-weight: 700;
    margin-bottom: 10px;
}

.category-card p {
    color: #6b7280;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 18px;
}

.category-card span {
    color: #374151;
    font-size: 14px;
    font-weight: 600;
}

/* How EduPortal Works */
.how-it-works {
    background: linear-gradient(
        180deg,
        #ffffff 0%,
        #f3f4f6 100%
    );
}

.process-card {
    height: 100%;
    position: relative;
    padding: 35px 25px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 15px;
    transition: all 0.3s ease;
}

.process-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
}

.process-number {
    color: #d1d5db;
    font-size: 34px;
    font-weight: 800;
    margin-bottom: 15px;
}

.process-icon {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    background: #f3f4f6;
    border-radius: 14px;
    font-size: 27px;
}

.process-card h5 {
    color: #1f2937;
    font-size: 19px;
    font-weight: 700;
    margin-bottom: 12px;
}

.process-card p {
    color: #6b7280;
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 0;
}

/* School Promotion Section */
.school-promotion {
    background: #f3f4f6;
}

.promotion-box {
    padding: 55px;
    background: linear-gradient(
        135deg,
        #374151 0%,
        #111827 100%
    );
    border-radius: 20px;
    color: #ffffff;
}

.promotion-label {
    display: inline-block;
    color: #d1d5db;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;
    margin-bottom: 18px;
}

.promotion-box h2 {
    max-width: 650px;
    font-size: 34px;
    font-weight: 750;
    line-height: 1.3;
    margin-bottom: 18px;
}

.promotion-box p {
    max-width: 620px;
    color: #d1d5db;
    font-size: 15px;
    line-height: 1.8;
    margin-bottom: 25px;
}

.promotion-btn {
    display: inline-block;
    padding: 13px 25px;
    background: #ffffff;
    color: #111827;
    border-radius: 8px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s ease;
}

.promotion-btn:hover {
    background: #e5e7eb;
    color: #111827;
    transform: translateY(-2px);
}

.promotion-visual {
    padding: 35px 20px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 16px;
}

.promotion-visual span {
    display: block;
    font-size: 65px;
    margin-bottom: 15px;
}

.promotion-visual h5 {
    color: #ffffff;
    font-weight: 700;
    margin-bottom: 10px;
}

.promotion-visual p {
    color: #d1d5db;
    font-size: 13px;
    margin: 0 auto;
}

@media (max-width: 768px) {
    .promotion-box {
        padding: 35px 25px;
    }

    .promotion-box h2 {
        font-size: 27px;
    }
}

/* Contact Section */
.contact-section {
    background: #ffffff;
}

.contact-info {
    padding: 20px 10px;
}

.contact-info h4,
.contact-form-box h4 {
    color: #1f2937;
    font-size: 23px;
    font-weight: 700;
    margin-bottom: 15px;
}

.contact-info > p {
    color: #6b7280;
    font-size: 15px;
    line-height: 1.8;
    margin-bottom: 30px;
}

.contact-detail {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 22px;
}

.contact-detail > span {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f4f6;
    border-radius: 10px;
    font-size: 20px;
    flex-shrink: 0;
}

.contact-detail h6 {
    color: #374151;
    font-weight: 700;
    margin-bottom: 5px;
}

.contact-detail p {
    color: #6b7280;
    font-size: 14px;
    margin: 0;
}

.contact-form-box {
    padding: 35px;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
}

.contact-form-box .form-label {
    color: #374151;
    font-size: 14px;
    font-weight: 600;
}

.contact-form-box .form-control,
.contact-form-box .form-select {
    padding: 12px 14px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 14px;
}

.contact-form-box .form-control:focus,
.contact-form-box .form-select:focus {
    border-color: #6b7280;
    box-shadow: 0 0 0 3px rgba(107, 114, 128, 0.12);
}

.contact-submit-btn {
    padding: 13px 25px;
    background: #1f2937;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.contact-submit-btn:hover {
    background: #111827;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .contact-form-box {
        padding: 25px 20px;
    }
}

/* EduPortal Footer */
.eduportal-footer {
    background: #111827;
    color: #ffffff;
}

.footer-brand {
    display: inline-block;
    color: #ffffff;
    font-size: 27px;
    font-weight: 800;
    text-decoration: none;
    margin-bottom: 15px;
}

.footer-brand span {
    color: #9ca3af;
}

.footer-description {
    max-width: 320px;
    color: #9ca3af;
    font-size: 14px;
    line-height: 1.8;
}

.eduportal-footer h6 {
    color: #ffffff;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 20px;
}

.eduportal-footer ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.eduportal-footer ul li {
    margin-bottom: 12px;
}

.eduportal-footer ul li a {
    color: #9ca3af;
    font-size: 14px;
    text-decoration: none;
    transition: color 0.3s ease;
}

.eduportal-footer ul li a:hover {
    color: #ffffff;
}

.footer-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    padding: 22px 0;
    border-top: 1px solid #374151;
}

.footer-bottom p {
    color: #9ca3af;
    font-size: 13px;
    margin: 0;
}

.footer-bottom-links {
    display: flex;
    gap: 22px;
}

.footer-bottom-links a {
    color: #9ca3af;
    font-size: 13px;
    text-decoration: none;
}

.footer-bottom-links a:hover {
    color: #ffffff;
}

@media (max-width: 768px) {
    .footer-bottom {
        flex-direction: column;
        align-items: flex-start;
    }
}
[x-cloak] {
    display: none !important;
}


    </style>
@vite('resources/js/home.js')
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
            board: 'CBSE'
        })
        &&
        !$store.schoolFilter.matches({
            name: 'Green Valley Public School',
            location: 'Mysuru, Karnataka',
            board: 'ICSE'
        })
        &&
        !$store.schoolFilter.matches({
            name: 'Bright Future Academy',
            location: 'Bengaluru, Karnataka',
            board: 'State Board'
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
                    board: 'CBSE'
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
                    board: 'ICSE'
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
                    board: 'State Board'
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

                    <form action="#" method="POST">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control"
                                    placeholder="Enter your name">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control"
                                    placeholder="Enter your email">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Subject</label>
                                <select class="form-select">
                                    <option value="">Select a subject</option>
                                    <option>School Enquiry</option>
                                    <option>List My School</option>
                                    <option>General Question</option>
                                    <option>Other</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" rows="5"
                                    placeholder="Write your message here..."></textarea>
                            </div>

                            <div class="col-12">
                                <button type="button" class="contact-submit-btn">
                                    Send Message →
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
