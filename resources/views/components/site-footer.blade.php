<footer class="site-footer">
    <div class="container">
        <div class="row gy-5 footer-main">
            <div class="col-lg-4 col-md-6">
                <a class="brand-mark footer-brand" href="{{ route('home') }}"><span class="brand-symbol" aria-hidden="true">B</span><span class="brand-word">Bangalore<span>Education.com</span></span></a>
                <p class="footer-summary">A clearer way to discover education in Bangalore. Find the right next step, wherever you are in the learning journey.</p>
                <span class="city-note"><span class="status-dot"></span> Built for Bangalore</span>
            </div>
            <div class="col-6 col-lg-2 col-md-3">
                <h2 class="footer-heading">Discover</h2>
                <a href="{{ route('site.categories') }}">Education categories</a><a href="{{ route('site.institutions') }}">Institution directory</a><a href="{{ route('site.courses') }}">Courses & services</a><a href="{{ route('site.localities') }}">Localities</a>
            </div>
            <div class="col-6 col-lg-2 col-md-3">
                <h2 class="footer-heading">Resources</h2>
                <a href="{{ route('site.updates') }}">Education updates</a><a href="{{ route('site.events') }}">Events & admissions</a><a href="{{ route('site.faq') }}">Frequently asked questions</a><a href="{{ route('site.contact') }}">Contact us</a>
            </div>
            <div class="col-lg-3 col-md-6">
                <h2 class="footer-heading">For institutions</h2>
                <a href="{{ route('site.institution-register') }}">Register an institution</a><a href="{{ route('site.advertise') }}">Advertising</a><a href="{{ route('site.plans') }}">Plans & subscriptions</a><a href="{{ route('site.owner-dashboard') }}">Partner portal</a>
            </div>
        </div>
        <div class="footer-bottom"><span>© {{ date('Y') }} BangaloreEducation.com</span><div><a href="{{ route('site.privacy') }}">Privacy</a><a href="{{ route('site.terms') }}">Terms</a><a href="{{ route('site.support') }}">Support</a></div><span class="footer-location">Bangalore, Karnataka</span></div>
    </div>
</footer>
