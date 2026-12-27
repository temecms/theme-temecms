{{-- One post in the blog's list, given $item (a ListingItem): its date, title, line and kind, and a small picture when it has a featured image. The picture's link repeats the title's, so a keyboard and a screen reader meet only the title's. --}}
<article @class(['has-image' => $item->image !== null])>
    <time datetime="{{ $item->published->format('Y-m-d') }}">{{ $item->publishedText }}</time>
    <div>
        <h2><a href="{{ $item->url }}">{{ $item->title }}</a></h2>
        @if ($item->standfirst !== null && $item->standfirst !== '')<p>{{ $item->standfirst }}</p>@endif
        @if ($item->kicker !== null)<span class="tag">{{ $item->kicker->name }}</span>@endif
    </div>
    @if ($item->image !== null)<a class="post-thumb" href="{{ $item->url }}" tabindex="-1" aria-hidden="true"><x-teme::image :id="$item->image->id" context="row" :decorative="true" /></a>@endif
</article>
