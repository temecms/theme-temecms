{{-- The home page's plugins: the Teme team's picks first, then the newest updated, four at most, each one link to its page in the directory. Given $items by core's items component. --}}
@include('theme::partials.directory-data')
@php
    $rows = array_map(fn ($item) => temecms_listing($item), $items);
    usort($rows, fn ($a, $b) => ($b['picked'] <=> $a['picked']) ?: ($b['updated'] <=> $a['updated']) ?: strcasecmp($a['title'], $b['title']));
@endphp
@if ($rows !== [])
    <ul class="home-plugins">
        @foreach (array_slice($rows, 0, 4) as $row)
            <li><a href="{{ $row['url'] }}"><b>{{ $row['title'] }}</b>@if ($row['summary'] !== '')<span class="sum">{{ $row['summary'] }}</span>@endif @if ($row['author'] !== '')<small>{{ $row['author'] }}</small>@endif</a></li>
        @endforeach
    </ul>
@endif
