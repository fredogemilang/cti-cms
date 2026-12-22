<?php

namespace App\Services;

use DOMAttr;
use DOMDocument;
use DOMElement;
use DOMNode;

class ContentSanitizerService
{
    /**
     * Dangerous HTML/SVG elements that must always be stripped completely.
     *
     * @var array<int, string>
     */
    protected const FORBIDDEN_TAGS = [
        'script',
        'object',
        'embed',
        'applet',
        'base',
        'meta',
        'link',
        'form',
        'style',
        'noscript',
        'template',
        'foreignobject',
    ];

    /**
     * Sanitize and format legacy/imported HTML content into clean, XSS-free, TipTap-compatible HTML.
     */
    public function sanitize(?string $html): string
    {
        if (empty($html) || ! is_string($html)) {
            return $html ?? '';
        }

        $clean = str_replace("\0", '', $html);

        // Strip any embedded PHP / XML processing tags early
        $clean = preg_replace('/<\?(?:php|=)?.*?\?>/is', '', $clean) ?? $clean;

        // 1. Demote <h1> in body content to <h2> (H1 is reserved for Page Title)
        $clean = preg_replace('/<h1(\s[^>]*)?>(.*?)<\/h1>/is', '<h2$1>$2</h2>', $clean) ?? $clean;

        // 2. Convert <span style="...font-weight: 700|bold..."> or <b> to <strong>
        $clean = preg_replace_callback('/<span\s+[^>]*style=["\'][^"\']*font-weight:\s*(700|bold)[^"\']*["\'][^>]*>(.*?)<\/span>/is', function ($matches) {
            return '<strong>'.$matches[2].'</strong>';
        }, $clean) ?? $clean;

        $clean = preg_replace('/<b(\s[^>]*)?>(.*?)<\/b>/is', '<strong>$2</strong>', $clean) ?? $clean;

        // 3. Convert <span style="...font-style: italic..."> or <i> to <em>
        $clean = preg_replace_callback('/<span\s+[^>]*style=["\'][^"\']*font-style:\s*italic[^"\']*["\'][^>]*>(.*?)<\/span>/is', function ($matches) {
            return '<em>'.($matches[1] ?? '').'</em>';
        }, $clean) ?? $clean;

        $clean = preg_replace('/<i(\s[^>]*)?>(.*?)<\/i>/is', '<em>$2</em>', $clean) ?? $clean;

        // 4. Convert <span style="...text-decoration: underline..."> to <u>
        $clean = preg_replace_callback('/<span\s+[^>]*style=["\'][^"\']*text-decoration:\s*underline[^"\']*["\'][^>]*>(.*?)<\/span>/is', function ($matches) {
            return '<u>'.$matches[1].'</u>';
        }, $clean) ?? $clean;

        // 5. Convert styled pseudo-headings (<p style="...font-size: 24px..."> or <p class="...h2...">) to <h2>
        $clean = preg_replace_callback('/<p\s+[^>]*(style=["\'][^"\']*font-size:\s*(2[0-9]|3[0-6])px[^"\']*["\']|class=["\'][^"\']*\b(h1|h2|title)\b[^"\']*["\'])[^>]*>(.*?)<\/p>/is', function ($matches) {
            return '<h2>'.strip_tags($matches[4], '<strong><em><u><s><code><del><strike><a><span><img>').'</h2>';
        }, $clean) ?? $clean;

        // 6. Clean MS Word / Mso classes and inline styles
        $clean = preg_replace('/class=["\'](Mso[a-zA-Z0-9]+|wp-block-[a-zA-Z0-9-]+)[^"\']*["\']/i', '', $clean) ?? $clean;
        $clean = preg_replace('/style=["\'](margin|padding|font-family|font-size|line-height|color|background-color):\s*[^"\';]+;?\s*["\']/i', '', $clean) ?? $clean;

        // 7. Unwrap plain <span> tags with no attributes
        $clean = preg_replace('/<span>\s*(.*?)\s*<\/span>/is', '$1', $clean) ?? $clean;
        $clean = preg_replace('/<span\s*>(.*?)<\/span>/is', '$1', $clean) ?? $clean;

        // 8. Remove empty inline attributes (e.g. <p  > or <h2 class="">)
        $clean = preg_replace('/\s+class=["\']\s*["\']/', '', $clean) ?? $clean;
        $clean = preg_replace('/\s+style=["\']\s*["\']/', '', $clean) ?? $clean;

        // 9. Collapse excessive empty paragraphs (<p>&nbsp;</p> or <p></p>)
        $clean = preg_replace('/(<p>\s*(&nbsp;|\s)*\s*<\/p>\s*){3,}/i', '<p>&nbsp;</p>', $clean) ?? $clean;

        // 10. Structural DOM XSS sanitization (only parse when markup tags are present so plain text '&' is not entity-encoded)
        if (str_contains($clean, '<')) {
            $clean = $this->stripXssWithDom($clean);
        }

        // 11. Auto-linkify: add Tailwind classes to <a> tags that have attributes (e.g. href) and don't already have a class
        $clean = preg_replace_callback('/<a\s+([^>]*?)>/i', function ($matches) {
            $attrs = $matches[1];
            if (preg_match('/\bclass\s*=/i', $attrs)) {
                return $matches[0];
            }

            return '<a '.$attrs.' class="text-primary hover:underline font-semibold">';
        }, $clean) ?? $clean;

        return trim($clean);
    }

    /**
     * Parse HTML fragment with DOMDocument (UTF-8 safe) and strip dangerous elements, attributes, and URI schemes.
     */
    protected function stripXssWithDom(string $html): string
    {
        $wrapped = '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"></head>'
            .'<body><div id="__cms_sanitize_root__">'.$html.'</div></body></html>';

        $dom = new DOMDocument;
        $previousErrorState = libxml_use_internal_errors(true);

        $loaded = $dom->loadHTML($wrapped, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorState);

        if (! $loaded) {
            return strip_tags($html, '<p><br><strong><em><u><s><code><pre><blockquote><ul><ol><li><h2><h3><h4><h5><h6><table><thead><tbody><tr><th><td>');
        }

        $root = $dom->getElementById('__cms_sanitize_root__');
        if (! $root) {
            return '';
        }

        $this->cleanDomNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        // Restore SVG camelCase attributes lowercased by libxml's HTML parser
        $output = preg_replace('/\bviewbox=/i', 'viewBox=', $output) ?? $output;
        $output = preg_replace('/\bpreserveaspectratio=/i', 'preserveAspectRatio=', $output) ?? $output;

        return $output;
    }

    /**
     * Recursively inspect and sanitize child nodes under a container DOMNode.
     */
    protected function cleanDomNode(DOMNode $parent): void
    {
        $children = iterator_to_array($parent->childNodes);

        foreach ($children as $node) {
            if ($node->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($node);

                continue;
            }

            if (! ($node instanceof DOMElement)) {
                continue;
            }

            $tag = strtolower($node->nodeName);
            $localTag = strtolower((string) ($node->localName ?: $node->nodeName));

            if (in_array($tag, self::FORBIDDEN_TAGS, true) || in_array($localTag, self::FORBIDDEN_TAGS, true)) {
                $parent->removeChild($node);

                continue;
            }

            if ($tag === 'iframe' || $localTag === 'iframe') {
                $src = trim($node->getAttribute('src'));
                if (! $this->isAllowedIframeSrc($src)) {
                    $parent->removeChild($node);

                    continue;
                }
            }

            $this->sanitizeElementAttributes($node);
            $this->cleanDomNode($node);
        }
    }

    /**
     * Allow <iframe> embeds strictly from YouTube and Google Maps over HTTPS.
     */
    protected function isAllowedIframeSrc(string $src): bool
    {
        if ($src === '' || preg_match('/[\x00-\x1F\x7F]/', $src)) {
            return false;
        }

        return (bool) preg_match(
            '#^https://(www\.youtube\.com/embed/|www\.youtube-nocookie\.com/embed/|maps\.google\.com/|www\.google\.com/maps/)#i',
            $src
        );
    }

    /**
     * Strip event handlers, srcdoc, dangerous URI schemes, and CSS script expressions from a DOMElement.
     */
    protected function sanitizeElementAttributes(DOMElement $element): void
    {
        if (! $element->hasAttributes()) {
            return;
        }

        /** @var array<int, DOMAttr> $attributes */
        $attributes = iterator_to_array($element->attributes);

        foreach ($attributes as $attr) {
            $name = strtolower($attr->nodeName);
            $localName = strtolower((string) ($attr->localName ?: $attr->nodeName));
            $value = (string) $attr->nodeValue;

            // 1. Strip all on* event handlers and iframe srcdoc
            if (
                str_starts_with($name, 'on') ||
                str_starts_with($localName, 'on') ||
                $name === 'srcdoc' ||
                $localName === 'srcdoc'
            ) {
                $element->removeAttributeNode($attr);

                continue;
            }

            // 2. Strip dangerous URI schemes from URL-bearing attributes
            if (
                in_array($name, ['href', 'xlink:href', 'action', 'formaction', 'data', 'background'], true) ||
                in_array($localName, ['href', 'action', 'formaction'], true)
            ) {
                $compact = $this->normalizeUriForSchemeCheck($value);
                if (preg_match('/^(javascript|vbscript|data):/i', $compact)) {
                    $element->removeAttributeNode($attr);

                    continue;
                }
            }

            if ($name === 'src' || $localName === 'src' || $name === 'poster' || $localName === 'poster') {
                $compact = $this->normalizeUriForSchemeCheck($value);
                if (preg_match('/^(javascript|vbscript):/i', $compact)) {
                    $element->removeAttributeNode($attr);

                    continue;
                }
                if (
                    str_starts_with($compact, 'data:') &&
                    ! preg_match('/^data:image\/(png|jpe?g|gif|webp);base64,[a-z0-9+\/=]+$/i', $compact)
                ) {
                    $element->removeAttributeNode($attr);

                    continue;
                }
            }

            if ($name === 'srcset' || $localName === 'srcset') {
                $compact = $this->normalizeUriForSchemeCheck($value);
                if (preg_match('/(javascript|vbscript):|data:(?!image\/(png|jpe?g|gif|webp);base64)/i', $compact)) {
                    $element->removeAttributeNode($attr);

                    continue;
                }
            }

            // 3. Sanitize inline style attributes against CSS expressions & script URIs
            if ($name === 'style' || $localName === 'style') {
                $decodedStyle = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $compactStyle = strtolower((string) preg_replace('/\/\*.*?\*\/|[\x00-\x20]+/s', '', $decodedStyle));
                $compactStyleNoEsc = str_replace('\\', '', $compactStyle);

                if (
                    str_contains($compactStyleNoEsc, 'expression(') ||
                    str_contains($compactStyleNoEsc, 'javascript:') ||
                    str_contains($compactStyleNoEsc, 'vbscript:') ||
                    str_contains($compactStyleNoEsc, 'data:text/html') ||
                    str_contains($compactStyleNoEsc, 'data:image/svg') ||
                    str_contains($compactStyleNoEsc, '-moz-binding') ||
                    str_contains($compactStyleNoEsc, 'behavior:') ||
                    str_contains($compactStyleNoEsc, '@import')
                ) {
                    $element->removeAttributeNode($attr);

                    continue;
                }
            }
        }
    }

    /**
     * Decode HTML entities and strip whitespace/control chars to defeat obfuscated URI schemes.
     */
    protected function normalizeUriForSchemeCheck(string $value): string
    {
        $decoded = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return strtolower((string) preg_replace('/[\x00-\x20\x7F]+/', '', $decoded));
    }
}
