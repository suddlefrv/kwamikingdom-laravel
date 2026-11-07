<footer class="kk-site-footer footer">
    <div class="container">
        <div class="kk-site-footer__grid">
            <section class="kk-site-footer__brand">
                <a class="kk-site-brand" href="{{ route('home') }}"><img src="{{ asset('img/kwamim.png') }}" alt="Kwami Kingdom"><span><small>THE MIRACULOUS</small>KWAMI KINGDOM</span></a>
                <p>{{ __('messages.homeui.hero_sub') }}</p>
                <a href="mailto:help@kwamikingdom.com" class="kk-site-footer__support"><i class="fa-regular fa-envelope"></i> help@kwamikingdom.com</a>
                <div class="kk-site-footer__social"><a href="/twitter" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a><a href="/instagram" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a><a href="/tiktok" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a></div>
            </section>
            <section><span class="kk-footer-label">EXPLORE</span><nav class="kk-site-footer__links"><a href="{{ route('home') }}">{{ __('messages.global.Home') }}</a><a href="{{ route('shorts.index') }}">{{ __('messages.words.clips') }}</a><a href="{{ route('specials') }}">{{ getWord('specials', 'pagetitle') }}</a><a href="{{ route('live') }}">{{ __('messages.global.Live') }}</a></nav></section>
            <section><span class="kk-footer-label">KINGDOM</span><nav class="kk-site-footer__links"><a href="{{ route('credits.show') }}">{{ __('messages.pagetitle.credits') }}</a><a href="{{ route('availability.index') }}">{{ __('messages.words.availability') }}</a><a href="{{ route('translation.index') }}">{{ __('messages.words.translation') }}</a><a href="{{ url('discord') }}">Discord</a></nav></section>
            <section><span class="kk-footer-label">SEASONS</span><nav class="kk-site-footer__links"><a href="{{ route('specials') }}">{{ getWord('specials', 'pagetitle') }}</a>@foreach($footerSeasons->take(5) as $footerSeason)<a href="{{ route('season.show', $footerSeason->id) }}">{{ __('messages.words.season') }} {{ $footerSeason->seasonorj }}</a>@endforeach</nav></section>
        </div>
        <div class="kk-site-footer__bottom"><span>© {{ date('Y') }} Kwami Kingdom</span><span><a href="{{ route('privacy') }}">{{ __('messages.words.Privacy') }}</a> · <a href="{{ route('terms') }}">{{ __('messages.words.Terms') }}</a></span><span>Made for the fandom.</span></div>
    </div>
</footer>
