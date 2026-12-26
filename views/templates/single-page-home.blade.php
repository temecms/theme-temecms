{{--
    The home page: an opening with pictures of Teme to step through, what it does, plugins from the directory, and how to
    install it. The page gives its title (with its emphasis) and its standfirst; the theme says the rest, as the directory's
    pages do, so the pictures, the steps and the words stay together. Every choice is a radio button, so it works without
    the script. The blog's latest posts come before the install steps when the theme's setting is on.
--}}
@extends('theme::layouts.base')

@php
    $emphasis = trim((string) ($page->field('emphasis')?->value ?? ''));
    $title = e($page->title);
    if ($emphasis !== '' && str_contains($page->title, $emphasis)) {
        $title = e(substr($page->title, 0, strrpos($page->title, $emphasis))).'<em>'.e($emphasis).'</em>';
    }
    $docs = rtrim((string) ($themeSettings['docs_address'] ?? '/docs/'), '/').'/';
    $pluginsAt = (string) ($themeSettings['plugins_address'] ?? '/plugins/');
    $themesAt = (string) ($themeSettings['themes_address'] ?? '/theme-directory/');
    // The exact release the site runs, as an image's tag names it; '' for a build that is not a release.
    $release = is_array($teme ?? null) ? (string) ($teme['version'] ?? '') : '';
    $release = preg_match('/^\d+\.\d+\.\d+$/', $release) === 1 ? $release : '';
    $stops = [
        ['media', __('Pictures that know where they are used'), __('One library for the whole site. Each picture keeps its alt text and caption, shows how often it is used, and is made in every size a page needs.'), __('The media library: a grid of photographs, each with its name and how many times it is used.'), $docs.'media/', __('Read about Media')],
        ['themes', __('Make it look like yours'), __('Choose a theme, set its colours and type, and preview it before readers see it. Your menus stay when you change theme.'), __('The Themes page: the theme in use with its picture, and buttons to customise it and see the site.'), $themesAt, __('Browse themes')],
        ['backups', __('A backup every night, checked'), __('Teme copies the database and your media, encrypts them with a key you keep, and checks each copy. Keep them on your server, in S3 storage or over SFTP.'), __('The Backups page, saying Your site is safe, with the time of the last backup and two checked copies.'), $docs.'backups/', __('How backups work')],
    ];
    $inside = [
        [__('Writing'), __('A block editor with autosave, revisions, scheduling and review before publishing.')],
        [__('People'), __('Roles, invitations, two-factor sign-in, and bylines that credit several people.')],
        [__('Order'), __('Categories, tags, menus, and content types and fields you make on screen.')],
        [__('Readers'), __('Comments with moderation, feeds, and a page cache that clears itself.')],
        [__('Search'), __('Titles, descriptions, sitemaps and structured data, with checks as you write.')],
        [__('Languages'), __('Every item has a language, and its translations are linked.')],
        [__('AI, if you want it'), __('Your own provider and key. An assistant can do only what the person using it may do.')],
        [__('For developers'), __('A read API, plugins as Composer packages, and a kit to build and test them.')],
    ];
@endphp

@section('main')
    <section class="o1-hero" aria-labelledby="page-title">
        <div class="wrap">
            <h1 id="page-title">{!! $title !!}</h1>
            @if ($page->standfirst !== null && $page->standfirst !== '')<p class="o1-lead">{{ $page->standfirst }}</p>@endif
            <div class="cta-row"><a class="btn btn-primary" href="#install">{{ __('Install Teme') }}</a><a class="btn btn-quiet" href="{{ $docs }}">{{ __('Read the docs') }}</a></div>
            <p class="home-facts">{{ __('Free and open source') }} · {{ __('MIT licence') }} · <a href="https://github.com/temecms/teme/releases">{{ $release !== '' ? __('Version :version', ['version' => $release]) : __('Releases') }}</a></p>
            <fieldset class="home-pick home-show">
                <legend class="vh">{{ __('See Teme') }}</legend>
                <div class="home-tabs">
                    <input type="radio" name="see" id="see-write" checked><label for="see-write">{{ __('Write') }}</label><input type="radio" name="see" id="see-site"><label for="see-site">{{ __('Your site') }}</label><input type="radio" name="see" id="see-posts"><label for="see-posts">{{ __('Your posts') }}</label>
                </div>
                <figure class="home-panel" data-for="see-write">
                    <div class="home-shot">@include('theme::partials.home.shot', ['name' => 'write', 'first' => true, 'alt' => __('The editor with an article open, The bakery that opens at four, and the publishing panel beside it.')])<label class="home-spot spot-view" for="see-site"><span>{{ __('Press View it') }}</span></label></div>
                    <figcaption>{{ __('The editor, with its article already live.') }}</figcaption>
                </figure>
                <figure class="home-panel" data-for="see-site">
                    <div class="home-shot">@include('theme::partials.home.shot', ['name' => 'read', 'alt' => __('An article on the public site, with its title, summary and picture.')])</div>
                    <figcaption><span class="on-wide">{{ __('The same article, leading the front page.') }}</span><span class="on-phone">{{ __('An article, as a phone shows it.') }}</span></figcaption>
                </figure>
                <figure class="home-panel" data-for="see-posts">
                    <div class="home-shot">@include('theme::partials.home.shot', ['name' => 'organise', 'alt' => __('The list of posts with their authors, categories, status and dates.')])<label class="home-spot spot-edit" for="see-write"><span>{{ __('Press Edit') }}</span></label></div>
                    <figcaption>{{ __('Every post, with its author, category and date.') }}</figcaption>
                </figure>
            </fieldset>
        </div>
    </section>

    @foreach ($stops as [$name, $heading, $words, $alt, $address, $link])
        <section class="section @if ($loop->even) chrome @endif" aria-labelledby="home-{{ $name }}">
            <div class="wrap stop @if ($loop->even) flip @endif">
                <div class="stop-text"><h2 class="h3x" id="home-{{ $name }}">{{ $heading }}</h2><p>{{ $words }}</p><p><a href="{{ $address }}">{{ $link }}</a></p></div>
                <div class="home-shot">@include('theme::partials.home.shot', ['name' => $name, 'alt' => $alt])</div>
            </div>
        </section>
    @endforeach

    <section class="section chrome" aria-labelledby="home-plugins">
        <div class="wrap">
            <div class="home-head"><h2 id="home-plugins">{{ __('Plugins that ask before they act') }}</h2><p>{{ __('A plugin runs only after an administrator agrees to what it asks for. Every release in the directory is reviewed first.') }}</p></div>
            <x-teme::items type="plugin" :limit="100" partial="partials.home.plugins" />
            <p class="home-more"><a href="{{ $pluginsAt }}">{{ __('See all plugins') }}</a></p>
        </div>
    </section>

    <section class="section" aria-labelledby="home-inside">
        <div class="wrap">
            <div class="home-head"><h2 id="home-inside">{{ __('What comes with it') }}</h2><p>{{ __('All of this is in Teme itself, before you add a plugin.') }}</p></div>
            <dl class="home-inside">@foreach ($inside as [$term, $words])<div><dt>{{ $term }}</dt><dd>{{ $words }}</dd></div>@endforeach</dl>
        </div>
    </section>

    <section class="section chrome" aria-labelledby="home-move">
        <div class="wrap home-band">
            <div><h2 id="home-move">{{ __('Bring your WordPress site') }}</h2><p>{{ __('Posts, pages, media, people, comments and menus come across. Every old address keeps answering, with the page or a redirect to it.') }}</p></div>
            <a class="btn btn-quiet" href="/moving-from-wordpress/">{{ __('See how moving works') }}</a>
        </div>
    </section>

    @if ($themeSettings['home_latest'] ?? false)
        <section class="sec" aria-label="{{ __('From the blog') }}">
            <div class="wrap"><x-teme::region name="home-latest" /></div>
        </section>
    @endif

    @include('theme::partials.home.install', ['docs' => $docs, 'release' => $release])
@endsection
