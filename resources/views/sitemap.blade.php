<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach($pages as $page)
        @foreach(['ru', 'en'] as $language)
            <url><loc>{{ $page }}?lang={{ $language }}</loc></url>
        @endforeach
    @endforeach
</urlset>
