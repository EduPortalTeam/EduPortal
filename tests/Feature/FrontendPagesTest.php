<?php

namespace Tests\Feature;

use Tests\TestCase;

class FrontendPagesTest extends TestCase
{
    public function test_homepage_shows_bangalore_education_brand_and_tagline(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('BangaloreEducation.com')
            ->assertSee('Your Complete Educational Discovery Platform in Bangalore.');
    }

    public function test_public_frontend_routes_render(): void
    {
        $paths = [
            '/', '/categories', '/categories/schools', '/institutions', '/institutions/demo-listing',
            '/courses', '/search', '/compare', '/favourites', '/reviews', '/enquiries', '/ai-search',
            '/updates', '/events', '/offers', '/articles', '/articles/demo-article', '/localities',
            '/about', '/contact', '/faq', '/advertise', '/terms', '/privacy', '/login',
            '/login/student-parent', '/login/institution-owner', '/login/admin', '/register',
            '/register/student-parent', '/register/institution-owner', '/forgot-password',
            '/reset-password', '/verify-email', '/dashboard/student', '/dashboard/institution',
            '/dashboard/admin', '/dashboard/admin/support', '/dashboard/admin/content',
            '/dashboard/admin/verification', '/dashboard/admin/finance', '/dashboard/admin/marketing',
            '/dashboard/admin/analytics', '/institution/register', '/institution/profile',
            '/institution/listings', '/institution/verification', '/institution/enquiries',
            '/institution/reviews', '/institution/courses', '/institution/facilities',
            '/institution/admissions', '/institution/analytics', '/plans', '/billing',
            '/advertising', '/promotions', '/notifications', '/support', '/account/settings',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_category_directory_shows_all_nineteen_education_sectors(): void
    {
        $response = $this->get('/categories');

        $response->assertOk();

        foreach ([
            'Schools', 'Intermediate / PU Colleges', 'Degree Colleges',
            'Engineering and Technology', 'Medical and Healthcare Education', 'Law Education',
            'Commerce and Management', 'Entrance Examination Coaching', 'Government Job Coaching',
            'Technical and Professional Training', 'Educational Books and Stationery',
            'Educational Infrastructure and Equipment', 'Online Education and E-Learning',
            'Skill Development and Vocational Training', 'Study Abroad Consultancy',
            'Educational Consultants and Academic Support', 'Tuition and Home Tutorials',
            'Educational Events and Activities', 'Student Accommodation and Support Services',
        ] as $categoryName) {
            $response->assertSee($categoryName);
        }
    }

    public function test_unknown_education_category_returns_not_found(): void
    {
        $this->get('/categories/not-a-category')->assertNotFound();
    }

    public function test_known_category_displays_its_subcategories(): void
    {
        $this->get('/categories/schools')
            ->assertOk()
            ->assertSee('Preschool & kindergarten')
            ->assertSee('International curriculum');
    }

    public function test_demo_institution_profile_exposes_browser_only_save_and_compare_actions(): void
    {
        $this->get('/institutions/demo-listing-01')
            ->assertOk()
            ->assertSee('Save demo favourite')
            ->assertSee('Add to demo comparison')
            ->assertSee('no account or backend data is changed');
    }

    public function test_login_and_registration_offer_only_supported_public_entry_paths(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Student / parent')
            ->assertSee('Institution owner')
            ->assertSee('Admin');

        $this->get('/register')
            ->assertOk()
            ->assertSee('Student / parent registration')
            ->assertSee('Institution owner registration')
            ->assertDontSee('Admin registration');

        $this->get('/register/admin')->assertNotFound();
    }

    public function test_login_page_exposes_role_based_demo_access_and_assistant_widget(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('DEMO LOGIN')
            ->assertSee('Preview a role workspace')
            ->assertSee('Login as Demo')
            ->assertSee('EduAssist')
            ->assertSee('No AI service or live institution data is connected.');
    }

    public function test_admin_workspace_navigation_is_scoped_to_the_selected_role_preview(): void
    {
        $this->get('/dashboard/admin/support')
            ->assertOk()
            ->assertSee('Support overview')
            ->assertSee('Issue resolution')
            ->assertDontSee('Revenue reports');

        $this->get('/dashboard/admin/finance')
            ->assertOk()
            ->assertSee('Payment records')
            ->assertSee('Refunds')
            ->assertDontSee('Issue resolution');
    }
}
