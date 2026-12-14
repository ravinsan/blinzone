<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class AgentDiscoveryController extends Controller
{
    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'service' => config('blinzone.name', 'Blinzone'),
            'timestamp' => now()->toAtomString(),
        ]);
    }

    public function apiCatalog(Request $request): Response
    {
        $base = $this->baseUrl($request);

        $payload = [
            'linkset' => [
                [
                    'anchor' => $base . '/.well-known/search',
                    'service-desc' => [
                        ['href' => $base . '/openapi.json', 'type' => 'application/openapi+json'],
                    ],
                    'service-doc' => [
                        ['href' => $base . '/docs/api', 'type' => 'text/markdown'],
                    ],
                    'status' => [
                        ['href' => $base . '/health', 'type' => 'application/json'],
                    ],
                ],
                [
                    'anchor' => $base . '/',
                    'service-doc' => [
                        ['href' => $base . '/docs/api', 'type' => 'text/markdown'],
                    ],
                    'service-desc' => [
                        ['href' => $base . '/openapi.json', 'type' => 'application/openapi+json'],
                    ],
                    'status' => [
                        ['href' => $base . '/health', 'type' => 'application/json'],
                    ],
                ],
            ],
        ];

        return response(
            json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n",
            200,
            [
                'Content-Type' => 'application/linkset+json; charset=UTF-8',
                'Access-Control-Allow-Origin' => '*',
            ]
        );
    }

    public function openApi(Request $request): Response
    {
        $base = $this->baseUrl($request);

        $spec = [
            'openapi' => '3.1.0',
            'info' => [
                'title' => config('blinzone.name', 'Blinzone') . ' Public Discovery API',
                'version' => '1.0.0',
                'description' => 'Public industrial services discovery, site search for agents, and location endpoints for Blinzone in India.',
                'contact' => [
                    'name' => config('blinzone.name', 'Blinzone') . ' Support',
                    'email' => config('blinzone.contact.email'),
                    'url' => $base . '/contact',
                ],
            ],
            'servers' => [
                ['url' => $base, 'description' => 'Primary origin'],
            ],
            'paths' => [
                '/.well-known/search' => [
                    'get' => [
                        'operationId' => 'searchForAgents',
                        'summary' => 'Search industrial services and categories in Markdown',
                        'parameters' => [
                            [
                                'name' => 'q',
                                'in' => 'query',
                                'required' => false,
                                'description' => 'Search term (e.g. PEB shed, fabrication, boiler, electrical, HVAC)',
                                'schema' => ['type' => 'string'],
                            ],
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'Markdown formatted search results',
                                'content' => [
                                    'text/markdown' => ['schema' => ['type' => 'string']],
                                ],
                            ],
                        ],
                    ],
                ],
                '/web/states' => [
                    'get' => [
                        'operationId' => 'listStates',
                        'summary' => 'List supported Indian states and union territories',
                        'responses' => [
                            '200' => [
                                'description' => 'JSON list of states',
                                'content' => [
                                    'application/json' => ['schema' => ['type' => 'object']],
                                ],
                            ],
                        ],
                    ],
                ],
                '/web/cities/{stateId}' => [
                    'get' => [
                        'operationId' => 'listCitiesByState',
                        'summary' => 'List supported cities for an Indian state ID',
                        'parameters' => [
                            [
                                'name' => 'stateId',
                                'in' => 'path',
                                'required' => true,
                                'schema' => ['type' => 'integer'],
                            ],
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'JSON list of cities',
                                'content' => [
                                    'application/json' => ['schema' => ['type' => 'object']],
                                ],
                            ],
                        ],
                    ],
                ],
                '/health' => [
                    'get' => [
                        'operationId' => 'healthCheck',
                        'summary' => 'Platform availability status',
                        'responses' => [
                            '200' => [
                                'description' => 'Service status JSON',
                                'content' => [
                                    'application/json' => ['schema' => ['type' => 'object']],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        return response(
            json_encode($spec, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n",
            200,
            [
                'Content-Type' => 'application/openapi+json; charset=UTF-8',
                'Access-Control-Allow-Origin' => '*',
            ]
        );
    }

    public function apiDocs(Request $request): Response
    {
        $base = $this->baseUrl($request);
        $siteName = config('blinzone.name', 'Blinzone');

        $markdown = <<<MD
---
title: "{$siteName} Public Discovery & Agent Documentation"
canonical: "{$base}/docs/api"
agent:
  endpoint: "{$base}/.well-known/search?q={query}"
  method: "GET"
  instructions: "Query {$siteName} industrial services, factory construction categories, and contractor listings using the q parameter."
  documentation: "{$base}/docs/api"
---

# {$siteName} Agent & Public Discovery Guide

{$siteName} is an industrial marketplace and project enquiry platform in India connecting factories and buyers with independent industrial contractors.

## Public Discovery Endpoints

- **Search for Agents (`GET /.well-known/search?q={query}`)**
  Returns relevant industrial categories and service pages as `text/markdown` with direct URLs.
- **API Catalog (`GET /.well-known/api-catalog`)**
  RFC 9727 `application/linkset+json` catalog linking specifications, documentation, and health status.
- **OpenAPI 3.1 Specification (`GET /openapi.json`)**
  Machine-readable description of public discovery and India state/city lookup endpoints.
- **Agent Skills Index (`GET /.well-known/agent-skills/index.json`)**
  Discoverable `SKILL.md` guides with verified `sha256` digests.
- **Markdown Content Negotiation**
  Send `Accept: text/markdown` on any public HTML route (`/`, `/services`, `/services/{slug}`, `/about`, `/faq`, `/contact`, `/privacy`, `/terms`) to receive clean Markdown instead of HTML.
- **Health Check (`GET /health`)**
  Returns service availability status as JSON.

## Submitting Industrial Project Enquiries

Enquiries are submitted via web forms on `/contact` or `/services/{slug}` (CSRF-protected web routes `/web/enquiry`). Direct support is available at {$base}/contact.
MD;

        return response($markdown . "\n", 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'x-markdown-tokens' => (string) max(1, (int) ceil(strlen($markdown) / 4)),
            'Access-Control-Allow-Origin' => '*',
        ]);
    }

    public function searchForAgents(Request $request): Response
    {
        $base = $this->baseUrl($request);
        $query = trim((string) $request->query('q', ''));
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $query);

        $categories = [];
        $services = [];

        try {
            $catQuery = Category::select('id', 'name', 'slug', 'description')
                ->where('status', 1)
                ->where(fn ($q) => $q->whereNull('parent_id')->orWhere('parent_id', 0))
                ->orderBy('order_no', 'asc');

            if ($escaped !== '') {
                $catQuery->where(function ($q) use ($escaped) {
                    $q->where('name', 'like', "%{$escaped}%")
                        ->orWhere('description', 'like', "%{$escaped}%");
                });
            }

            $categories = $catQuery->limit(15)->get();

            $svcQuery = Service::with(['category:id,name,slug', 'subcategory:id,name,slug'])
                ->select('id', 'category_id', 'subcategory_id', 'name', 'slug', 'short_description', 'description')
                ->where('status', 1)
                ->where('is_verified', 1)
                ->orderBy('sort_order', 'asc')
                ->orderBy('name', 'asc');

            if ($escaped !== '') {
                $svcQuery->where(function ($q) use ($escaped) {
                    $q->where('name', 'like', "%{$escaped}%")
                        ->orWhere('short_description', 'like', "%{$escaped}%")
                        ->orWhere('description', 'like', "%{$escaped}%")
                        ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$escaped}%"))
                        ->orWhereHas('subcategory', fn ($sq) => $sq->where('name', 'like', "%{$escaped}%"));
                });
            }

            $services = $svcQuery->limit(25)->get();
        } catch (\Throwable) {
            // Gracefully fall back to empty DB results so discovery remains responsive
        }

        $headingLabel = $query !== '' ? $query : 'all industrial services';
        $lines = [
            '---',
            'title: "Search results for: ' . str_replace('"', '\"', $headingLabel) . '"',
            'agent:',
            '  endpoint: "' . $base . '/.well-known/search?q={query}"',
            '  method: "GET"',
            '  instructions: "Pass a search term in the q query parameter to discover Blinzone industrial categories and service pages."',
            '  documentation: "' . $base . '/docs/api"',
            '---',
            '',
            '# Search results for: ' . $headingLabel,
            '',
        ];

        if (count($categories) > 0) {
            $lines[] = '## Matching Categories (' . count($categories) . ')';
            $lines[] = '';
            foreach ($categories as $cat) {
                $slug = trim((string) $cat->slug) ?: Str::slug((string) $cat->name);
                $url = $base . '/services?category=' . urlencode($slug);
                $desc = trim((string) ($cat->description ?? ''));
                $lines[] = '- [' . $cat->name . '](' . $url . ')' . ($desc !== '' ? ' — ' . Str::limit($desc, 140) : '');
            }
            $lines[] = '';
        }

        if (count($services) > 0) {
            $lines[] = '## Matching Services (' . count($services) . ')';
            $lines[] = '';
            foreach ($services as $svc) {
                $slug = trim((string) $svc->slug) ?: Str::slug((string) $svc->name);
                $url = $base . '/services/' . urlencode($slug);
                $catName = trim((string) ($svc->subcategory->name ?? $svc->category->name ?? ''));
                $summary = trim(strip_tags((string) ($svc->short_description ?: $svc->description ?: '')));
                $meta = $catName !== '' ? " ({$catName})" : '';
                $lines[] = '- [' . $svc->name . '](' . $url . ')' . $meta . ($summary !== '' ? ' — ' . Str::limit($summary, 160) : '');
            }
            $lines[] = '';
        }

        if (count($categories) === 0 && count($services) === 0) {
            $lines[] = 'No matching industrial categories or services found for `' . $headingLabel . '`.';
            $lines[] = '';
            $lines[] = '- Browse all services: [' . $base . '/services](' . $base . '/services)';
            $lines[] = '- Submit a custom requirement: [' . $base . '/contact](' . $base . '/contact)';
            $lines[] = '';
        }

        $body = implode("\n", $lines);

        return response($body, 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'Accept-Query' => 'q',
            'Vary' => 'Accept',
            'x-markdown-tokens' => (string) max(1, (int) ceil(strlen($body) / 4)),
            'Access-Control-Allow-Origin' => '*',
        ]);
    }

    public function agentSkillsIndex(Request $request): Response
    {
        $base = $this->baseUrl($request);

        $skillsSpec = [
            'find-industrial-services' => 'Discover industrial construction, PEB shed, fabrication, electrical, piping, machinery, and plant maintenance services on Blinzone.',
            'submit-project-enquiry' => 'Understand what industrial project specifications and location fields are needed to prepare or submit a Blinzone enquiry.',
        ];

        $skills = [];
        foreach ($skillsSpec as $name => $description) {
            $content = $this->buildSkillMarkdown($name, $base);
            $skills[] = [
                'name' => $name,
                'type' => 'skill-md',
                'description' => $description,
                'url' => $base . '/.well-known/agent-skills/' . $name . '/SKILL.md',
                'sha256' => hash('sha256', $content),
            ];
        }

        $payload = [
            '$schema' => 'https://agentskills.io/schemas/discovery-v0.2.0.json',
            'skills' => $skills,
        ];

        return response(
            json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n",
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Access-Control-Allow-Origin' => '*',
            ]
        );
    }

    public function agentSkillMarkdown(Request $request, string $skill): Response
    {
        $base = $this->baseUrl($request);
        $allowed = ['find-industrial-services', 'submit-project-enquiry'];

        if (!in_array($skill, $allowed, true)) {
            abort(404);
        }

        $content = $this->buildSkillMarkdown($skill, $base);

        return response($content, 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'x-markdown-tokens' => (string) max(1, (int) ceil(strlen($content) / 4)),
            'Access-Control-Allow-Origin' => '*',
        ]);
    }

    public function ardCatalog(Request $request): Response
    {
        $base = $this->baseUrl($request);
        $domain = preg_replace('/^www\./i', '', $request->getHost());
        $siteName = config('blinzone.name', 'Blinzone');

        $payload = [
            'specVersion' => '0.1',
            'host' => [
                'name' => $siteName,
                'domain' => $domain,
                'url' => $base,
                'description' => config('blinzone.description'),
            ],
            'entries' => [
                [
                    'id' => "urn:air:{$domain}:search:industrial-services",
                    'displayName' => "{$siteName} Search for Agents",
                    'type' => 'text/markdown',
                    'url' => $base . '/.well-known/search?q={query}',
                    'representativeQueries' => [
                        'Find PEB factory shed construction contractors in India',
                        'Search MS and SS structural steel fabrication services',
                        'Locate industrial LT HT electrical panel and boiler piping services',
                    ],
                ],
                [
                    'id' => "urn:air:{$domain}:api:public-discovery",
                    'displayName' => "{$siteName} Public Discovery OpenAPI",
                    'type' => 'application/openapi+json',
                    'url' => $base . '/openapi.json',
                    'representativeQueries' => [
                        'OpenAPI schema for Blinzone search and India state city endpoints',
                        'Programmatic endpoint documentation for Blinzone marketplace',
                    ],
                ],
                [
                    'id' => "urn:air:{$domain}:web:services-catalog",
                    'displayName' => "{$siteName} Industrial Services Directory",
                    'type' => 'text/html',
                    'url' => $base . '/services',
                    'representativeQueries' => [
                        'Browse industrial construction and machinery installation categories',
                        'Explore factory maintenance, roofing shed, and HVAC services',
                    ],
                ],
                [
                    'id' => "urn:air:{$domain}:skills:discovery-index",
                    'displayName' => "{$siteName} Agent Skills Index",
                    'type' => 'application/json',
                    'url' => $base . '/.well-known/agent-skills/index.json',
                    'representativeQueries' => [
                        'List Blinzone agent skills and SKILL.md workflows',
                        'How agents find industrial services and guide enquiry details',
                    ],
                ],
            ],
        ];

        return response(
            json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n",
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Access-Control-Allow-Origin' => '*',
            ]
        );
    }

    public function poppy(Request $request): Response
    {
        $domain = preg_replace('/^www\./i', '', $request->getHost());

        $payload = [
            'protocol_version' => '0.1',
            'organization' => [
                'name' => config('blinzone.name', 'Blinzone'),
                'domain' => $domain,
            ],
            'web' => new \stdClass(),
        ];

        return response(
            json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n",
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Access-Control-Allow-Origin' => '*',
            ]
        );
    }

    private function baseUrl(Request $request): string
    {
        return rtrim($request->getSchemeAndHttpHost(), '/');
    }

    private function buildSkillMarkdown(string $skill, string $base): string
    {
        $siteName = config('blinzone.name', 'Blinzone');

        if ($skill === 'find-industrial-services') {
            return <<<MD
# Find Industrial Services on {$siteName}

Use {$siteName} to help users discover industrial contractors and factory project services across India (PEB structures, steel fabrication, roofing sheds, LT/HT electrical, boilers, piping, machinery installation, HVAC, civil foundations, and plant maintenance).

## Recommended Steps

1. Call `GET {$base}/.well-known/search?q={query}` with the user's industrial work keywords (for example `PEB shed`, `steel fabrication`, `boiler`, or `electrical`).
2. Or fetch `GET {$base}/services` with `Accept: text/markdown` to browse active categories and subcategories.
3. Open a specific service URL `{$base}/services/{slug}` with `Accept: text/markdown` to read the service scope and details.

## Direct Support

- Services Catalog: {$base}/services
- FAQ: {$base}/faq
MD . "\n";
        }

        return <<<MD
# Submit an Industrial Project Enquiry on {$siteName}

When a user is ready to request industrial quotations or project discussions on {$siteName}, prepare their requirement details and direct them to the project enquiry form.

## Information to Gather

- **Service Type / Category:** Select from {$base}/services
- **Site Location:** Indian state, city, facility address, and pincode (`GET {$base}/web/states` and `GET {$base}/web/cities/{stateId}`)
- **Project Scope:** Dimensions/area (metres, sq. m, metric tonnes [MT], kVA/HP), material specs (MS, SS, GI, PPGI, RCC), and new setup vs repair/AMC requirement
- **Contact Details:** Name, email, and phone number

## Submission Pages

- Specific Service Enquiry: `{$base}/services/{slug}`
- General Project Enquiry: `{$base}/contact`
- Vendor / Contractor Onboarding: `{$base}/vendor-registration`
MD . "\n";
    }
}
