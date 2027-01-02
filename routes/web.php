<?php
use App\Http\Controllers\ContactEnquiryController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;
// Homepage
Route::get('/', function () {
    return view('home');
})->name('home');

/* Public frontend page shells. Dynamic content is intentionally supplied by the API layer later. */
$frontendPages = [
    '/categories' => ['site.categories', 'Education categories', 'Browse the many ways to learn in Bangalore.', 'categories'],
    '/institutions' => ['site.institutions', 'Institution directory', 'Explore education providers across Bangalore.', 'directory'],
    '/courses' => ['site.courses', 'Courses & education services', 'Find classes, coaching, training and education support.', 'courses'],
    '/search' => ['site.search', 'Search education', 'Narrow your search across Bangalore education.', 'search'],
    '/compare' => ['site.compare', 'Compare institutions', 'Bring your shortlisted education options together.', 'compare'],
    '/favourites' => ['site.favourites', 'Your favourites', 'Keep your education shortlist close at hand.', 'favourites'],
    '/reviews' => ['site.reviews', 'Ratings & reviews', 'Read community feedback as verified reviews become available.', 'reviews'],
    '/enquiries' => ['site.enquiries', 'Education enquiries', 'Connect with an education provider.', 'enquiries'],
    '/ai-search' => ['site.ai-search', 'Conversational education search', 'Describe what you are looking for in your own words.', 'ai-search'],
    '/updates' => ['site.updates', 'Education updates', 'Admissions information and education news for Bangalore.', 'updates'],
    '/events' => ['site.events', 'Admissions & events', 'Keep track of education events and published admission dates.', 'events'],
    '/offers' => ['site.offers', 'Offers & promotions', 'Explore clearly labelled education promotions.', 'offers'],
    '/articles' => ['site.articles', 'Education articles & career guidance', 'Explore published education guides when editorial content is available.', 'articles'],
    '/localities' => ['site.localities', 'Bangalore localities', 'Explore education options by neighbourhood.', 'localities'],
    '/about' => ['site.about', 'About BangaloreEducation.com', 'A Bangalore-first place to explore education.', 'about'],
    '/contact' => ['site.contact', 'Contact BangaloreEducation.com', 'Send a question to the BangaloreEducation.com team.', 'contact'],
    '/faq' => ['site.faq', 'Frequently asked questions', 'Answers about using BangaloreEducation.com.', 'faq'],
    '/advertise' => ['site.advertise', 'Advertise with BangaloreEducation.com', 'Reach learners and families exploring education in Bangalore.', 'advertise'],
    '/terms' => ['site.terms', 'Terms and conditions', 'Terms for using BangaloreEducation.com.', 'policy'],
    '/privacy' => ['site.privacy', 'Privacy policy', 'Privacy information for BangaloreEducation.com visitors.', 'policy'],

    // Original role-based login landing page
    '/login' => ['site.login', 'Login', 'Choose your account type to access BangaloreEducation.com.', 'auth'],

    // Role-specific login pages
    '/login/student-parent' => ['site.login.student-parent', 'Student / parent login', 'Access your student or parent account.', 'auth'],
    '/login/institution-owner' => ['site.login.institution-owner', 'Institution owner login', 'Access your institution owner account.', 'auth'],
    '/login/admin' => ['site.login.admin', 'Admin login', 'Admin sign-in is managed by the existing authorization service.', 'auth'],

    // Registration and account pages
    '/register' => ['site.register', 'Create an account', 'Join BangaloreEducation.com to organise your education search.', 'auth'],
    '/register/student-parent' => ['site.register.student-parent', 'Student / parent registration', 'Create a student or parent account.', 'auth'],
    '/register/institution-owner' => ['site.register.institution-owner', 'Institution owner registration', 'Begin institution owner account registration.', 'auth'],
    '/forgot-password' => ['site.forgot-password', 'Reset your password', 'Request a secure password reset link.', 'auth'],
    '/reset-password' => ['site.reset-password', 'Choose a new password', 'Set a new password for your account.', 'auth'],
    '/verify-email' => ['site.verify-email', 'Email verification', 'Confirm your email address through the account service.', 'verify'],

    // Dashboards
    '/dashboard/student' => ['site.student-dashboard', 'Student & parent dashboard', 'Your education shortlist and enquiries.', 'dashboard'],
    '/dashboard/institution' => ['site.owner-dashboard', 'Institution owner dashboard', 'Manage your institution presence on BangaloreEducation.com.', 'dashboard'],
    '/dashboard/admin' => ['site.admin-dashboard', 'Admin dashboard', 'Review platform activity and content queues.', 'dashboard'],
    '/dashboard/admin/support' => ['site.admin-support', 'Support admin workspace', 'Manage support queries and issue status.', 'dashboard'],
    '/dashboard/admin/content' => ['site.admin-content', 'Content manager workspace', 'Prepare articles, announcements and education events.', 'dashboard'],
    '/dashboard/admin/verification' => ['site.admin-verification', 'Verification team workspace', 'Review institution verification submissions.', 'dashboard'],
    '/dashboard/admin/finance' => ['site.admin-finance', 'Finance admin workspace', 'Review billing and finance interfaces.', 'dashboard'],
    '/dashboard/admin/marketing' => ['site.admin-marketing', 'Marketing admin workspace', 'Prepare sponsored placements and promotions.', 'dashboard'],
    '/dashboard/admin/analytics' => ['site.admin-analytics', 'Analytics admin workspace', 'Review platform reporting interfaces.', 'dashboard'],

    // Institution management
    '/institution/register' => ['site.institution-register', 'Register your institution', 'Start preparing an education provider profile.', 'form'],
    '/institution/profile' => ['site.profile-management', 'Profile management', 'Prepare your public institution profile.', 'form'],
    '/institution/listings' => ['site.listing-management', 'Listing management', 'Organise the education listings connected to your account.', 'dashboard'],
    '/institution/verification' => ['site.verification', 'Institution verification', 'Review the verification steps for an institution profile.', 'form'],
    '/institution/enquiries' => ['site.owner-enquiries', 'Enquiry management', 'Review incoming learner and family enquiries.', 'dashboard'],
    '/institution/reviews' => ['site.review-management', 'Reviews management', 'Review moderation tools for institution accounts.', 'dashboard'],
    '/institution/courses' => ['site.owner-courses', 'Courses & specializations', 'Manage institution course information.', 'form'],
    '/institution/facilities' => ['site.owner-facilities', 'Facilities & gallery', 'Prepare facilities, photos and documents for a listing.', 'form'],
    '/institution/admissions' => ['site.owner-admissions', 'Admission information', 'Manage admission details for an institution listing.', 'form'],
    '/institution/analytics' => ['site.owner-analytics', 'Listing performance', 'Review listing performance when analytics are connected.', 'dashboard'],

    // Plans, billing and account tools
    '/plans' => ['site.plans', 'Plans & subscriptions', 'Review the subscription interface for education providers.', 'plans'],
    '/billing' => ['site.billing', 'Payments & invoices', 'Manage billing details and view invoices.', 'billing'],
    '/advertising' => ['site.ad-management', 'Advertisement management', 'Prepare a sponsored placement for review.', 'dashboard'],
    '/promotions' => ['site.promotion-management', 'Promotions management', 'Prepare and manage education promotions.', 'dashboard'],
    '/notifications' => ['site.notifications', 'Notifications', 'Updates related to your BangaloreEducation.com account.', 'dashboard'],
    '/support' => ['site.support', 'Support centre', 'Get help with your BangaloreEducation.com experience.', 'support'],
    '/account/settings' => ['site.settings', 'Account settings', 'Manage your account preferences.', 'form'],
];

foreach ($frontendPages as $uri => [$name, $title, $description, $type]) {
    Route::view($uri, 'pages.catalog', [
        'page' => compact('name', 'title', 'description', 'type'),
    ])->name($name);
}

// Firebase login page
Route::middleware('guest')->group(function () {
    Route::view('/login/firebase', 'auth.login')->name('login');
});

// Category details
Route::get('/categories/{slug}', function (string $slug): View {
    $category = collect(config('education.categories'))->firstWhere('slug', $slug);

    abort_if($category === null, 404);

    return view('pages.category', ['category' => $category]);
})->name('site.category');

// Institution details
Route::view('/institutions/{slug}', 'pages.institution')
    ->name('site.institution');

// Article details
Route::view('/articles/{slug}', 'pages.article')
    ->name('site.article');

// Homepage contact form
Route::post('/contact', [ContactEnquiryController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');
// AI Chatbot
Route::post('/chatbot/message', [ChatbotController::class, 'send'])
    ->middleware('throttle:10,1')
    ->name('chatbot.message');