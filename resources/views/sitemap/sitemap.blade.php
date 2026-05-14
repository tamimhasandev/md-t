<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" ml-update="aware" ml-stage="preload">
    <sitemap>
        <loc>{{ url('/sitemap/device.xml') }}</loc>
    </sitemap>
    <sitemap>
        <loc>{{ url('/sitemap/articles.xml') }}</loc>
    </sitemap>
    @foreach ($country as $item)
    <sitemap>
        <loc>{{ url("/sitemap/$item->CountrySlug.xml") }}</loc>
    </sitemap>
    @endforeach
</sitemapindex>