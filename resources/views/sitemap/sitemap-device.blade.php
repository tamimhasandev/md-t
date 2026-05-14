<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach ($device as $item)
        <url>
            <loc>{{ url('/') }}/mobiles/{{ $item->slug }}@if (isset(app('request')->country))/price-in-{{ app('request')->country }}@endif</loc>
            <lastmod>{{ $item->updated_at->tz('UTC')->toAtomString() }}</lastmod>
            <changefreq>daily</changefreq>
            <priority>1.0</priority>
        </url>
    @endforeach
</urlset>