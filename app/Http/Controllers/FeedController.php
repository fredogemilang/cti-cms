<?php

namespace App\Http\Controllers;

use App\Models\CptEntry;
use App\Models\Page;
use Illuminate\Http\Response;

class FeedController extends Controller
{
    protected function escapeCdata(string $value): string
    {
        return str_replace(']]>', ']]]]><![CDATA[>', $value);
    }

    public function index(): Response
    {
        $siteName = setting('site_name', config('app.name'));
        $siteTagline = setting('site_tagline', '');
        $baseUrl = rtrim((string) config('app.url'), '/');
        $siteUrl = $baseUrl !== '' ? "{$baseUrl}/" : url('/');
        $feedUrl = $baseUrl !== '' ? "{$baseUrl}/feed" : url('/feed');

        // Fetch recent published CPT entries from active & publicly queryable post types only
        $posts = CptEntry::with('postType')
            ->whereHas('postType', fn ($q) => $q->where('is_active', true)->where('publicly_queryable', true))
            ->published()
            ->latest('published_at')
            ->take(30)
            ->get();

        $pages = Page::published()
            ->latest('published_at')
            ->take(10)
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">'."\n";
        $xml .= '  <channel>'."\n";
        $xml .= '    <title>'.e($siteName).'</title>'."\n";
        $xml .= '    <link>'.e($siteUrl).'</link>'."\n";
        $xml .= '    <description>'.e($siteTagline).'</description>'."\n";
        $xml .= '    <language>'.e(app()->getLocale()).'</language>'."\n";
        $xml .= '    <pubDate>'.date(DATE_RSS).'</pubDate>'."\n";
        $xml .= '    <atom:link href="'.e($feedUrl).'" rel="self" type="application/rss+xml" />'."\n";

        foreach ($posts as $post) {
            $title = (string) $post->title;
            $link = $post->getUrl();
            $rawDescription = (string) ($post->excerpt ?: mb_substr(strip_tags((string) ($post->content ?? '')), 0, 300));
            $description = $this->escapeCdata($rawDescription);
            $pubDate = $post->published_at ? $post->published_at->format(DATE_RSS) : date(DATE_RSS);

            $xml .= '    <item>'."\n";
            $xml .= '      <title>'.e($title).'</title>'."\n";
            $xml .= '      <link>'.e($link).'</link>'."\n";
            $xml .= '      <guid isPermaLink="true">'.e($link).'</guid>'."\n";
            $xml .= '      <pubDate>'.e($pubDate).'</pubDate>'."\n";
            $xml .= '      <description><![CDATA['.$description.']]></description>'."\n";
            $xml .= '    </item>'."\n";
        }

        foreach ($pages as $page) {
            if ($page->slug === 'home') {
                continue;
            }
            $title = (string) $page->title;
            $link = $page->getUrl();
            $pubDate = $page->published_at ? $page->published_at->format(DATE_RSS) : date(DATE_RSS);

            $xml .= '    <item>'."\n";
            $xml .= '      <title>'.e($title).'</title>'."\n";
            $xml .= '      <link>'.e($link).'</link>'."\n";
            $xml .= '      <guid isPermaLink="true">'.e($link).'</guid>'."\n";
            $xml .= '      <pubDate>'.e($pubDate).'</pubDate>'."\n";
            $xml .= '      <description><![CDATA['.$this->escapeCdata(e($title)).']]></description>'."\n";
            $xml .= '    </item>'."\n";
        }

        $xml .= '  </channel>'."\n";
        $xml .= '</rss>';

        return response($xml, 200, [
            'Content-Type' => 'application/rss+xml; charset=UTF-8',
        ]);
    }
}
