<?php

namespace Plugins\Posts\Services;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class DocxParserService
{
    /**
     * The extracted post title for generating placeholder metadata.
     */
    protected string $postTitle = '';

    /**
     * Counter for extracted images to generate sequential alt tags.
     */
    protected int $imageCount = 0;

    /**
     * Flags whether to downlevel subheaders.
     */
    protected bool $shouldDownlevel = false;

    /**
     * Parse a DOCX file and convert it to an array containing HTML content,
     * extracted title, and metadata.
     *
     * @param  string  $filePath  Path to the .docx file
     * @return array{title: string, content: string}
     */
    public function parse(string $filePath): array
    {
        $zip = new ZipArchive;
        if ($zip->open($filePath) !== true) {
            throw new \RuntimeException('Failed to open DOCX file.');
        }

        // 1. Read relationships (for images and hyperlinks)
        $relations = $this->readRelationships($zip);

        // 2. Read document content XML
        $contentXml = $zip->getFromName('word/document.xml');
        if (! $contentXml) {
            $zip->close();
            throw new \RuntimeException('Invalid DOCX: main document part is missing.');
        }

        // 3. Parse XML using DOMDocument & XPath
        $dom = new DOMDocument;
        // Prevent XML entity injection and warnings
        libxml_use_internal_errors(true);
        $dom->loadXML($contentXml);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $xpath->registerNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
        $xpath->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');
        $xpath->registerNamespace('pic', 'http://schemas.openxmlformats.org/drawingml/2006/picture');
        $xpath->registerNamespace('wp', 'http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing');

        // Extract title: search for first Heading 1
        $this->postTitle = $this->extractTitle($xpath);
        $this->imageCount = 0;

        // Determine if we should downlevel all headings (if more than one Heading 1 in the document)
        $heading1Nodes = $xpath->query('//w:p[w:pPr/w:pStyle[@w:val="Heading1"]]');
        $this->shouldDownlevel = ($heading1Nodes && $heading1Nodes->length > 1);

        // Parse HTML body
        $htmlContent = $this->parseBody($xpath, $zip, $relations);

        $zip->close();

        return [
            'title' => $this->postTitle ?: 'Imported Post',
            'content' => $htmlContent,
        ];
    }

    /**
     * Map relationship IDs to their target media paths and hyperlinks.
     */
    protected function readRelationships(ZipArchive $zip): array
    {
        $relations = [];
        $relsXml = $zip->getFromName('word/_rels/document.xml.rels');
        if (! $relsXml) {
            return $relations;
        }

        $dom = new DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadXML($relsXml);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('rel', 'http://schemas.openxmlformats.org/package/2006/relationships');

        $nodes = $xpath->query('//rel:Relationship');
        foreach ($nodes as $node) {
            $id = $node->getAttribute('Id');
            $target = $node->getAttribute('Target');
            $type = $node->getAttribute('Type');

            if (str_contains($type, '/image')) {
                $normalizedTarget = str_replace('\\', '/', $target);
                if (str_contains($normalizedTarget, '..')) {
                    continue;
                }
                // Targets are relative to the word folder (e.g. media/image1.png)
                $relations[$id] = [
                    'type' => 'image',
                    'target' => 'word/'.ltrim($normalizedTarget, '/'),
                ];
            } elseif (str_contains($type, '/hyperlink')) {
                if ($this->isSafeHyperlinkTarget($target)) {
                    $relations[$id] = [
                        'type' => 'hyperlink',
                        'target' => trim($target),
                    ];
                }
            }
        }

        return $relations;
    }

    /**
     * Extract the main heading or first paragraph as a title candidate.
     */
    protected function extractTitle(DOMXPath $xpath): string
    {
        // Try Heading 1 first
        $headingNode = $xpath->query('//w:p[w:pPr/w:pStyle[@w:val="Heading1"]]')->item(0);
        if ($headingNode) {
            return trim($headingNode->textContent);
        }

        // Fallback to first non-empty paragraph
        $pNodes = $xpath->query('//w:p');
        foreach ($pNodes as $node) {
            $text = trim($node->textContent);
            if (! empty($text)) {
                return Str::limit($text, 100);
            }
        }

        return '';
    }

    /**
     * Convert the XML tree elements under w:body to HTML.
     */
    protected function parseBody(DOMXPath $xpath, ZipArchive $zip, array $relations): string
    {
        $bodyNode = $xpath->query('//w:body')->item(0);
        if (! $bodyNode) {
            return '';
        }

        return $this->parseBlocks($bodyNode, $xpath, $zip, $relations);
    }

    /**
     * Convert block-level children (paragraphs, lists, tables) of a container
     * (w:body or w:tc) to HTML.
     */
    protected function parseBlocks(\DOMNode $container, DOMXPath $xpath, ZipArchive $zip, array $relations): string
    {
        $html = '';
        $inList = false;
        $listType = 'ul'; // ul or ol

        foreach ($container->childNodes as $node) {
            if ($node->nodeName === 'w:p') {
                // Check if this paragraph is part of a list
                $isListItem = $xpath->query('w:pPr/w:numPr', $node)->length > 0;

                if ($isListItem) {
                    if (! $inList) {
                        // Check list type
                        $numId = $xpath->query('w:pPr/w:numPr/w:numId', $node)->item(0)?->getAttribute('w:val');
                        $listType = ($numId === '2' || $numId === '4') ? 'ol' : 'ul'; // simple heuristic
                        $html .= "<{$listType}>\n";
                        $inList = true;
                    }
                    $html .= '  <li>'.$this->parseParagraphRuns($node, $xpath, $zip, $relations)."</li>\n";
                } else {
                    if ($inList) {
                        $html .= "</{$listType}>\n";
                        $inList = false;
                    }

                    // Check Heading style
                    $style = $xpath->query('w:pPr/w:pStyle', $node)->item(0)?->getAttribute('w:val');
                    if ($style && preg_match('/Heading([1-6])/', $style, $matches)) {
                        $level = (int) $matches[1];

                        // Downlevel headers if more than one 'Header 1' on the page
                        if ($this->shouldDownlevel) {
                            $level = min(6, $level + 1);
                        } else {
                            // Standard conversion: convert h1 to h2 in blog post body
                            $level = $level === 1 ? 2 : $level;
                        }

                        $html .= "<h{$level}>".$this->parseParagraphRuns($node, $xpath, $zip, $relations)."</h{$level}>\n";
                    } else {
                        $pText = $this->parseParagraphRuns($node, $xpath, $zip, $relations);
                        if (! empty($pText) || $xpath->query('.//w:drawing', $node)->length > 0) {
                            $html .= "<p>{$pText}</p>\n";
                        }
                    }
                }
            } elseif ($node->nodeName === 'w:tbl') {
                if ($inList) {
                    $html .= "</{$listType}>\n";
                    $inList = false;
                }
                $html .= $this->parseTable($node, $xpath, $zip, $relations);
            }
        }

        if ($inList) {
            $html .= "</{$listType}>\n";
        }

        return $html;
    }

    /**
     * Parse paragraph text runs, applying styles (bold, italic, images, hyperlinks, etc.).
     */
    protected function parseParagraphRuns(\DOMNode $pNode, DOMXPath $xpath, ZipArchive $zip, array $relations): string
    {
        $text = '';

        // Find text runs (<w:r>), drawings, or hyperlinks inside the paragraph
        $children = $xpath->query('w:r|w:drawing|w:hyperlink', $pNode);

        foreach ($children as $child) {
            if ($child->nodeName === 'w:r') {
                $runText = '';
                $tNodes = $xpath->query('w:t', $child);
                foreach ($tNodes as $tNode) {
                    $runText .= htmlspecialchars($tNode->textContent);
                }

                // Check formatting
                $isBold = $xpath->query('w:rPr/w:b', $child)->length > 0;
                $isItalic = $xpath->query('w:rPr/w:i', $child)->length > 0;
                $isUnderline = $xpath->query('w:rPr/w:u', $child)->length > 0;
                $isStrike = $xpath->query('w:rPr/w:strike', $child)->length > 0;

                if ($isBold) {
                    $runText = "<strong>{$runText}</strong>";
                }
                if ($isItalic) {
                    $runText = "<em>{$runText}</em>";
                }
                if ($isUnderline) {
                    $runText = "<u>{$runText}</u>";
                }
                if ($isStrike) {
                    $runText = "<del>{$runText}</del>";
                }

                // Check if the run itself contains a drawing/image
                $drawNode = $xpath->query('.//w:drawing', $child)->item(0);
                if ($drawNode) {
                    $runText .= $this->parseDrawing($drawNode, $xpath, $zip, $relations);
                }

                $text .= $runText;
            } elseif ($child->nodeName === 'w:drawing') {
                $text .= $this->parseDrawing($child, $xpath, $zip, $relations);
            } elseif ($child->nodeName === 'w:hyperlink') {
                $rId = $child->getAttribute('r:id');
                $url = '';
                if ($rId && isset($relations[$rId]) && $relations[$rId]['type'] === 'hyperlink') {
                    $url = $relations[$rId]['target'];
                }

                // Convert link contents
                $linkText = $this->parseParagraphRuns($child, $xpath, $zip, $relations);

                if (! empty($linkText)) {
                    if (! empty($url) && $this->isSafeHyperlinkTarget($url)) {
                        // Advanced content corrections: clean URL site prefix using domain parsing
                        $siteUrlParts = parse_url(url('/'));
                        $urlParts = parse_url($url);
                        $scheme = isset($urlParts['scheme']) ? strtolower((string) $urlParts['scheme']) : '';
                        $isLocal = false;

                        if (in_array($scheme, ['http', 'https'], true)) {
                            if (empty($urlParts['host'])) {
                                $isLocal = true;
                            } elseif (isset($urlParts['host'], $siteUrlParts['host'])) {
                                if (strtolower($urlParts['host']) === strtolower($siteUrlParts['host'])) {
                                    $isLocal = true;
                                } elseif (strtolower($urlParts['host']) === 'localhost') {
                                    $isLocal = true;
                                }
                            }
                        } elseif ($scheme === '' && str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
                            $isLocal = true;
                        }

                        if ($isLocal) {
                            $path = $urlParts['path'] ?? '/';
                            $query = isset($urlParts['query']) ? '?'.$urlParts['query'] : '';
                            $fragment = isset($urlParts['fragment']) ? '#'.$urlParts['fragment'] : '';
                            $url = '/'.ltrim($path, '/').$query.$fragment;
                        }

                        if ($this->isSafeHyperlinkTarget($url)) {
                            // Determine if it is external link
                            $isExternal = (bool) preg_match('/^https?:\/\//i', $url);
                            $targetAttr = $isExternal ? ' target="_blank" rel="noopener noreferrer"' : '';

                            // Render clean a tag (strips extra word link attributes)
                            $text .= '<a href="'.htmlspecialchars($url, ENT_QUOTES, 'UTF-8').'"'.$targetAttr.'>'.$linkText.'</a>';
                        } else {
                            $text .= $linkText;
                        }
                    } else {
                        $text .= $linkText;
                    }
                }
            }
        }

        return $text;
    }

    /**
     * Validate hyperlink target scheme against XSS vectors (javascript:, data:, vbscript:).
     * Allows only http://, https://, mailto:, tel:, #, or / (non-protocol-relative).
     */
    protected function isSafeHyperlinkTarget(?string $url): bool
    {
        if ($url === null) {
            return false;
        }

        $trimmed = trim($url);
        if ($trimmed === '') {
            return false;
        }

        // Reject control characters or whitespace scheme obfuscation (e.g. jav\tascript:)
        if (preg_match('/[\x00-\x1F\x7F]/', $trimmed)) {
            return false;
        }

        if (str_starts_with($trimmed, '#')) {
            return true;
        }

        if (str_starts_with($trimmed, '/') && ! str_starts_with($trimmed, '//') && ! str_starts_with($trimmed, '/\\')) {
            return true;
        }

        return preg_match('/^(https?:\/\/|mailto:|tel:)/i', $trimmed) === 1;
    }

    /**
     * Extract image from inline drawing, store it, and return img tag.
     */
    protected function parseDrawing(\DOMNode $drawingNode, DOMXPath $xpath, ZipArchive $zip, array $relations): string
    {
        $blipNodes = $xpath->query('.//a:blip', $drawingNode);
        $embedNode = ($blipNodes && $blipNodes->length > 0) ? $blipNodes->item(0) : null;
        if (! $embedNode) {
            // GA/Office relationship mapping fallback
            $fallbackNodes = $xpath->query('.//*[@r:embed]', $drawingNode);
            $embedNode = ($fallbackNodes && $fallbackNodes->length > 0) ? $fallbackNodes->item(0) : null;
        }

        if (! $embedNode) {
            return '';
        }

        $rId = $embedNode->getAttribute('r:embed');
        if (empty($rId) || ! isset($relations[$rId]) || $relations[$rId]['type'] !== 'image') {
            return '';
        }

        $zipPath = $relations[$rId]['target'];
        if (str_contains(str_replace('\\', '/', $zipPath), '..')) {
            return '';
        }

        // Restrict extracted embedded image extensions strictly to safe raster formats
        $allowedExtensions = ['png', 'jpg', 'jpeg', 'gif', 'webp'];
        $ext = strtolower((string) pathinfo($zipPath, PATHINFO_EXTENSION));
        if ($ext === '' || ! in_array($ext, $allowedExtensions, true)) {
            return '';
        }

        $binary = $zip->getFromName($zipPath);

        if (! $binary) {
            return '';
        }

        $filename = 'post_'.uniqid().'.'.$ext;
        $savePath = 'uploads/posts/'.$filename;

        // Store to public storage disk
        Storage::disk('public')->put($savePath, $binary);
        $url = asset('storage/'.$savePath);

        // Fetch original Alt Text (descr) & Title (title) from docPr
        $docPrNode = $xpath->query('.//wp:docPr', $drawingNode)->item(0);
        $alt = '';
        $title = '';
        if ($docPrNode) {
            $alt = trim($docPrNode->getAttribute('descr'));
            $title = trim($docPrNode->getAttribute('title'));
        }

        // Clean unneeded garbage elements (like Picture 1, file extensions)
        if (preg_match('/^(Picture|Image|Grafik|Object)\s*\d+$/i', $alt) || str_ends_with(strtolower($alt), '.png') || str_ends_with(strtolower($alt), '.jpg')) {
            $alt = '';
        }
        if (preg_match('/^(Picture|Image|Grafik|Object)\s*\d+$/i', $title) || str_ends_with(strtolower($title), '.png') || str_ends_with(strtolower($title), '.jpg')) {
            $title = '';
        }

        // Generate dynamic description attributes if they are empty
        $this->imageCount++;
        $postTitleClean = $this->postTitle ?: 'Imported Post';
        if (empty($alt)) {
            $alt = "{$postTitleClean} - Image {$this->imageCount}";
        }
        if (empty($title)) {
            $title = "{$postTitleClean} - Image {$this->imageCount}";
        }

        return '<img src="'.$url.'" alt="'.htmlspecialchars($alt).'" title="'.htmlspecialchars($title).'" class="post-inline-image" />';
    }

    /**
     * Convert tables in docx to HTML.
     */
    protected function parseTable(\DOMNode $tableNode, DOMXPath $xpath, ZipArchive $zip, array $relations): string
    {
        $trNodes = $xpath->query('w:tr', $tableNode);

        // Word's "Header Row" table style option (tblLook firstRow) as fallback
        $look = $xpath->query('w:tblPr/w:tblLook', $tableNode)->item(0);
        $firstRowIsHeader = false;
        if ($look) {
            $firstRowIsHeader = $look->getAttribute('w:firstRow') === '1'
                || ((hexdec($look->getAttribute('w:val') ?: '0') & 0x0020) !== 0);
        }

        // Pass 1: build rows, resolving gridSpan (colspan) and vMerge (rowspan)
        $rows = [];
        $active = []; // grid column => cell currently extended by vMerge
        $rowIndex = 0;
        foreach ($trNodes as $tr) {
            $isHeaderRow = $xpath->query('w:trPr/w:tblHeader', $tr)->length > 0
                || ($rowIndex === 0 && $firstRowIsHeader);
            $cells = [];
            $col = 0;

            foreach ($xpath->query('w:tc', $tr) as $tc) {
                $span = (int) ($xpath->query('w:tcPr/w:gridSpan', $tc)->item(0)?->getAttribute('w:val') ?: 1);
                $span = max(1, $span);
                $vMerge = $xpath->query('w:tcPr/w:vMerge', $tc)->item(0);

                if ($vMerge && $vMerge->getAttribute('w:val') !== 'restart' && isset($active[$col])) {
                    // Continuation of a vertically merged cell
                    $active[$col]->rowspan++;
                } else {
                    $cell = (object) [
                        'node' => $tc,
                        'colspan' => $span,
                        'rowspan' => 1,
                        'header' => $isHeaderRow,
                    ];
                    $cells[] = $cell;
                    for ($i = 0; $i < $span; $i++) {
                        if ($vMerge) {
                            $active[$col + $i] = $cell;
                        } else {
                            unset($active[$col + $i]);
                        }
                    }
                }
                $col += $span;
            }

            $rows[] = $cells;
            $rowIndex++;
        }

        // Pass 2: render
        $html = "<table class=\"post-table\">\n";
        foreach ($rows as $cells) {
            $html .= "  <tr>\n";
            foreach ($cells as $cell) {
                $tag = $cell->header ? 'th' : 'td';
                $attrs = '';
                if ($cell->colspan > 1) {
                    $attrs .= ' colspan="'.$cell->colspan.'"';
                }
                if ($cell->rowspan > 1) {
                    $attrs .= ' rowspan="'.$cell->rowspan.'"';
                }

                // Cell content: paragraphs, lists, images, nested tables
                $content = trim($this->parseBlocks($cell->node, $xpath, $zip, $relations));
                if ($content === '') {
                    $content = '<p></p>';
                }
                $html .= "    <{$tag}{$attrs}>{$content}</{$tag}>\n";
            }
            $html .= "  </tr>\n";
        }
        $html .= "</table>\n";

        return $html;
    }
}
