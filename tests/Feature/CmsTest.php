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

        foreach (['/admin/cms', '/admin/cms/marketing', '/admin/cms/pages', '/admin/cms/media'] as $url) {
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
}
