<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Page;
use App\Models\SEO;
use App\Models\Service;
use App\Models\Vendor;
use App\Models\VendorAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SiteController extends Controller
{
    public static function resolveImageUrl(?string $path): ?string
    {
        $trimmed = trim((string) $path);
        if ($trimmed === '') {
            return null;
        }
        if (preg_match('/^https?:\/\//i', $trimmed)) {
            return $trimmed;
        }

        $clean = ltrim($trimmed, '/');
        if (str_starts_with($clean, 'storage/')) {
            $clean = substr($clean, strlen('storage/'));
        }

        return asset('storage/' . $clean);
    }

    public static function getNavigationData(): array
    {
        try {
            $rawCategories = Category::select('id', 'name', 'slug', 'parent_id', 'image', 'description', 'order_no')
                ->with([
                    'subcategory' => function ($query) {
                        $query->select('id', 'name', 'slug', 'image', 'description', 'parent_id')
                            ->whereHas('subcategoryServices', function ($q) {
                                $q->where('status', 1)->where('is_verified', 1);
                            })
                            ->orderBy('order_no', 'asc');
                    },
                    'seo:id,page_id,meta_title,meta_keyword,meta_description',
                    'services' => function ($query) {
                        $query->select('id', 'category_id', 'subcategory_id', 'name', 'slug', 'short_description', 'description', 'image')
                            ->with('subcategory:id,name,slug')
                            ->where('status', 1)
                            ->where('is_verified', 1)
                            ->orderBy('sort_order', 'asc')
                            ->orderBy('name', 'asc');
                    },
                ])
                ->withCount([
                    'services' => function ($query) {
                        $query->where('status', 1)->where('is_verified', 1);
                    },
                ])
                ->where('status', 1)
                ->where(function ($q) {
                    $q->whereNull('parent_id')->orWhere('parent_id', 0);
                })
                ->whereHas('services', function ($query) {
                    $query->where('status', 1)->where('is_verified', 1);
                })
                ->orderBy('order_no', 'asc')
                ->get();

            $categories = [];
            $serviceNamesMap = [];

            foreach ($rawCategories as $cat) {
                $catSlug = trim((string) $cat->slug) ?: Str::slug((string) $cat->name);
                $subById = [];
                $subList = [];

                foreach ($cat->subcategory ?? [] as $sub) {
                    $subSlug = trim((string) $sub->slug) ?: Str::slug((string) $sub->name);
                    $subObj = (object) [
                        'id' => (string) $sub->id,
                        'name' => (string) $sub->name,
                        'slug' => $subSlug,
                        'image' => self::resolveImageUrl($sub->image),
                        'description' => (string) ($sub->description ?? ''),
                    ];
                    $subById[(string) $sub->id] = $subObj;
                    $subList[$subSlug] = $subObj;
                }

                $serviceList = [];
                foreach ($cat->services ?? [] as $svc) {
                    $relSub = $svc->subcategory ?? ($svc->subcategory_id ? ($subById[(string) $svc->subcategory_id] ?? null) : null);
                    $subName = $relSub ? (string) $relSub->name : '';
                    $subSlug = $relSub && !empty($relSub->slug)
                        ? trim((string) $relSub->slug)
                        : ($subName !== '' ? Str::slug($subName) : '');

                    if ($relSub && $subSlug !== '' && !isset($subList[$subSlug])) {
                        $subList[$subSlug] = (object) [
                            'id' => (string) ($relSub->id ?? 'sub-' . $subSlug),
                            'name' => $subName,
                            'slug' => $subSlug,
                            'image' => null,
                            'description' => '',
                        ];
                    }

                    $svcName = trim((string) $svc->name);
                    if ($svcName !== '') {
                        $serviceNamesMap[mb_strtolower($svcName)] = $svcName;
                    }

                    $serviceList[] = (object) [
                        'id' => (string) $svc->id,
                        'name' => $svcName,
                        'slug' => trim((string) $svc->slug) ?: Str::slug($svcName),
                        'subcategory' => $subName,
                        'subcategorySlug' => $subSlug,
                        'shortDescription' => (string) ($svc->short_description ?? ''),
                        'description' => (string) ($svc->description ?? ''),
                        'image' => self::resolveImageUrl($svc->image),
                    ];
                }

                $categories[] = (object) [
                    'id' => (string) $cat->id,
                    'name' => (string) $cat->name,
                    'slug' => $catSlug,
                    'image' => self::resolveImageUrl($cat->image),
                    'description' => (string) ($cat->description ?? ''),
                    'serviceCount' => (int) ($cat->services_count ?? count($serviceList)),
                    'seo' => $cat->seo,
                    'subcategories' => array_values($subList),
                    'services' => $serviceList,
                ];
            }

            return [
                'categories' => $categories,
                'serviceNames' => array_values($serviceNamesMap),
            ];
        } catch (\Throwable $e) {
            Log::warning('Failed to load navigation categories for Blade', ['error' => $e->getMessage()]);
            return [
                'categories' => [],
                'serviceNames' => [],
            ];
        }
    }

    private function buildSeo(array $overrides = [], ?string $pageSlug = null): array
    {
        $siteName = config('blinzone.name', 'Blinzone');
        $siteUrl = config('blinzone.url', url('/'));
        $defaultTitle = $siteName . ' - Factory Construction & Industrial Services';
        $defaultDescription = config('blinzone.description');
        $defaultKeywords = implode(', ', config('blinzone.keywords', []));
        $defaultOgImage = asset(ltrim((string) config('blinzone.og_image', '/og/og-blinzone.png'), '/'));

        $dbSeo = null;
        if ($pageSlug !== null) {
            try {
                $page = Page::where('slug', $pageSlug)->where('status', 1)->first(['id', 'title', 'short_description']);
                if ($page) {
                    $dbSeo = SEO::where('page_id', $page->id)
                        ->where('page_type', 0)
                        ->first(['meta_title', 'meta_keyword', 'meta_description']);
                }
            } catch (\Throwable) {
                $dbSeo = null;
            }
        }

        $rawTitle = $dbSeo?->meta_title ?: ($overrides['title'] ?? null);
        $fullTitle = $rawTitle
            ? (str_contains($rawTitle, $siteName) ? $rawTitle : "{$rawTitle} | {$siteName}")
            : $defaultTitle;

        $description = $dbSeo?->meta_description ?: ($overrides['description'] ?? $defaultDescription);
        $keywords = $dbSeo?->meta_keyword ?: ($overrides['keywords'] ?? $defaultKeywords);
        $canonical = $overrides['canonical'] ?? url()->current();
        $ogImage = $overrides['ogImage'] ?? $defaultOgImage;
        if ($ogImage && !preg_match('/^https?:\/\//i', $ogImage)) {
            $ogImage = url($ogImage);
        }

        return [
            'title' => $fullTitle,
            'description' => $description,
            'keywords' => $keywords,
            'canonical' => $canonical,
            'ogImage' => $ogImage,
            'ogType' => $overrides['ogType'] ?? 'website',
            'noIndex' => (bool) ($overrides['noIndex'] ?? false),
            'jsonLd' => $overrides['jsonLd'] ?? [],
        ];
    }

    private function resolveIndiaCountryId(): int
    {
        $id = DB::table('countries')
            ->whereRaw('LOWER(TRIM(name)) = ?', ['india'])
            ->whereNull('deleted_at')
            ->orderBy('id', 'asc')
            ->value('id');

        if ($id) {
            return (int) $id;
        }

        return 76;
    }

    public function home(): View
    {
        $navData = self::getNavigationData();
        $categories = $navData['categories'];

        $categoryNames = [];
        try {
            $categoryNames = Category::select('name')
                ->where('status', 1)
                ->where(function ($q) {
                    $q->whereNull('parent_id')->orWhere('parent_id', 0);
                })
                ->orderBy('order_no', 'asc')
                ->pluck('name')
                ->map(fn ($name) => trim((string) $name))
                ->filter()
                ->values()
                ->all();
        } catch (\Throwable) {
            $categoryNames = [];
        }

        if (empty($categoryNames)) {
            $categoryNames = array_map(fn ($c) => $c->name, $categories);
        }

        $categoryRails = [];
        foreach (array_slice($categories, 0, 8) as $category) {
            $categoryRails[] = (object) [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'services' => array_slice($category->services, 0, 10),
            ];
        }

        $siteUrl = url('/');
        $logoUrl = asset(ltrim((string) config('blinzone.logo'), '/'));

        $organizationJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('blinzone.name'),
            'url' => $siteUrl,
            'logo' => $logoUrl,
            'description' => config('blinzone.description'),
            'email' => config('blinzone.contact.email'),
            'telephone' => config('blinzone.contact.phone'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => config('blinzone.contact.address'),
            ],
        ];

        $websiteJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => config('blinzone.name'),
            'url' => $siteUrl,
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => $siteUrl . '/search?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];

        $seo = $this->buildSeo([
            'title' => 'Factory Construction, Setup & Industrial Services',
            'description' => 'Find industrial partners for building a factory, setting up facilities, installing equipment, and handling ongoing factory work.',
            'canonical' => $siteUrl,
            'jsonLd' => [$organizationJsonLd, $websiteJsonLd],
        ], 'home');

        return view('welcome', [
            'seo' => $seo,
            'categories' => $categories,
            'categoryNames' => $categoryNames,
            'categoryRails' => $categoryRails,
        ]);
    }

    public function services(Request $request): View
    {
        $navData = self::getNavigationData();
        $categories = $navData['categories'];

        $categorySlug = trim((string) $request->query('category', ''));
        $subcategorySlug = trim((string) $request->query('subcategory', ''));

        $selectedCategory = null;
        foreach ($categories as $cat) {
            if ($cat->slug === $categorySlug) {
                $selectedCategory = $cat;
                break;
            }
        }

        $selectedSubcategory = null;
        $invalidSubcategory = false;
        $filteredServices = [];

        if ($selectedCategory) {
            if ($subcategorySlug !== '') {
                foreach ($selectedCategory->subcategories as $sub) {
                    if ($sub->slug === $subcategorySlug) {
                        $selectedSubcategory = $sub;
                        break;
                    }
                }
                if (!$selectedSubcategory) {
                    $invalidSubcategory = true;
                }
            }

            if (!$invalidSubcategory) {
                if ($selectedSubcategory) {
                    foreach ($selectedCategory->services as $svc) {
                        if ($svc->subcategorySlug === $selectedSubcategory->slug) {
                            $filteredServices[] = $svc;
                        }
                    }
                } else {
                    $filteredServices = $selectedCategory->services;
                }
            }
        }

        $seoOverrides = [
            'title' => 'Factory & Industrial Services',
            'description' => 'Explore providers for factory construction, facility setup, equipment installation, and ongoing industrial work.',
            'canonical' => $selectedCategory
                ? route('services.index', array_filter([
                    'category' => $selectedCategory->slug,
                    'subcategory' => $selectedSubcategory?->slug,
                ]))
                : route('services.index'),
        ];

        if ($selectedCategory) {
            $catSeo = $selectedCategory->seo;
            $seoOverrides['title'] = ($catSeo && $catSeo->meta_title)
                ? $catSeo->meta_title
                : "{$selectedCategory->name} Factory & Industrial Services";
            $seoOverrides['description'] = ($catSeo && $catSeo->meta_description)
                ? $catSeo->meta_description
                : 'Explore ' . mb_strtolower($selectedCategory->name) . ' providers for factory construction, facility setup, and ongoing industrial work with Blinzone.';
            $seoOverrides['keywords'] = ($catSeo && $catSeo->meta_keyword)
                ? $catSeo->meta_keyword
                : implode(', ', [
                    $selectedCategory->name,
                    "{$selectedCategory->name} factory services",
                    'industrial projects',
                    'Blinzone',
                ]);
            if ($selectedCategory->image) {
                $seoOverrides['ogImage'] = $selectedCategory->image;
            }
        }

        $seo = $this->buildSeo($seoOverrides);

        return view('pages.services', [
            'seo' => $seo,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'selectedSubcategory' => $selectedSubcategory,
            'invalidSubcategory' => $invalidSubcategory,
            'filteredServices' => $filteredServices,
        ]);
    }

    public function serviceDetail(string $serviceSlug): View
    {
        $navData = self::getNavigationData();
        $categories = $navData['categories'];

        $matchedCategory = null;
        $matchedService = null;

        foreach ($categories as $cat) {
            foreach ($cat->services as $svc) {
                if ($svc->slug === $serviceSlug || $svc->id === $serviceSlug) {
                    $matchedCategory = $cat;
                    $matchedService = $svc;
                    break 2;
                }
            }
        }

        if (!$matchedCategory || !$matchedService) {
            abort(404);
        }

        $dbSeo = null;
        try {
            $dbSeo = SEO::where('page_id', (int) $matchedService->id)
                ->where('page_type', 2)
                ->first(['meta_title', 'meta_keyword', 'meta_description']);
        } catch (\Throwable) {
            $dbSeo = null;
        }

        $relatedServices = [];
        foreach ($matchedCategory->services as $svc) {
            if ($svc->id !== $matchedService->id) {
                $relatedServices[] = $svc;
                if (count($relatedServices) >= 3) {
                    break;
                }
            }
        }

        $title = $dbSeo?->meta_title ?: "{$matchedService->name} | Factory & Industrial Work";
        $description = $dbSeo?->meta_description
            ?: "Explore {$matchedService->name} from {$matchedCategory->name} providers for factory and industrial projects with Blinzone.";
        $keywords = $dbSeo?->meta_keyword ?: implode(', ', array_filter([
            $matchedService->name,
            $matchedCategory->name,
            $matchedService->subcategory,
            'factory construction',
            'industrial services',
            'Blinzone',
        ]));

        $canonical = route('services.show', ['serviceSlug' => $matchedService->slug]);

        $serviceJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $matchedService->name,
            'description' => $description,
            'serviceType' => $matchedCategory->name,
            'url' => $canonical,
            'provider' => [
                '@type' => 'Organization',
                'name' => config('blinzone.name'),
                'url' => url('/'),
            ],
        ];
        if ($matchedService->image) {
            $serviceJsonLd['image'] = $matchedService->image;
        }

        $breadcrumbJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_values(array_filter([
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Home',
                    'item' => url('/'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => $matchedCategory->name,
                    'item' => route('services.index', ['category' => $matchedCategory->slug]),
                ],
                $matchedService->subcategory ? [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => $matchedService->subcategory,
                    'item' => route('services.index', [
                        'category' => $matchedCategory->slug,
                        'subcategory' => $matchedService->subcategorySlug,
                    ]),
                ] : null,
                [
                    '@type' => 'ListItem',
                    'position' => $matchedService->subcategory ? 4 : 3,
                    'name' => $matchedService->name,
                    'item' => $canonical,
                ],
            ])),
        ];

        $seo = $this->buildSeo([
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords,
            'canonical' => $canonical,
            'ogImage' => $matchedService->image ?: null,
            'jsonLd' => [$serviceJsonLd, $breadcrumbJsonLd],
        ]);

        $whatsAppUrl = config('blinzone.contact.whatsapp_url')
            . '?text=' . rawurlencode("Hi, I'm interested in {$matchedService->name}.");

        return view('pages.service-detail', [
            'seo' => $seo,
            'category' => $matchedCategory,
            'service' => $matchedService,
            'relatedServices' => $relatedServices,
            'whatsAppUrl' => $whatsAppUrl,
        ]);
    }

    public function search(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $results = [];

        if ($query !== '') {
            try {
                $baseQuery = fn () => Service::select('id', 'category_id', 'subcategory_id', 'name', 'slug', 'short_description', 'image')
                    ->with('subcategory:id,name,slug', 'category:id,name')
                    ->where('status', 1)
                    ->where('is_verified', 1);

                $found = $baseQuery()
                    ->where(function ($q) use ($query) {
                        $q->where('name', 'like', "%{$query}%")
                            ->orWhere('slug', 'like', "%{$query}%")
                            ->orWhere('short_description', 'like', "%{$query}%")
                            ->orWhere('description', 'like', "%{$query}%");
                    })
                    ->orderBy('name', 'asc')
                    ->get();

                if ($found->isEmpty()) {
                    $subIds = Category::where('status', 1)
                        ->where('parent_id', '>', 0)
                        ->where(function ($q) use ($query) {
                            $q->where('name', 'like', "%{$query}%")
                                ->orWhere('description', 'like', "%{$query}%");
                        })
                        ->pluck('id');

                    if ($subIds->isNotEmpty()) {
                        $found = $baseQuery()->whereIn('subcategory_id', $subIds)->orderBy('name', 'asc')->get();
                    }
                }

                if ($found->isEmpty()) {
                    $catIds = Category::where('status', 1)
                        ->where(function ($q) {
                            $q->whereNull('parent_id')->orWhere('parent_id', 0);
                        })
                        ->where(function ($q) use ($query) {
                            $q->where('name', 'like', "%{$query}%")
                                ->orWhere('description', 'like', "%{$query}%");
                        })
                        ->pluck('id');

                    if ($catIds->isNotEmpty()) {
                        $found = $baseQuery()->whereIn('category_id', $catIds)->orderBy('name', 'asc')->get();
                    }
                }

                if ($found->isEmpty()) {
                    $found = $baseQuery()->orderBy('sort_order', 'asc')->orderBy('name', 'asc')->limit(10)->get();
                }

                foreach ($found as $svc) {
                    $results[] = (object) [
                        'id' => (string) $svc->id,
                        'name' => (string) $svc->name,
                        'slug' => trim((string) $svc->slug) ?: Str::slug((string) $svc->name),
                        'subcategory' => (string) ($svc->subcategory->name ?? $svc->category->name ?? ''),
                        'image' => self::resolveImageUrl($svc->image),
                    ];
                }
            } catch (\Throwable $e) {
                Log::warning('Search query failed on web search page', ['error' => $e->getMessage()]);
            }
        }

        $seo = $this->buildSeo([
            'title' => $query !== '' ? "Search: {$query}" : 'Search Factory and Industrial Services',
            'description' => 'Search factory construction, setup, equipment installation, and facility work on Blinzone.',
            'canonical' => route('search'),
            'noIndex' => $query !== '',
        ]);

        return view('pages.search', [
            'seo' => $seo,
            'query' => $query,
            'results' => $results,
        ]);
    }

    public function about(): View
    {
        $aboutJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'AboutPage',
            'name' => 'About ' . config('blinzone.name'),
            'description' => config('blinzone.description'),
            'url' => route('about'),
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('blinzone.name'),
                'url' => url('/'),
                'logo' => asset(ltrim((string) config('blinzone.logo'), '/')),
            ],
        ];

        $seo = $this->buildSeo([
            'title' => 'About Blinzone - Factory Projects & Industrial Services',
            'description' => 'Learn how Blinzone helps businesses find partners for factory construction, facility setup, and ongoing industrial work.',
            'canonical' => route('about'),
            'jsonLd' => [$aboutJsonLd],
        ], 'about');

        return view('pages.about', ['seo' => $seo]);
    }

    public function contact(): View
    {
        $navData = self::getNavigationData();
        $enquiryServices = [];

        foreach ($navData['categories'] as $cat) {
            foreach ($cat->services as $svc) {
                $enquiryServices[] = (object) [
                    'id' => $svc->id,
                    'name' => $svc->name,
                    'categoryName' => $cat->name,
                ];
            }
        }

        $contactJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'name' => 'Contact ' . config('blinzone.name'),
            'description' => 'Factory project and industrial service enquiries for ' . config('blinzone.name'),
            'url' => route('contact'),
            'mainEntity' => [
                '@type' => 'Organization',
                'name' => config('blinzone.name'),
                'url' => url('/'),
                'logo' => asset(ltrim((string) config('blinzone.logo'), '/')),
                'email' => config('blinzone.contact.email'),
                'telephone' => config('blinzone.contact.phone'),
                'address' => config('blinzone.contact.address'),
            ],
        ];

        $seo = $this->buildSeo([
            'title' => 'Contact Blinzone - Factory Project Enquiries',
            'description' => 'Contact Blinzone to discuss factory construction, facility setup, industrial service requirements, or provider partnerships.',
            'canonical' => route('contact'),
            'jsonLd' => [$contactJsonLd],
        ], 'contact');

        return view('pages.contact', [
            'seo' => $seo,
            'enquiryServices' => $enquiryServices,
        ]);
    }

    public function privacy(): View
    {
        $seo = $this->buildSeo([
            'title' => 'Privacy Policy - Factory Project & Vendor Data',
            'description' => 'Learn how Blinzone collects and uses contact, business, and project information for industrial service enquiries and vendor registration.',
            'canonical' => route('privacy'),
        ], 'privacy');

        return view('pages.privacy', ['seo' => $seo]);
    }

    public function terms(): View
    {
        $seo = $this->buildSeo([
            'title' => 'Terms of Service - Industrial Projects & Providers',
            'description' => 'Review the terms for using Blinzone to explore factory construction, facility setup, and industrial service providers.',
            'canonical' => route('terms'),
        ], 'terms');

        return view('pages.terms', ['seo' => $seo]);
    }

    public function vendorRegistration(): View
    {
        $seo = $this->buildSeo([
            'title' => 'Industrial Partner Registration',
            'description' => 'Register your industrial business with Blinzone to connect with factory construction, setup, and facility service projects.',
            'canonical' => route('vendor.registration'),
        ], 'vendor-registration');

        return view('pages.vendor-registration', ['seo' => $seo]);
    }

    public function thankYou(): View
    {
        $seo = $this->buildSeo([
            'title' => 'Thank You',
            'description' => 'Your factory project enquiry has been received by Blinzone.',
            'canonical' => route('thank-you'),
            'noIndex' => true,
        ]);

        return view('pages.thank-you', ['seo' => $seo]);
    }

    public function sitemap(): Response
    {
        $baseUrl = rtrim(url('/'), '/');
        $urls = [
            ['loc' => $baseUrl, 'lastmod' => '2026-01-15T08:30:00+00:00', 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => $baseUrl . '/services', 'lastmod' => date('c'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/about', 'lastmod' => '2026-01-10T12:00:00+00:00', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/contact', 'lastmod' => '2026-01-12T15:45:00+00:00', 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/vendor-registration', 'lastmod' => '2026-01-12T15:45:00+00:00', 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/terms', 'lastmod' => '2026-01-01T00:00:00+00:00', 'changefreq' => 'monthly', 'priority' => '0.4'],
            ['loc' => $baseUrl . '/privacy', 'lastmod' => '2026-01-01T00:00:00+00:00', 'changefreq' => 'monthly', 'priority' => '0.3'],
        ];

        try {
            $categories = Category::select('slug', 'updated_at')
                ->where('status', 1)
                ->where(fn ($q) => $q->whereNull('parent_id')->orWhere('parent_id', 0))
                ->whereHas('services', fn ($q) => $q->where('status', 1)->where('is_verified', 1))
                ->get();

            foreach ($categories as $cat) {
                if (!$cat->slug) {
                    continue;
                }
                $urls[] = [
                    'loc' => $baseUrl . '/services?category=' . urlencode($cat->slug),
                    'lastmod' => $cat->updated_at ? $cat->updated_at->toAtomString() : date('c'),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }

            $services = Service::select('slug', 'updated_at')
                ->where('status', 1)
                ->where('is_verified', 1)
                ->get();

            foreach ($services as $svc) {
                if (!$svc->slug) {
                    continue;
                }
                $urls[] = [
                    'loc' => $baseUrl . '/services/' . urlencode($svc->slug),
                    'lastmod' => $svc->updated_at ? $svc->updated_at->toAtomString() : date('c'),
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
            }
        } catch (\Throwable) {
            // Keep static routes if DB isn't reachable
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $item) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($item['loc']) . "</loc>\n";
            $xml .= '    <lastmod>' . e($item['lastmod']) . "</lastmod>\n";
            $xml .= '    <changefreq>' . e($item['changefreq']) . "</changefreq>\n";
            $xml .= '    <priority>' . e($item['priority']) . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /api/',
            'Disallow: /web/',
            'Sitemap: ' . url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function webStates(): JsonResponse
    {
        $indiaId = $this->resolveIndiaCountryId();

        $states = DB::table('states')
            ->select('id', 'name')
            ->where('country_id', $indiaId)
            ->whereNull('deleted_at')
            ->orderBy('name', 'asc')
            ->get();

        if ($states->isEmpty()) {
            $states = DB::table('states')
                ->select('id', 'name')
                ->whereNull('deleted_at')
                ->orderBy('name', 'asc')
                ->get();
        }

        return response()->json([
            'success' => true,
            'data' => $states,
        ]);
    }

    public function webCities(int $stateId): JsonResponse
    {
        $cities = DB::table('cities')
            ->select('id', 'name')
            ->where('state_id', $stateId)
            ->whereNull('deleted_at')
            ->orderBy('name', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $cities,
        ]);
    }

    public function webEnquiry(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'service_id' => 'required|integer|exists:services,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'pincode' => 'required|string|max:10',
            'state_id' => 'required|integer|exists:states,id',
            'city_id' => 'required|integer|exists:cities,id',
            'message' => 'required|string',
        ]);

        $service = Service::select('id', 'category_id', 'subcategory_id')->find($validated['service_id']);
        $stateName = DB::table('states')->where('id', $validated['state_id'])->value('name');
        $cityName = DB::table('cities')->where('id', $validated['city_id'])->value('name');
        $indiaId = $this->resolveIndiaCountryId();

        $candidate = [
            'service_id' => $validated['service_id'],
            'category_id' => $service?->category_id,
            'subcategory_id' => $service?->subcategory_id,
            'country_id' => $indiaId,
            'state_id' => $validated['state_id'],
            'city_id' => $validated['city_id'],
            'state' => $stateName,
            'city' => $cityName,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'pincode' => $validated['pincode'],
            'description' => $validated['message'],
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $columns = array_flip(Schema::getColumnListing('enquiries'));
        $insertData = array_intersect_key($candidate, $columns);

        $id = DB::table('enquiries')->insertGetId($insertData);

        return response()->json([
            'success' => true,
            'message' => 'Enquiry submitted successfully.',
            'data' => ['id' => $id],
        ], 201);
    }

    public function webVendorRegistration(Request $request): JsonResponse
    {
        $request->validate([
            'business_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'address_1' => 'required|string|max:255',
            'address_2' => 'required|string|max:255',
            'sector' => 'required|string|max:100',
            'landmark' => 'required|string|max:255',
            'state_id' => 'required|integer|exists:states,id',
            'city_id' => 'required|integer|exists:cities,id',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:4096',
        ]);

        $plainPassword = (string) ($request->input('password') ?: '12345678');
        $systemUserId = DB::table('users')->orderBy('id', 'asc')->value('id') ?? 1;
        $indiaId = $this->resolveIndiaCountryId();

        $data = [
            'user_id' => $systemUserId,
            'business_name' => $request->input('business_name'),
            'owner_name' => $request->input('owner_name'),
            'phone' => $request->input('phone'),
            'email' => $request->input('email'),
            'password' => Hash::make($plainPassword),
            'text_password' => $plainPassword,
            'description' => $request->input('description'),
            'status' => true,
        ];

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('vendors', 'public');
        }

        $vendor = DB::transaction(function () use ($data, $request, $indiaId) {
            $vendor = Vendor::create($data);

            VendorAddress::create([
                'vendor_id' => $vendor->id,
                'address_1' => $request->input('address_1'),
                'address_2' => $request->input('address_2'),
                'sector' => $request->input('sector'),
                'landmark' => $request->input('landmark'),
                'country_id' => $indiaId,
                'state_id' => $request->input('state_id'),
                'city_id' => $request->input('city_id'),
                'status' => true,
            ]);

            return $vendor;
        });

        return response()->json([
            'status' => true,
            'message' => 'Vendor created successfully.',
            'data' => $vendor,
        ], 201);
    }
}
