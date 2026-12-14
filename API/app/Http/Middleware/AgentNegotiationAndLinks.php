<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AgentNegotiationAndLinks
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        if (!$request->isMethod('GET') && !$request->isMethod('HEAD')) {
            return $response;
        }

        $contentType = strtolower((string) $response->headers->get('Content-Type', ''));
        $isHtml = $contentType === '' || str_contains($contentType, 'text/html');

        if ($response->getStatusCode() !== 200 || !$isHtml) {
            return $response;
        }

        $this->appendDiscoveryLinkHeaders($response);
        $response->headers->set('Vary', 'Accept', false);

        if ($this->wantsMarkdown($request)) {
            $html = $response->getContent();
            if (is_string($html) && $html !== '') {
                $markdown = $this->convertHtmlToMarkdown($html, $request);
                $tokens = max(1, (int) ceil(strlen($markdown) / 4));

                $response->setContent($markdown);
                $response->headers->set('Content-Type', 'text/markdown; charset=UTF-8');
                $response->headers->set('x-markdown-tokens', (string) $tokens);
            }
        }

        return $response;
    }

    private function appendDiscoveryLinkHeaders(Response $response): void
    {
        $links = [
            '</.well-known/ard.json>; rel="ard"',
            '</.well-known/api-catalog>; rel="api-catalog"',
            '</docs/api>; rel="service-doc"',
            '</openapi.json>; rel="service-desc"',
            '</.well-known/agent-skills/index.json>; rel="service-meta"',
            '</sitemap.xml>; rel="sitemap"; type="application/xml"',
        ];

        $existing = (string) $response->headers->get('Link', '');
        $combined = $existing !== '' ? $existing . ', ' . implode(', ', $links) : implode(', ', $links);
        $response->headers->set('Link', $combined);
    }

    private function wantsMarkdown(Request $request): bool
    {
        $accept = strtolower((string) $request->header('Accept', ''));
        if (!str_contains($accept, 'text/markdown')) {
            return false;
        }

        // Respect explicit HTML preference if text/html carries higher q-value than text/markdown
        $mdPos = strpos($accept, 'text/markdown');
        $htmlPos = strpos($accept, 'text/html');

        return $htmlPos === false || $mdPos < $htmlPos;
    }

    private function convertHtmlToMarkdown(string $html, Request $request): string
    {
        $base = rtrim($request->getSchemeAndHttpHost(), '/');
        $title = $this->extractTitle($html) ?: config('blinzone.name', 'Blinzone');
        $description = $this->extractMetaContent($html, 'description');
        $canonical = $this->extractCanonical($html) ?: $request->fullUrl();

        $bodyHtml = $this->extractMainHtml($html);
        $bodyMarkdown = $this->domToMarkdown($bodyHtml);

        $frontMatter = [
            '---',
            'title: "' . str_replace('"', '\"', $title) . '"',
        ];
        if ($description !== '') {
            $frontMatter[] = 'description: "' . str_replace('"', '\"', $description) . '"';
        }
        $frontMatter[] = 'canonical: "' . str_replace('"', '\"', $canonical) . '"';
        $frontMatter[] = 'agent:';
        $frontMatter[] = '  endpoint: "' . $base . '/.well-known/search?q={query}"';
        $frontMatter[] = '  method: "GET"';
        $frontMatter[] = '  instructions: "Query Blinzone industrial services and factory project categories using the q parameter."';
        $frontMatter[] = '  documentation: "' . $base . '/docs/api"';
        $frontMatter[] = '---';

        return implode("\n", $frontMatter) . "\n\n" . trim($bodyMarkdown) . "\n";
    }

    private function extractTitle(string $html): string
    {
        if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $m)) {
            return trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        }

        return '';
    }

    private function extractMetaContent(string $html, string $name): string
    {
        $pattern = '/<meta\b[^>]*name=["\']' . preg_quote($name, '/') . '["\'][^>]*content=["\']([^"\']*)["\'][^>]*>/i';
        if (preg_match($pattern, $html, $m)) {
            return trim(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        }

        return '';
    }

    private function extractCanonical(string $html): string
    {
        if (preg_match('/<link\b[^>]*rel=["\']canonical["\'][^>]*href=["\']([^"\']*)["\'][^>]*>/i', $html, $m)) {
            return trim(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        }

        return '';
    }

    private function extractMainHtml(string $html): string
    {
        if (preg_match('/<main\b[^>]*>(.*)<\/main>/is', $html, $m)) {
            return $m[1];
        }
        if (preg_match('/<body\b[^>]*>(.*)<\/body>/is', $html, $m)) {
            return $m[1];
        }

        return $html;
    }

    private function domToMarkdown(string $fragment): string
    {
        if (!class_exists(\DOMDocument::class)) {
            return trim(preg_replace("/\n{3,}/", "\n\n", strip_tags($fragment)) ?? '');
        }

        $prev = libxml_use_internal_errors(true);
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body>' . $fragment . '</body></html>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $body = $dom->getElementsByTagName('body')->item(0);
        if (!$body) {
            return '';
        }

        $out = $this->renderNode($body);
        $out = preg_replace("/[ \t]+\n/", "\n", $out) ?? $out;
        $out = preg_replace("/\n{3,}/", "\n\n", $out) ?? $out;

        return trim($out);
    }

    private function renderNode(\DOMNode $node): string
    {
        if ($node->nodeType === XML_TEXT_NODE) {
            return preg_replace('/\s+/', ' ', (string) $node->nodeValue) ?? '';
        }

        if ($node->nodeType !== XML_ELEMENT_NODE) {
            return '';
        }

        /** @var \DOMElement $node */
        $tag = strtolower($node->tagName);

        if (in_array($tag, ['script', 'style', 'noscript', 'svg', 'button'], true)) {
            return '';
        }

        if ($node->hasAttribute('aria-hidden') && $node->getAttribute('aria-hidden') === 'true') {
            return '';
        }

        $childrenText = '';
        foreach ($node->childNodes as $child) {
            $childrenText .= $this->renderNode($child);
        }
        $trimmed = trim($childrenText);

        return match ($tag) {
            'h1' => $trimmed !== '' ? "\n\n# {$trimmed}\n\n" : '',
            'h2' => $trimmed !== '' ? "\n\n## {$trimmed}\n\n" : '',
            'h3' => $trimmed !== '' ? "\n\n### {$trimmed}\n\n" : '',
            'h4' => $trimmed !== '' ? "\n\n#### {$trimmed}\n\n" : '',
            'p', 'summary' => $trimmed !== '' ? "\n\n{$trimmed}\n\n" : '',
            'br' => "\n",
            'hr' => "\n\n---\n\n",
            'li' => $trimmed !== '' ? "\n- {$trimmed}" : '',
            'ul', 'ol' => $trimmed !== '' ? "\n{$trimmed}\n" : '',
            'strong', 'b' => $trimmed !== '' ? "**{$trimmed}**" : '',
            'em', 'i' => $trimmed !== '' ? "*{$trimmed}*" : '',
            'code' => $trimmed !== '' ? "`{$trimmed}`" : '',
            'a' => $this->renderAnchor($node, $trimmed),
            'section', 'article', 'header', 'footer', 'nav', 'div', 'details' => $trimmed !== '' ? "\n{$trimmed}\n" : '',
            default => $childrenText,
        };
    }

    private function renderAnchor(\DOMElement $node, string $label): string
    {
        $href = trim($node->getAttribute('href'));
        if ($label === '') {
            return '';
        }
        if ($href === '' || str_starts_with($href, '#')) {
            return $label;
        }

        return "[{$label}]({$href})";
    }
}
