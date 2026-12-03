<?php

namespace Tests\Feature;

use App\Support\Cms;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_cms_pages_render_for_authenticated_admin(): void
    {
        $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'test-admin-password',
        ])->assertRedirect(route('admin.dashboard'));

        foreach ([
            '/admin/cms',
            '/admin/cms?tab=company',
            '/admin/cms?tab=about',
            '/admin/cms/seo',
            '/admin/cms/seo?tab=pages',
            '/admin/cms/seo?tab=technical',
            '/admin/cms/marketing',
            '/admin/cms/marketing?tab=testimonials',
            '/admin/cms/pages',
            '/admin/cms/media',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_cms_hero_and_company_changes_reflect_on_public_site(): void
    {
        $this->withServerVariables($this->admin())->put('/admin/cms/hero', [
            'eyebrow' => 'JAIPUR · HERITAGE SINCE 1980',
            'title_prefix' => 'Crafted plots',
            'title_accent' => 'for generations,',
            'title_suffix' => 'ready to build.',
            'subtitle' => 'Updated CMS subtitle for Jaipur families.',
            'primary_cta' => 'Explore townships',
            'spotlight_badge' => 'Open now',
        ])->assertSessionHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('Crafted plots')
            ->assertSee('Updated CMS subtitle for Jaipur families.')
            ->assertSee('Explore townships');

        // Reverting restores default headline copy
        $this->withServerVariables($this->admin())->post('/admin/cms/reset/hero')
            ->assertSessionHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('Homes drawn');
    }

    public function test_cms_marketing_offers_testimonials_and_careers_persist(): void
    {
        $this->withServerVariables($this->admin())->put('/admin/cms/offers', [
            'items' => [
                [
                    'title' => 'Monsoon Registry Advantage',
                    'project' => 'kedias-landmark',
                    'until' => '31 Aug',
                    'text' => 'Zero club fee on bookings closed this week.',
                ],
            ],
        ])->assertSessionHasNoErrors();

        $this->withServerVariables($this->admin())->put('/admin/cms/testimonials', [
            'items' => [
                [
                    'name' => 'Meenakshi & Rohit Jain',
                    'project' => 'Kedia Umang',
                    'quote' => 'Every document and cost sheet matched to the last rupee.',
                ],
            ],
        ])->assertSessionHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('Monsoon Registry Advantage')
            ->assertSee('Meenakshi &amp; Rohit Jain', false);

        $this->withServerVariables($this->admin())->put('/admin/cms/careers', [
            'items' => [
                [
                    'title' => 'Township Landscape Lead',
                    'team' => 'Design',
                    'type' => 'Full time',
                    'location' => 'Sikar Road, Jaipur',
                    'experience' => '6+ years',
                ],
            ],
        ])->assertSessionHasNoErrors();

        $this->get('/careers')
            ->assertOk()
            ->assertSee('Township Landscape Lead');

        Cms::reset('offers');
        Cms::reset('testimonials');
        Cms::reset('careers');
    }

    public function test_cms_seo_manager_overrides_meta_tags_analytics_and_robots(): void
    {
        $this->withServerVariables($this->admin())->put('/admin/cms/seo/global', [
            'default_title' => 'Kedia Jaipur Homes',
            'default_description' => 'Default Jaipur plots & villas description.',
            'default_keywords' => 'jaipur plots, kedia villas',
            'og_image' => '/assets/og-default.jpg',
            'robots' => 'index, follow',
            'google_verification' => 'verify-google-123',
            'bing_verification' => 'verify-bing-456',
            'ga4_id' => 'G-KEDIA12345',
            'gtm_id' => '',
            'schema_street' => 'Sikar Road HQ',
            'schema_city' => 'Jaipur',
            'schema_region' => 'Rajasthan',
            'schema_postal' => '302016',
            'robots_extra' => 'Disallow: /compare',
        ])->assertSessionHasNoErrors();

        $this->withServerVariables($this->admin())->put('/admin/cms/seo/pages', [
            'pages' => [
                'home' => [
                    'title' => 'Custom Home Meta Title | Kedia Builders',
                    'description' => 'Custom homepage search snippet managed via CMS.',
                    'keywords' => 'kedia jaipur custom kw',
                    'robots' => 'index, follow',
                ],
            ],
            'projects' => [
                'kedias-landmark' => [
                    'title' => 'Kedia Landmark Ajmer Road Plots | SEO Override',
                    'description' => 'Custom project SEO meta description.',
                    'keywords' => 'landmark ajmer road plots',
                    'robots' => 'index, follow',
                ],
            ],
        ])->assertSessionHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Custom Home Meta Title | Kedia Builders</title>', false)
            ->assertSee('Custom homepage search snippet managed via CMS.', false)
            ->assertSee('verify-google-123', false)
            ->assertSee('verify-bing-456', false)
            ->assertSee('G-KEDIA12345', false);

        $this->get('/projects/kedias-landmark')
            ->assertOk()
            ->assertSee('<title>Kedia Landmark Ajmer Road Plots | SEO Override</title>', false)
            ->assertSee('Custom project SEO meta description.', false);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Disallow: /compare');

        Cms::reset('seo');
    }
}
