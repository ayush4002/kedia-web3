<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Unit;
use App\Support\Cms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Full database-backed CMS console for Kedia Builders:
 * Hero banner, Company details, About/Stats, Offers, Testimonials, Careers,
 * Leadership, Timeline/Construction phases, and Media & Gallery management.
 */
class CmsController extends Controller
{
    private const RESETTABLE_KEYS = [
        'hero',
        'company',
        'socials',
        'hold_hours',
        'about',
        'stats',
        'advisors',
        'testimonials',
        'offers',
        'careers',
        'leaders',
        'why_invest',
        'timeline',
        'construction',
        'landmarks',
        'gallery',
        'seo',
    ];

    public function index(Request $request)
    {
        return view('pages.admin.cms.index', [
            'activeTab' => in_array($request->query('tab'), ['hero', 'company', 'about'], true) ? $request->query('tab') : 'hero',
            'hero' => array_merge(Cms::defaultHero(), (array) Cms::get('hero', [])),
            'company' => Cms::get('company'),
            'socials' => Cms::get('socials'),
            'holdHours' => (int) Cms::get('hold_hours', 72),
            'about' => Cms::get('about'),
            'stats' => Cms::get('stats'),
            'advisors' => Cms::get('advisors'),
            'overridden' => Cms::overriddenKeys(),
        ]);
    }

    public function updateHero(Request $request)
    {
        $data = $request->validate([
            'eyebrow' => 'required|string|max:160',
            'title_prefix' => 'required|string|max:80',
            'title_accent' => 'required|string|max:80',
            'title_suffix' => 'required|string|max:80',
            'subtitle' => 'required|string|max:500',
            'primary_cta' => 'required|string|max:60',
            'spotlight_badge' => 'required|string|max:40',
        ]);

        Cms::set('hero', $data, 'general');

        return redirect()->route('admin.cms.index', ['tab' => 'hero'])->with('success', __('Hero section updated cleanly.'));
    }

    public function updateCompany(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:140',
            'founded' => 'required|integer|min:1900|max:2100',
            'tagline' => 'required|string|max:300',
            'phone' => 'required|string|max:40',
            'whatsapp' => 'required|string|max:40',
            'email' => 'required|email|max:140',
            'address' => 'required|string|max:300',
            'hours' => 'required|string|max:160',
            'lead_rera' => 'required|string|max:80',
            'hold_hours' => 'required|integer|min:1|max:720',
            'advisors_text' => 'required|string|max:1000',
            'socials' => 'nullable|array',
            'socials.*.label' => 'required|string|max:40',
            'socials.*.handle' => 'required|string|max:80',
            'socials.*.url' => 'required|url|max:255',
        ]);

        $phoneDigits = preg_replace('/[^0-9+]/', '', $data['phone']);
        $whatsappDigits = preg_replace('/\D/', '', $data['whatsapp']);

        $existingCompany = (array) Cms::get('company', []);
        $companyPayload = array_merge($existingCompany, [
            'name' => $data['name'],
            'founded' => (int) $data['founded'],
            'tagline' => $data['tagline'],
            'phone' => $data['phone'],
            'phone_href' => $phoneDigits,
            'whatsapp' => $data['whatsapp'],
            'whatsapp_href' => $whatsappDigits,
            'email' => $data['email'],
            'address' => $data['address'],
            'hours' => $data['hours'],
            'lead_rera' => $data['lead_rera'],
        ]);

        Cms::set('company', $companyPayload, 'general');
        Cms::set('hold_hours', (int) $data['hold_hours'], 'general');

        if (!empty($data['socials'])) {
            Cms::set('socials', array_values($data['socials']), 'general');
        }

        $advisors = collect(preg_split('/\r?\n/', $data['advisors_text']))
            ->map(fn ($a) => trim($a))
            ->filter()
            ->values()
            ->all();

        if (!empty($advisors)) {
            Cms::set('advisors', $advisors, 'general');
        }

        return redirect()->route('admin.cms.index', ['tab' => 'company'])->with('success', __('Company details, contacts, socials, and advisors saved.'));
    }

    public function updateAbout(Request $request)
    {
        $data = $request->validate([
            'intro' => 'required|string|max:1500',
            'portfolio' => 'required|string|max:1500',
            'vision' => 'required|string|max:1500',
            'mission' => 'required|string|max:1500',
            'stats' => 'required|array|min:1|max:6',
            'stats.*.value' => 'required|string|max:20',
            'stats.*.suffix' => 'nullable|string|max:10',
            'stats.*.label' => 'required|string|max:80',
            'stats.*.plain' => 'nullable|boolean',
        ]);

        Cms::set('about', [
            'intro' => $data['intro'],
            'portfolio' => $data['portfolio'],
            'vision' => $data['vision'],
            'mission' => $data['mission'],
        ], 'general');

        $stats = collect($data['stats'])->map(fn ($item) => [
            'value' => is_numeric($item['value']) ? (int) $item['value'] : $item['value'],
            'suffix' => (string) ($item['suffix'] ?? ''),
            'label' => $item['label'],
            'plain' => !empty($item['plain']),
        ])->values()->all();

        Cms::set('stats', $stats, 'general');

        return redirect()->route('admin.cms.index', ['tab' => 'about'])->with('success', __('About story and key statistics saved.'));
    }

    /* ------------------------------------------------------------------ Marketing: Testimonials, Offers, Careers */

    public function marketing(Request $request)
    {
        return view('pages.admin.cms.marketing', [
            'activeTab' => in_array($request->query('tab'), ['offers', 'testimonials', 'careers'], true) ? $request->query('tab') : 'offers',
            'testimonials' => Cms::get('testimonials', []),
            'offers' => Cms::get('offers', []),
            'careers' => Cms::get('careers', []),
            'projects' => Project::orderBy('name')->get(['slug', 'name']),
            'overridden' => Cms::overriddenKeys(),
        ]);
    }

    public function updateTestimonials(Request $request)
    {
        $data = $request->validate([
            'items' => 'nullable|array',
            'items.*.name' => 'required|string|max:100',
            'items.*.project' => 'required|string|max:100',
            'items.*.quote' => 'required|string|max:600',
        ]);

        $items = collect($data['items'] ?? [])
            ->map(fn ($row) => [
                'placeholder' => false,
                'name' => trim($row['name']),
                'project' => trim($row['project']),
                'quote' => trim($row['quote']),
            ])
            ->values()
            ->all();

        Cms::set('testimonials', $items, 'marketing');

        return redirect()->route('admin.cms.marketing', ['tab' => 'testimonials'])->with('success', __('Homeowner testimonials updated.'));
    }

    public function updateOffers(Request $request)
    {
        $data = $request->validate([
            'items' => 'nullable|array',
            'items.*.title' => 'required|string|max:120',
            'items.*.text' => 'required|string|max:500',
            'items.*.project' => 'required|string|max:120',
            'items.*.until' => 'required|string|max:60',
        ]);

        $items = collect($data['items'] ?? [])
            ->map(fn ($row) => [
                'placeholder' => false,
                'title' => trim($row['title']),
                'text' => trim($row['text']),
                'project' => trim($row['project']),
                'until' => trim($row['until']),
            ])
            ->values()
            ->all();

        Cms::set('offers', $items, 'marketing');

        return redirect()->route('admin.cms.marketing', ['tab' => 'offers'])->with('success', __('Township offers updated.'));
    }

    public function updateCareers(Request $request)
    {
        $data = $request->validate([
            'items' => 'nullable|array',
            'items.*.title' => 'required|string|max:120',
            'items.*.team' => 'required|string|max:60',
            'items.*.type' => 'required|string|max:60',
            'items.*.location' => 'required|string|max:120',
            'items.*.experience' => 'required|string|max:60',
        ]);

        $items = collect($data['items'] ?? [])
            ->map(fn ($row) => [
                'title' => trim($row['title']),
                'team' => trim($row['team']),
                'type' => trim($row['type']),
                'location' => trim($row['location']),
                'experience' => trim($row['experience']),
            ])
            ->values()
            ->all();

        Cms::set('careers', $items, 'marketing');

        return redirect()->route('admin.cms.marketing', ['tab' => 'careers'])->with('success', __('Career openings updated.'));
    }

    /* ------------------------------------------------------------------ Pages: Leadership, Why Invest, Timeline, Construction */

    public function pages(Request $request)
    {
        return view('pages.admin.cms.pages', [
            'activeTab' => in_array($request->query('tab'), ['leaders', 'why', 'timeline'], true) ? $request->query('tab') : 'leaders',
            'leaders' => Cms::get('leaders', []),
            'whyInvest' => Cms::get('why_invest', []),
            'timeline' => Cms::get('timeline', []),
            'construction' => Cms::get('construction', []),
            'landmarks' => Cms::get('landmarks', []),
            'overridden' => Cms::overriddenKeys(),
        ]);
    }

    public function updateLeaders(Request $request)
    {
        $data = $request->validate([
            'leaders' => 'required|array|min:1|max:10',
            'leaders.*.slug' => 'nullable|string|max:80',
            'leaders.*.name' => 'required|string|max:120',
            'leaders.*.role' => 'required|string|max:120',
            'leaders.*.meta' => 'required|string|max:160',
            'leaders.*.bio' => 'required|string|max:1000',
            'leaders.*.photo' => 'required|string|max:255',
            'leader_uploads.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $uploads = $request->file('leader_uploads', []);
        $items = [];
        $dir = public_path('uploads/cms');

        foreach (array_values($data['leaders']) as $i => $row) {
            $photo = trim($row['photo']);
            if (!empty($uploads[$i]) && $uploads[$i]->isValid()) {
                File::ensureDirectoryExists($dir);
                $ext = $uploads[$i]->getClientOriginalExtension();
                $name = Str::slug($row['name']) . '-' . time() . '-' . $i . '.' . $ext;
                $uploads[$i]->move($dir, $name);
                $photo = '/uploads/cms/' . $name;
            }

            $items[] = [
                'slug' => !empty($row['slug']) ? Str::slug($row['slug']) : Str::slug($row['name']),
                'name' => trim($row['name']),
                'role' => trim($row['role']),
                'meta' => trim($row['meta']),
                'bio' => trim($row['bio']),
                'photo' => $photo,
            ];
        }

        Cms::set('leaders', $items, 'pages');

        return redirect()->route('admin.cms.pages', ['tab' => 'leaders'])->with('success', __('Leadership profiles saved.'));
    }

    public function updateWhyInvest(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1|max:12',
            'items.*.key' => 'nullable|string|max:40',
            'items.*.title' => 'required|string|max:80',
            'items.*.text' => 'required|string|max:300',
            'items.*.icon' => 'nullable|string|max:255',
        ]);

        $existing = collect(Cms::get('why_invest', []))->keyBy('key');
        $fallbackIcon = 'M5 12l4 4 10-10';

        $items = collect($data['items'])->map(function ($row) use ($existing, $fallbackIcon) {
            $key = !empty($row['key']) ? Str::slug($row['key']) : Str::slug($row['title']);
            $icon = trim((string) ($row['icon'] ?? ''));
            if ($icon === '' && $existing->has($key)) {
                $icon = $existing->get($key)['icon'] ?? $fallbackIcon;
            }
            return [
                'key' => $key,
                'title' => trim($row['title']),
                'text' => trim($row['text']),
                'icon' => $icon ?: $fallbackIcon,
            ];
        })->values()->all();

        Cms::set('why_invest', $items, 'pages');

        return redirect()->route('admin.cms.pages', ['tab' => 'why'])->with('success', __('Why Invest reasons updated.'));
    }

    public function updateTimeline(Request $request)
    {
        $data = $request->validate([
            'timeline' => 'required|array|min:1|max:15',
            'timeline.*.year' => 'required|string|max:30',
            'timeline.*.title' => 'required|string|max:100',
            'timeline.*.text' => 'required|string|max:400',
            'construction' => 'required|array|min:1|max:12',
            'construction.*.phase' => 'required|string|max:140',
            'construction.*.progress' => 'required|integer|min:0|max:100',
            'construction.*.date' => 'required|string|max:60',
            'landmarks' => 'required|array|min:1|max:12',
            'landmarks.*.name' => 'required|string|max:120',
            'landmarks.*.distance' => 'required|string|max:60',
        ]);

        Cms::set('timeline', array_values($data['timeline']), 'pages');
        Cms::set('construction', collect($data['construction'])->map(fn ($r) => [
            'phase' => trim($r['phase']),
            'progress' => (int) $r['progress'],
            'date' => trim($r['date']),
        ])->values()->all(), 'pages');
        Cms::set('landmarks', array_values($data['landmarks']), 'pages');

        return redirect()->route('admin.cms.pages', ['tab' => 'timeline'])->with('success', __('Timeline milestones, construction phases, and landmarks updated.'));
    }

    /* ------------------------------------------------------------------ SEO & Meta */

    public function seo(Request $request)
    {
        $seo = array_replace_recursive(Cms::defaultSeo(), (array) Cms::get('seo', []));
        $projects = Project::orderBy('sort_order')->get(['slug', 'name', 'location', 'status']);
        $staticCount = 9;
        $projectsCount = $projects->count();
        $unitsCount = Unit::count();

        return view('pages.admin.cms.seo', [
            'activeTab' => in_array($request->query('tab'), ['global', 'pages', 'technical'], true) ? $request->query('tab') : 'global',
            'seo' => $seo,
            'projects' => $projects,
            'sitemapStats' => [
                'static' => $staticCount,
                'projects' => $projectsCount,
                'units' => $unitsCount,
                'total' => $staticCount + $projectsCount + $unitsCount,
            ],
            'overridden' => Cms::overriddenKeys(),
        ]);
    }

    public function updateSeoGlobal(Request $request)
    {
        $data = $request->validate([
            'default_title' => 'required|string|max:160',
            'default_description' => 'required|string|max:320',
            'default_keywords' => 'nullable|string|max:500',
            'og_image' => 'nullable|string|max:255',
            'og_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'robots' => ['required', Rule::in(['index, follow', 'noindex, nofollow', 'index, nofollow', 'noindex, follow'])],
            'google_verification' => 'nullable|string|max:120',
            'bing_verification' => 'nullable|string|max:120',
            'ga4_id' => ['nullable', 'string', 'max:40', 'regex:/^(G-[A-Z0-9]+)?$/i'],
            'gtm_id' => ['nullable', 'string', 'max:40', 'regex:/^(GTM-[A-Z0-9]+)?$/i'],
            'schema_street' => 'required|string|max:160',
            'schema_city' => 'required|string|max:80',
            'schema_region' => 'required|string|max:80',
            'schema_postal' => 'required|string|max:20',
            'robots_extra' => 'nullable|string|max:2000',
        ], [
            'ga4_id.regex' => 'GA4 Measurement ID must follow G-XXXXXXXX format.',
            'gtm_id.regex' => 'GTM Container ID must follow GTM-XXXXXXX format.',
        ]);

        $existing = array_replace_recursive(Cms::defaultSeo(), (array) Cms::get('seo', []));

        if ($request->hasFile('og_upload')) {
            $dir = public_path('uploads/cms');
            File::ensureDirectoryExists($dir);
            $file = $request->file('og_upload');
            $filename = 'og-share-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['og_image'] = '/uploads/cms/' . $filename;
        }
        unset($data['og_upload']);

        if (empty($data['og_image'])) {
            $data['og_image'] = $existing['og_image'] ?? '/assets/og-default.jpg';
        }

        $merged = array_merge($existing, [
            'default_title' => trim($data['default_title']),
            'default_description' => trim($data['default_description']),
            'default_keywords' => trim((string) ($data['default_keywords'] ?? '')),
            'og_image' => trim($data['og_image']),
            'robots' => $data['robots'],
            'google_verification' => trim((string) ($data['google_verification'] ?? '')),
            'bing_verification' => trim((string) ($data['bing_verification'] ?? '')),
            'ga4_id' => strtoupper(trim((string) ($data['ga4_id'] ?? ''))),
            'gtm_id' => strtoupper(trim((string) ($data['gtm_id'] ?? ''))),
            'schema_street' => trim($data['schema_street']),
            'schema_city' => trim($data['schema_city']),
            'schema_region' => trim($data['schema_region']),
            'schema_postal' => trim($data['schema_postal']),
            'robots_extra' => trim((string) ($data['robots_extra'] ?? '')),
        ]);

        Cms::set('seo', $merged, 'seo');

        return redirect()->route('admin.cms.seo', ['tab' => $request->input('tab', 'global')])
            ->with('success', __('Global SEO settings, analytics tags, and robots configuration saved.'));
    }

    public function updateSeoPages(Request $request)
    {
        $data = $request->validate([
            'pages' => 'nullable|array',
            'pages.*.title' => 'nullable|string|max:160',
            'pages.*.description' => 'nullable|string|max:320',
            'pages.*.keywords' => 'nullable|string|max:400',
            'pages.*.og_image' => 'nullable|string|max:255',
            'pages.*.robots' => ['nullable', Rule::in(['', 'index, follow', 'noindex, nofollow', 'index, nofollow', 'noindex, follow'])],
            'projects' => 'nullable|array',
            'projects.*.title' => 'nullable|string|max:160',
            'projects.*.description' => 'nullable|string|max:320',
            'projects.*.keywords' => 'nullable|string|max:400',
            'projects.*.robots' => ['nullable', Rule::in(['', 'index, follow', 'noindex, nofollow', 'index, nofollow', 'noindex, follow'])],
        ]);

        $existing = array_replace_recursive(Cms::defaultSeo(), (array) Cms::get('seo', []));
        $defaultPages = Cms::defaultSeo()['pages'];

        foreach ($defaultPages as $routeKey => $meta) {
            $input = $data['pages'][$routeKey] ?? [];
            $existing['pages'][$routeKey] = array_merge($meta, [
                'title' => trim((string) ($input['title'] ?? '')),
                'description' => trim((string) ($input['description'] ?? '')),
                'keywords' => trim((string) ($input['keywords'] ?? '')),
                'og_image' => trim((string) ($input['og_image'] ?? '')),
                'robots' => trim((string) ($input['robots'] ?? '')),
            ]);
        }

        $projectSeo = [];
        foreach ((array) ($data['projects'] ?? []) as $slug => $input) {
            $title = trim((string) ($input['title'] ?? ''));
            $desc = trim((string) ($input['description'] ?? ''));
            $kw = trim((string) ($input['keywords'] ?? ''));
            $rob = trim((string) ($input['robots'] ?? ''));
            if ($title !== '' || $desc !== '' || $kw !== '' || $rob !== '') {
                $projectSeo[$slug] = [
                    'title' => $title,
                    'description' => $desc,
                    'keywords' => $kw,
                    'robots' => $rob,
                ];
            }
        }
        $existing['projects'] = $projectSeo;

        Cms::set('seo', $existing, 'seo');

        return redirect()->route('admin.cms.seo', ['tab' => 'pages'])
            ->with('success', __('Page and project SEO meta overrides saved.'));
    }

    /* ------------------------------------------------------------------ Media & Gallery */

    public function media(Request $request)
    {
        return view('pages.admin.cms.media', [
            'activeTab' => in_array($request->query('tab'), ['library', 'gallery'], true) ? $request->query('tab') : 'library',
            'gallery' => Cms::get('gallery', []),
            'uploads' => Cms::listMedia(),
            'overridden' => Cms::overriddenKeys(),
        ]);
    }

    public function uploadMedia(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'caption' => 'nullable|string|max:140',
            'category' => 'nullable|in:Project,Event,Press Release,CSR',
            'add_to_gallery' => 'nullable|boolean',
        ]);

        $dir = public_path('uploads/cms');
        File::ensureDirectoryExists($dir);

        $file = $request->file('file');
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'media';
        $filename = $base . '-' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);
        $url = '/uploads/cms/' . $filename;

        if ($request->boolean('add_to_gallery')) {
            $gallery = (array) Cms::get('gallery', []);
            array_unshift($gallery, [
                'category' => $request->input('category', 'Project'),
                'src' => $url,
                'thumb' => $url,
                'caption' => $request->input('caption') ?: $base,
            ]);
            Cms::set('gallery', $gallery, 'media');
        }

        return back()->with('success', "File uploaded to {$url}.");
    }

    public function deleteMediaFile(Request $request)
    {
        $request->validate([
            'path' => 'required|string|max:255',
        ]);

        $path = $request->input('path');
        if (!str_starts_with($path, '/uploads/cms/')) {
            return back()->with('error', __('Only files uploaded to the CMS media library can be deleted here.'));
        }

        $fullPath = public_path(ltrim($path, '/'));
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }

        return back()->with('success', __('Uploaded file removed.'));
    }

    public function updateGallery(Request $request)
    {
        $data = $request->validate([
            'items' => 'nullable|array',
            'items.*.category' => 'required|in:Project,Event,Press Release,CSR',
            'items.*.type' => 'nullable|in:image,video',
            'items.*.src' => 'required|string|max:255',
            'items.*.thumb' => 'nullable|string|max:255',
            'items.*.caption' => 'required|string|max:180',
        ]);

        $items = collect($data['items'] ?? [])->map(function ($row) {
            $entry = [
                'category' => $row['category'],
                'src' => trim($row['src']),
                'thumb' => trim((string) ($row['thumb'] ?? '')) ?: trim($row['src']),
                'caption' => trim($row['caption']),
            ];
            if (($row['type'] ?? 'image') === 'video') {
                $entry['type'] = 'video';
            }
            return $entry;
        })->values()->all();

        Cms::set('gallery', $items, 'media');

        return back()->with('success', __('Public gallery items saved.'));
    }

    /* ------------------------------------------------------------------ Reset override */

    public function resetKey(string $key)
    {
        if (!in_array($key, self::RESETTABLE_KEYS, true)) {
            abort(404);
        }

        Cms::reset($key);

        return back()->with('success', "Reverted '{$key}' back to its default configuration.");
    }
}
