{{-- One of the home page's pictures of Teme: its dark version in the dark scheme and a close cut on a phone. Given $name, $alt and optionally $first, for the one that opens the page. The files are in public/shots/home. --}}
@php
    $file = static fn (string $version): string => asset('themes/temecms/shots/home/'.$name.$version.'.webp');
    $size = static function (string $version) use ($name): string {
        [$w, $h] = getimagesize(dirname((string) app('view')->getFinder()->getHints()['theme'][0]).'/public/shots/home/'.$name.$version.'.webp') ?: [0, 0];

        return 'width="'.$w.'" height="'.$h.'"';
    };
@endphp
<picture><source media="(max-width: 640px) and (prefers-color-scheme: dark)" srcset="{{ $file('-phone-dark') }}" {!! $size('-phone-dark') !!}><source media="(max-width: 640px)" srcset="{{ $file('-phone') }}" {!! $size('-phone') !!}><source media="(prefers-color-scheme: dark)" srcset="{{ $file('-dark') }}" {!! $size('-dark') !!}><img src="{{ $file('') }}" alt="{{ $alt }}" {!! $size('') !!} @if ($first ?? false) fetchpriority="high" @else loading="lazy" @endif decoding="async"></picture>
