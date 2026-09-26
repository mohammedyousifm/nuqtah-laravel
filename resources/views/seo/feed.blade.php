{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:dc="http://purl.org/dc/elements/1.1/">
    <channel>
        <title>{{ settings()->tr('site_name') }} — {{ __('site.nav.blog') }}</title>
        <link>{{ lroute('blog.index') }}</link>
        <atom:link href="{{ lroute('blog.feed') }}" rel="self" type="application/rss+xml"/>
        <description>{{ \App\Models\Section::get('blog_intro')?->tr('subtitle') ?: settings()->tr('seo_description') }}</description>
        <language>{{ app()->getLocale() === 'ar' ? 'ar-SA' : 'en-US' }}</language>
        @if ($posts->isNotEmpty())
            <lastBuildDate>{{ $posts->first()->published_at->toRssString() }}</lastBuildDate>
        @endif
        @foreach ($posts as $post)
            <item>
                <title>{{ $post->tr('title') }}</title>
                <link>{{ lroute('blog.show', $post) }}</link>
                <guid isPermaLink="true">{{ lroute('blog.show', $post) }}</guid>
                <pubDate>{{ $post->published_at->toRssString() }}</pubDate>
                @if ($post->category)
                    <category>{{ $post->category->tr('name') }}</category>
                @endif
                <dc:creator>{{ $post->author?->name ?? settings()->tr('site_name') }}</dc:creator>
                <description>{{ $post->summary(300) }}</description>
            </item>
        @endforeach
    </channel>
</rss>
