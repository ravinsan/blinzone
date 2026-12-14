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
                [
                    'anchor' => $base . '/mcp',
                    'service-doc' => [
                        ['href' => $base . '/.well-known/mcp/server-card.json', 'type' => 'application/json'],
                    ],
                    'status' => [
                        ['href' => $base . '/health', 'type' => 'application/json'],
                    ],
                ],
                [
                    'anchor' => $base . '/a2a',
                    'service-doc' => [
                        ['href' => $base . '/.well-known/agent-card.json', 'type' => 'application/json'],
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
- **MCP Server (`GET /.well-known/mcp/server-card.json`, `POST /mcp`)**
  Stateless JSON-RPC 2.0 Model Context Protocol endpoint exposing `find_industrial_services` and `list_industrial_categories`.
- **A2A Agent (`GET /.well-known/agent-card.json`, `POST /a2a`)**
  Agent2Agent discovery card and JSON-RPC `message/send` task endpoint for industrial service discovery.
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
        ['categories' => $categories, 'services' => $services] = $this->queryCatalog($query);

        $headingLabel = $query !== '' ? $query : 'all industrial services';
        $frontMatter = implode("\n", [
            '---',
            'title: "Search results for: ' . str_replace('"', '\"', $headingLabel) . '"',
            'agent:',
            '  endpoint: "' . $base . '/.well-known/search?q={query}"',
            '  method: "GET"',
            '  instructions: "Pass a search term in the q query parameter to discover Blinzone industrial categories and service pages."',
            '  documentation: "' . $base . '/docs/api"',
            '---',
            '',
        ]);

        $body = $frontMatter . $this->formatSearchMarkdown($query, $categories, $services, $base);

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
            'specVersion' => '1.0',
            'host' => [
                'identifier' => "urn:air:{$domain}",
                'displayName' => $siteName,
                'domain' => $domain,
                'url' => $base,
                'description' => config('blinzone.description'),
            ],
            'entries' => [
                [
                    'identifier' => "urn:air:{$domain}:search:industrial-services",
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
                    'identifier' => "urn:air:{$domain}:mcp:catalog",
                    'displayName' => "{$siteName} MCP Server",
                    'type' => 'application/json',
                    'url' => $base . '/.well-known/mcp/server-card.json',
                    'representativeQueries' => [
                        'Call MCP tools to search industrial contractors and services on Blinzone',
                        'List all Blinzone industrial service categories via MCP',
                    ],
                ],
                [
                    'identifier' => "urn:air:{$domain}:a2a:concierge",
                    'displayName' => "{$siteName} A2A Agent",
                    'type' => 'application/json',
                    'url' => $base . '/.well-known/agent-card.json',
                    'representativeQueries' => [
                        'Ask the Blinzone A2A agent to find PEB shed or steel fabrication services',
                        'Request industrial project enquiry guidance via Agent2Agent protocol',
                    ],
                ],
                [
                    'identifier' => "urn:air:{$domain}:api:public-discovery",
                    'displayName' => "{$siteName} Public Discovery OpenAPI",
                    'type' => 'application/openapi+json',
                    'url' => $base . '/openapi.json',
                    'representativeQueries' => [
                        'OpenAPI schema for Blinzone search and India state city endpoints',
                        'Programmatic endpoint documentation for Blinzone marketplace',
                    ],
                ],
                [
                    'identifier' => "urn:air:{$domain}:web:services-catalog",
                    'displayName' => "{$siteName} Industrial Services Directory",
                    'type' => 'text/html',
                    'url' => $base . '/services',
                    'representativeQueries' => [
                        'Browse industrial construction and machinery installation categories',
                        'Explore factory maintenance, roofing shed, and HVAC services',
                    ],
                ],
                [
                    'identifier' => "urn:air:{$domain}:skills:discovery-index",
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

        return $this->jsonCorsResponse($payload);
    }

    public function mcpServerCard(Request $request): Response
    {
        $base = $this->baseUrl($request);
        $siteName = config('blinzone.name', 'Blinzone');

        $payload = [
            '$schema' => 'https://static.modelcontextprotocol.io/schemas/server-card/v1.json',
            'version' => '1.0',
            'protocolVersion' => '2025-03-26',
            'serverInfo' => [
                'name' => 'blinzone-industrial-marketplace',
                'title' => "{$siteName} Industrial Marketplace",
                'version' => '1.0.0',
            ],
            'description' => config('blinzone.description'),
            'transport' => [
                'type' => 'streamable-http',
                'endpoint' => $base . '/mcp',
            ],
            'remotes' => [
                [
                    'type' => 'streamable-http',
                    'url' => $base . '/mcp',
                ],
            ],
            'capabilities' => [
                'tools' => [
                    'listChanged' => false,
                ],
            ],
            'tools' => $this->mcpToolDefinitions(),
        ];

        return $this->jsonCorsResponse($payload);
    }

    public function mcpEndpoint(Request $request): Response
    {
        if ($request->isMethod('OPTIONS')) {
            return $this->corsPreflightResponse('POST, OPTIONS');
        }

        $body = json_decode((string) $request->getContent(), true);
        if (!is_array($body) || ($body['jsonrpc'] ?? null) !== '2.0' || !isset($body['method'])) {
            return $this->jsonRpcError($body['id'] ?? null, -32700, 'Invalid JSON-RPC 2.0 request payload');
        }

        $id = $body['id'] ?? null;
        $method = (string) $body['method'];
        $params = is_array($body['params'] ?? null) ? $body['params'] : [];

        if ($method === 'notifications/initialized') {
            return response('', 202, $this->corsHeaders());
        }

        if ($method === 'initialize') {
            return $this->jsonRpcSuccess($id, [
                'protocolVersion' => '2025-03-26',
                'capabilities' => [
                    'tools' => ['listChanged' => false],
                ],
                'serverInfo' => [
                    'name' => 'blinzone-industrial-marketplace',
                    'version' => '1.0.0',
                ],
            ]);
        }

        if ($method === 'ping') {
            return $this->jsonRpcSuccess($id, new \stdClass());
        }

        if ($method === 'tools/list') {
            return $this->jsonRpcSuccess($id, [
                'tools' => $this->mcpToolDefinitions(),
            ]);
        }

        if ($method === 'tools/call') {
            $toolName = (string) ($params['name'] ?? '');
            $args = is_array($params['arguments'] ?? null) ? $params['arguments'] : [];
            $base = $this->baseUrl($request);

            if ($toolName === 'find_industrial_services') {
                $query = trim((string) ($args['query'] ?? ''));
                ['categories' => $categories, 'services' => $services] = $this->queryCatalog($query);
                $markdown = $this->formatSearchMarkdown($query, $categories, $services, $base);

                return $this->jsonRpcSuccess($id, [
                    'content' => [['type' => 'text', 'text' => $markdown]],
                    'isError' => false,
                ]);
            }

            if ($toolName === 'list_industrial_categories') {
                ['categories' => $categories] = $this->queryCatalog('');
                $markdown = $this->formatSearchMarkdown('', $categories, [], $base);

                return $this->jsonRpcSuccess($id, [
                    'content' => [['type' => 'text', 'text' => $markdown]],
                    'isError' => false,
                ]);
            }

            return $this->jsonRpcError($id, -32602, "Unknown MCP tool: {$toolName}");
        }

        return $this->jsonRpcError($id, -32601, "Method not found: {$method}");
    }

    public function a2aAgentCard(Request $request): Response
    {
        $base = $this->baseUrl($request);
        $siteName = config('blinzone.name', 'Blinzone');

        $payload = [
            'name' => "{$siteName} Industrial Marketplace Agent",
            'description' => config('blinzone.description'),
            'version' => '1.0.0',
            'supportedInterfaces' => [
                [
                    'url' => $base . '/a2a',
                    'protocolBinding' => 'JSONRPC',
                    'protocolVersion' => '1.0',
                ],
            ],
            'capabilities' => [
                'streaming' => false,
                'pushNotifications' => false,
                'stateTransitionHistory' => false,
            ],
            'defaultInputModes' => ['text/plain'],
            'defaultOutputModes' => ['text/plain', 'text/markdown'],
            'skills' => [
                [
                    'id' => 'find-industrial-services',
                    'name' => 'Find Industrial Services',
                    'description' => 'Search active Blinzone industrial categories and verified contractor service pages across India.',
                    'tags' => ['industrial', 'peb', 'fabrication', 'electrical', 'india'],
                ],
                [
                    'id' => 'submit-project-enquiry',
                    'name' => 'Project Enquiry Guidance',
                    'description' => 'Return structured specifications and web links for submitting factory construction or plant maintenance enquiries.',
                    'tags' => ['enquiry', 'rfq', 'contractors', 'factory-setup'],
                ],
            ],
        ];

        return $this->jsonCorsResponse($payload);
    }

    public function a2aEndpoint(Request $request): Response
    {
        if ($request->isMethod('OPTIONS')) {
            return $this->corsPreflightResponse('POST, OPTIONS');
        }

        $body = json_decode((string) $request->getContent(), true);
        if (!is_array($body) || ($body['jsonrpc'] ?? null) !== '2.0' || !isset($body['method'])) {
            return $this->jsonRpcError($body['id'] ?? null, -32700, 'Invalid JSON-RPC 2.0 request payload');
        }

        $id = $body['id'] ?? null;
        $method = (string) $body['method'];
        $params = is_array($body['params'] ?? null) ? $body['params'] : [];

        if (!in_array($method, ['message/send', 'tasks/send'], true)) {
            return $this->jsonRpcError($id, -32601, "Unsupported A2A method: {$method}");
        }

        $parts = $params['message']['parts'] ?? [];
        $textChunks = [];
        if (is_array($parts)) {
            foreach ($parts as $part) {
                if (is_array($part) && isset($part['text']) && is_string($part['text'])) {
                    $textChunks[] = trim($part['text']);
                }
            }
        }

        $query = trim(implode(' ', array_filter($textChunks)));
        $base = $this->baseUrl($request);
        ['categories' => $categories, 'services' => $services] = $this->queryCatalog($query);
        $markdown = $this->formatSearchMarkdown($query, $categories, $services, $base)
            . "\n\nDirect enquiry page: {$base}/contact";

        return $this->jsonRpcSuccess($id, [
            'id' => (string) ($params['id'] ?? Str::uuid()),
            'contextId' => (string) ($params['message']['contextId'] ?? Str::uuid()),
            'status' => [
                'state' => 'completed',
                'timestamp' => now()->toAtomString(),
            ],
            'artifacts' => [
                [
                    'artifactId' => 'blinzone-catalog-results',
                    'name' => 'Blinzone Industrial Catalog Results',
                    'parts' => [
                        ['kind' => 'text', 'text' => $markdown],
                    ],
                ],
            ],
        ]);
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

    private function queryCatalog(string $query): array
    {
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

        return ['categories' => $categories, 'services' => $services];
    }

    private function formatSearchMarkdown(string $query, iterable $categories, iterable $services, string $base): string
    {
        $headingLabel = $query !== '' ? $query : 'all industrial services';
        $lines = ['# Search results for: ' . $headingLabel, ''];

        $catList = is_array($categories) ? $categories : $categories->all();
        $svcList = is_array($services) ? $services : $services->all();

        if (count($catList) > 0) {
            $lines[] = '## Matching Categories (' . count($catList) . ')';
            $lines[] = '';
            foreach ($catList as $cat) {
                $slug = trim((string) $cat->slug) ?: Str::slug((string) $cat->name);
                $url = $base . '/services?category=' . urlencode($slug);
                $desc = trim((string) ($cat->description ?? ''));
                $lines[] = '- [' . $cat->name . '](' . $url . ')' . ($desc !== '' ? ' — ' . Str::limit($desc, 140) : '');
            }
            $lines[] = '';
        }

        if (count($svcList) > 0) {
            $lines[] = '## Matching Services (' . count($svcList) . ')';
            $lines[] = '';
            foreach ($svcList as $svc) {
                $slug = trim((string) $svc->slug) ?: Str::slug((string) $svc->name);
                $url = $base . '/services/' . urlencode($slug);
                $catName = trim((string) ($svc->subcategory->name ?? $svc->category->name ?? ''));
                $summary = trim(strip_tags((string) ($svc->short_description ?: $svc->description ?: '')));
                $meta = $catName !== '' ? " ({$catName})" : '';
                $lines[] = '- [' . $svc->name . '](' . $url . ')' . $meta . ($summary !== '' ? ' — ' . Str::limit($summary, 160) : '');
            }
            $lines[] = '';
        }

        if (count($catList) === 0 && count($svcList) === 0) {
            $lines[] = 'No matching industrial categories or services found for `' . $headingLabel . '`.';
            $lines[] = '';
            $lines[] = '- Browse all services: [' . $base . '/services](' . $base . '/services)';
            $lines[] = '- Submit a custom requirement: [' . $base . '/contact](' . $base . '/contact)';
            $lines[] = '';
        }

        return implode("\n", $lines);
    }

    private function mcpToolDefinitions(): array
    {
        return [
            [
                'name' => 'find_industrial_services',
                'description' => 'Search Blinzone industrial categories and verified contractor services across India by keyword.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'query' => [
                            'type' => 'string',
                            'description' => 'Industrial service keyword (e.g. PEB shed, steel fabrication, boiler, electrical panel).',
                        ],
                    ],
                    'required' => ['query'],
                ],
            ],
            [
                'name' => 'list_industrial_categories',
                'description' => 'List active top-level industrial service categories on Blinzone.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => new \stdClass(),
                ],
            ],
        ];
    }

    private function corsHeaders(): array
    {
        return [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, POST, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Accept, Mcp-Session-Id',
        ];
    }

    private function corsPreflightResponse(string $methods): Response
    {
        return response('', 204, [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => $methods,
            'Access-Control-Allow-Headers' => 'Content-Type, Accept, Mcp-Session-Id',
        ]);
    }

    private function jsonCorsResponse(array $payload, int $status = 200): Response
    {
        return response(
            json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n",
            $status,
            array_merge(
                ['Content-Type' => 'application/json; charset=UTF-8'],
                $this->corsHeaders()
            )
        );
    }

    private function jsonRpcSuccess(mixed $id, mixed $result): Response
    {
        return $this->jsonCorsResponse([
            'jsonrpc' => '2.0',
            'id' => $id,
            'result' => $result,
        ]);
    }

    private function jsonRpcError(mixed $id, int $code, string $message): Response
    {
        return $this->jsonCorsResponse([
            'jsonrpc' => '2.0',
            'id' => $id,
            'error' => [
                'code' => $code,
                'message' => $message,
            ],
        ], 400);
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
