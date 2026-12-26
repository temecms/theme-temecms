{{--
    The home page's install steps, one set for each place Teme runs. The places are radio buttons drawn as tabs, so choosing
    one needs no script; the theme's script adds Copy. Given $docs (the docs home's address) and $release ('' when unknown).
--}}
@php
    $ways = ['dokploy' => 'Dokploy', 'stackstead' => 'Stackstead', 'coolify' => 'Coolify', 'server' => __('Your own server')];
@endphp
<section class="section" id="install" aria-labelledby="install-title">
    <div class="wrap home-install">
        <div class="home-head"><h2 id="install-title">{{ __('Install Teme') }}</h2></div>
        <fieldset class="home-pick">
            <legend>{{ __('Where will it run?') }}</legend>
            <div class="home-tabs">
                @foreach ($ways as $key => $label)<input type="radio" name="install-on" id="on-{{ $key }}"@if ($loop->first) checked @endif><label for="on-{{ $key }}">{{ $label }}</label>@endforeach
            </div>
            <div class="home-panel" data-for="on-dokploy">
                <h3>Dokploy</h3>
                <ol>
                    <li>{!! __('In your project, choose <b>Create Service</b>, then <b>Template</b>.') !!}</li>
                    <li>{!! __('In <b>Base URL</b>, paste this address:') !!}<div class="cmd"><code>https://raw.githubusercontent.com/temecms/temecms-for-dokploy/main</code></div></li>
                    <li>{!! __('Choose <b>TemeCMS</b>, then <b>Create</b>. Every setting is filled in for you.') !!}</li>
                    <li>{!! __('Choose <b>Deploy</b>. When it finishes, the <b>deploy</b> log shows your setup page’s address and a code.') !!}</li>
                </ol>
                <p><a href="https://github.com/temecms/temecms-for-dokploy#readme">{{ __('The full Dokploy steps') }}</a></p>
            </div>
            <div class="home-panel" data-for="on-stackstead">
                <h3>Stackstead</h3>
                <ol>
                    <li>{!! __('Choose <b>New</b>, then <b>App</b>.') !!}</li>
                    <li>{!! __('Under <b>Where its code is</b>, keep <b>GitHub</b> and choose this repository:') !!}<div class="cmd"><code>temecms/temecms-for-stackstead</code></div></li>
                    <li>{{ __('Check that it found Teme’s parts and its PostgreSQL database.') }}</li>
                    <li>{{ __('Follow the guide for the settings, then deploy.') }}</li>
                </ol>
                <p><a href="https://github.com/temecms/temecms-for-stackstead#readme">{{ __('The full Stackstead steps') }}</a></p>
            </div>
            <div class="home-panel" data-for="on-coolify">
                <h3>Coolify</h3>
                <p>{{ __('Coolify runs Teme’s Compose recipe behind its own proxy. The guide has the settings to enter, one by one.') }}</p>
                <p class="muted">{{ __('This guide is written, and nobody has yet proved it on a real Coolify server.') }}</p>
                <p><a href="{{ $docs }}running-teme-on-coolify/">{{ __('The Coolify guide') }}</a></p>
            </div>
            <div class="home-panel" data-for="on-server">
                <h3>{{ __('Your own server') }}</h3>
                @if ($release !== '')
                    <p>{{ __('With Docker on the server, take the recipe out of Teme’s image:') }}</p>
                    <div class="codeblock"><div class="cb-bar"><span>sh</span></div><pre tabindex="0"><code>docker create --name teme-recipe ghcr.io/temecms/teme:{{ $release }}
docker cp teme-recipe:/var/www/html/docker ./teme
docker rm teme-recipe
cd teme</code></pre></div>
                    <p>{{ __('The guide then takes you through the secrets, HTTPS and your first account.') }}</p>
                @else
                    <p>{{ __('With Docker on the server, the guide takes you through the recipe, the secrets, HTTPS and your first account.') }}</p>
                @endif
                <p><a href="{{ $docs }}install/">{{ __('The install guide') }}</a></p>
            </div>
        </fieldset>
        <p class="home-need">{{ __('You need a server with an Intel or AMD processor and Docker.') }} <a href="{{ $docs }}sizing-a-server/">{{ __('What size of server') }}</a></p>
    </div>
</section>
