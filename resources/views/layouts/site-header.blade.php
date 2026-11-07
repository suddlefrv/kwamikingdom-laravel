<header class="kk-site-header" data-kk-header>
    <div class="container">
        <div class="kk-site-header__bar">
            <a href="{{ route('home') }}" class="kk-site-brand" aria-label="Kwami Kingdom home">
                <img src="{{ asset('img/kwamim.png') }}" alt="Kwami Kingdom">
                <span><small>THE MIRACULOUS</small>KWAMI KINGDOM</span>
            </a>

            <nav class="kk-site-nav" data-kk-nav aria-label="Primary navigation">
                <a class="kk-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}"><i class="fa-solid fa-house"></i><span>{{ __('messages.global.Home') }}</span></a>
                <a class="kk-nav-link {{ request()->routeIs('shorts.*') ? 'is-active' : '' }}" href="{{ route('shorts.index') }}"><i class="fa-solid fa-bolt"></i><span>{{ __('messages.words.clips') }}</span></a>

                <div class="kk-dropdown" data-kk-dropdown>
                    <button class="kk-nav-link kk-dropdown__toggle" type="button" data-kk-dropdown-toggle aria-expanded="false" aria-haspopup="true"><i class="fa-solid fa-clapperboard"></i><span>{{ __('messages.global.Episodes') }}</span><i class="fa-solid fa-chevron-down kk-dropdown__chevron"></i></button>
                    <div class="kk-dropdown__menu" data-kk-dropdown-menu>
                        @foreach($footerSeasons as $navSeason)
                            <a href="{{ route('season.show', $navSeason->id) }}">{{ __('messages.words.season') }} {{ $navSeason->seasonorj }}</a>
                        @endforeach
                        <a href="{{ route('specials') }}">{{ getWord('specials', 'pagetitle') }}</a>
                    </div>
                </div>

                <a class="kk-nav-link {{ request()->routeIs('live') ? 'is-active' : '' }}" href="{{ route('live') }}"><i class="fa-solid fa-tower-broadcast"></i><span>{{ __('messages.global.Live') }}</span><b class="kk-live-dot"></b></a>
                <a class="kk-nav-link {{ request()->routeIs('credits.show') ? 'is-active' : '' }}" href="{{ route('credits.show') }}"><i class="fa-solid fa-sparkles"></i><span>{{ __('messages.pagetitle.credits') }}</span></a>

                <div class="kk-site-nav__mobile-actions"><a href="{{ route('translation.index') }}">{{ __('messages.words.translation') }}</a><a href="{{ route('availability.index') }}">{{ __('messages.words.availability') }}</a></div>
            </nav>

            <div class="kk-site-actions">
                <div class="kk-dropdown" data-kk-dropdown>
                    <button class="kk-action-button" type="button" data-kk-dropdown-toggle aria-expanded="false" aria-haspopup="true"><i class="fa-solid fa-globe"></i><span>{{ strtoupper(App::getLocale()) }}</span><i class="fa-solid fa-chevron-down kk-dropdown__chevron"></i></button>
                    <div class="kk-dropdown__menu kk-dropdown__menu--right" data-kk-dropdown-menu>
                        @foreach(['tr' => 'Türkçe', 'en' => 'English', 'de' => 'Deutsch', 'es' => 'Español', 'fr' => 'Français', 'it' => 'Italiano', 'pt' => 'Português', 'ru' => 'Русский'] as $locale => $label)
                            <a href="{{ url('lang/' . $locale) }}" class="{{ App::getLocale() === $locale ? 'is-active' : '' }}">{{ $label }}</a>
                        @endforeach
                    </div>
                </div>

                @auth
                    <div class="kk-dropdown" data-kk-dropdown>
                        <button class="kk-account-button" type="button" data-kk-dropdown-toggle aria-expanded="false" aria-haspopup="true">
                            <img src="{{ getAvatar(Auth::user()->email) }}" alt="{{ Auth::user()->username }}"><span>{{ Auth::user()->username }}</span><i class="fa-solid fa-chevron-down kk-dropdown__chevron"></i>
                        </button>
                        <div class="kk-dropdown__menu kk-dropdown__menu--right" data-kk-dropdown-menu>
                            <a href="{{ route('profile.edit') }}"><i class="fa-regular fa-user"></i> {{ __('account.profile.ui.profile_summary') }}</a>
                            <a href="{{ route('community.achievements') }}"><i class="fa-solid fa-medal"></i> {{ __('account.profile.ui.achievements') }}</a>
                            @if((int) Auth::user()->permission > 1)<a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge-high"></i> Admin Panel</a>@endif
                            <a href="{{ route('profile.logout') }}"><i class="fa-solid fa-arrow-right-from-bracket"></i> {{ getWord('signout', 'profile') }}</a>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="kk-site-login"><i class="fa-regular fa-user"></i><span>{{ __('messages.global.Signin') }}</span></a>
                @endauth
            </div>

            <button class="kk-menu-toggle" type="button" data-kk-menu-toggle aria-label="Toggle navigation" aria-expanded="false"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>

<script>
    (() => {
        const header = document.querySelector('[data-kk-header]');
        if (!header || header.dataset.kkReady === 'true') return;
        header.dataset.kkReady = 'true';

        const nav = header.querySelector('[data-kk-nav]');
        const menuToggle = header.querySelector('[data-kk-menu-toggle]');
        const dropdowns = [...header.querySelectorAll('[data-kk-dropdown]')];

        const setDropdownState = (dropdown, open) => {
            dropdown.classList.toggle('is-open', open);
            dropdown.querySelector('[data-kk-dropdown-toggle]')?.setAttribute('aria-expanded', String(open));
        };

        const closeDropdowns = (except = null) => dropdowns.forEach(dropdown => {
            if (dropdown !== except) setDropdownState(dropdown, false);
        });

        dropdowns.forEach(dropdown => {
            const toggle = dropdown.querySelector('[data-kk-dropdown-toggle]');
            toggle?.addEventListener('click', event => {
                event.preventDefault();
                event.stopPropagation();
                const isOpen = dropdown.classList.contains('is-open');
                closeDropdowns();
                setDropdownState(dropdown, !isOpen);
            });
        });

        menuToggle?.addEventListener('click', event => {
            event.stopPropagation();
            const isOpen = header.classList.toggle('is-menu-open');
            nav?.classList.toggle('is-open', isOpen);
            menuToggle.setAttribute('aria-expanded', String(isOpen));
            document.body.classList.toggle('kk-menu-open', isOpen);
            if (!isOpen) closeDropdowns();
        });

        nav?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
            if (window.innerWidth <= 1199) {
                header.classList.remove('is-menu-open');
                nav.classList.remove('is-open');
                menuToggle?.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('kk-menu-open');
            }
        }));

        document.addEventListener('click', event => {
            if (!header.contains(event.target)) closeDropdowns();
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeDropdowns();
                header.classList.remove('is-menu-open');
                nav?.classList.remove('is-open');
                menuToggle?.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('kk-menu-open');
            }
        });
        window.addEventListener('resize', () => {
            if (window.innerWidth > 1199) {
                header.classList.remove('is-menu-open');
                nav?.classList.remove('is-open');
                menuToggle?.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('kk-menu-open');
            }
        });
    })();
</script>
