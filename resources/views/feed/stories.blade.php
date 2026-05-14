<?='<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL?>
<rss version="2.0"
xmlns:content="http://purl.org/rss/1.0/modules/content/"
xmlns:wfw="http://wellformedweb.org/CommentAPI/"
xmlns:dc="http://purl.org/dc/elements/1.1/"
xmlns:atom="http://www.w3.org/2005/Atom"
xmlns:sy="http://purl.org/rss/1.0/modules/syndication/"
xmlns:slash="http://purl.org/rss/1.0/modules/slash/"
>
    <channel>
        <title><![CDATA[ {{config('app.name');}} ]]></title>
        <link><![CDATA[ {{config('app.url');}} ]]></link>
        <description><![CDATA[ latest mobile phone news and updates!]]></description>
        <language>en</language>
        <pubDate>{{ now() }}</pubDate>
  
        @foreach($device as $post)
            <item>
                <title><![CDATA[{{ $post->title }} @if (isset(app('request')->country))price in {{ app('request')->country }}@endif]]></title>
                <link>{{ url("/web-stories/$post->slug") }}@if (isset(app('request')->country))/price-in-{{ app('request')->country }}@endif</link>
                <description><![CDATA[{!! $post->explain !!}]]></description>
                <category>{{ $post->category }}</category>
                <author><![CDATA[Gizbird Team]]></author>
                <guid>{{ $post->id }}</guid>
                <pubDate>{{ $post->created_at }}</pubDate>
                <content:encoded>
                <![CDATA[ <figure><img src="{{asset("/uploads/$post->product_image")}}" class="type:primaryImage" /></figure> <p>Check the full specifications of {{ $post->title }}....</p> </div> ]]>
                </content:encoded>
            </item>
        @endforeach
    </channel>
</rss>