<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Route;


if(!function_exists('seoTitle')){
    function seoTitle()
    {
        $brand = seoBrand();
        $route = Route::currentRouteName();
        $label = match ($route) {
            'specials' => 'Special Episodes',
            'credits.show' => 'Credits',
            'translation.index' => 'Translations',
            'availability.index' => 'Availability',
            'shorts.index' => 'Shorts & Clips',
            'live' => 'Live Stream',
            'profile.edit' => 'Account',
            'login' => 'Sign In',
            'register' => 'Create Account',
            'privacy' => 'Privacy Policy',
            'terms' => 'Terms & Conditions',
            'season.show' => seoSeasonLabel(),
            'watch.normal', 'watch.special' => seoEpisodeLabel(),
            'shorts.show' => seoShortLabel(),
            'home', null => 'Miraculous Episodes, Specials & Shorts',
            default => 'Miraculous Episodes, Specials & Shorts',
        };

        return seoLimit($label . ' | ' . $brand, 60);
    }
}


if(!function_exists('alertAdmin')){
    function alertAdmin($type, $msg, $redirect = "/", $time = 0){
        if($time != 0){
            echo '<script>    setTimeout(function(){
        window.location.assign("'. $redirect .'");
        },' . $time*1000 .  ');</script>';
        }
        if($type == "danger"){
            return '<div class="alert alert-danger" role="alert">
  <div>'.$msg .

                '</div>
</div>';
        } elseif($type == "success") {
            return '<div class="alert alert-success" role="alert">
    <div>'.$msg .

                '</div>
</div>';
        } elseif($type == "warning"){
            return '<div class="alert alert-warning" role="alert">
    <div>'.$msg .

                '</div>
</div>';
        }
    }
}

if(!function_exists('kisalt')){
    function kisalt($kelime, $str = 10)
    {
        if (strlen($kelime) > $str)
        {
            if (function_exists("mb_substr")) $kelime = mb_substr($kelime, 0, $str, "UTF-8").'..';
            else $kelime = substr($kelime, 0, $str).'.....';
        }
        return $kelime;
    }
}

if(!function_exists('getBadge')){
    function getBadge($id) {
        $perm = User::find($id)->permission;
        switch ($perm){
            default:
                return "Member";
            case 2:
                return "Helper";
            case 3:
                return "Staff";
        }
    }
}

if (!function_exists('isPageActive')) {
    function isPageActive(string $pagename): bool
    {
        return Route::currentRouteName() === $pagename;
    }
}

if(!function_exists('getKW')){
    function getKW()
    {
        return "Watchmiraculous,miraculous,watch,hd,ladybug,catnoir,carapace,karakedi,uğurböceği,hawkmoth,şanslıtılsım,Miraculous Ladybug Fan Theories, Cat Noir Transformation Secrets, Miraculous Ladybug Episode Reviews, Behind the Scenes of Miraculous, Miraculous Ladybug Character Analysis, Top 10 Miraculous Battles, Miraculous Ladybug Cosplay Ideas, The Evolution of Cat Noir, Miraculous Ladybug Fan Art Showcase, Miraculous Ladybug Season Predictions";
    }
}

if(!function_exists('getDescBro')){
    function getDescBro()
    {
        $route = Route::currentRouteName();
        $description = match ($route) {
            'specials' => 'Watch special Miraculous episodes and exclusive Kwami Kingdom content in one place.',
            'credits.show' => 'Explore the characters, voice cast and production credits of Kwami Kingdom.',
            'translation.index' => 'Find Miraculous episode translations and language availability on Kwami Kingdom.',
            'availability.index' => 'Check Miraculous episode availability and watch available content on Kwami Kingdom.',
            'shorts.index' => 'Watch the latest Miraculous shorts, clips and quick moments from Kwami Kingdom.',
            'live' => 'Watch the latest Kwami Kingdom live stream and follow upcoming broadcasts.',
            'profile.edit' => 'Manage your Kwami Kingdom account, profile and viewing preferences.',
            'login' => 'Sign in to Kwami Kingdom to manage your account and continue watching.',
            'register' => 'Create your Kwami Kingdom account and keep track of the episodes you watch.',
            'privacy' => 'Read the Kwami Kingdom privacy policy and learn how your information is handled.',
            'terms' => 'Read the terms and conditions for using Kwami Kingdom.',
            'season.show' => 'Watch Season ' . seoSeasonNumber() . ' episodes and discover the latest Miraculous stories.',
            'watch.normal', 'watch.special' => seoEpisodeDescription(),
            'shorts.show' => seoShortDescription(),
            'home', null => 'Watch Miraculous episodes, specials and shorts in high quality on Kwami Kingdom.',
            default => 'Explore Miraculous episodes, specials and shorts on Kwami Kingdom.',
        };

        return seoLimit($description, 160);
    }
}

if (!function_exists('seoBrand')) {
    function seoBrand(): string
    {
        return trim((string) Cache::remember('seo.site_title', now()->addMinutes(10), function () {
            return DB::table('settings')->where('id', 1)->value('seotitle') ?? 'Kwami Kingdom';
        })) ?: 'Kwami Kingdom';
    }

}

if (!function_exists('forgetPublicContentCaches')) {
    function forgetPublicContentCaches(): void
    {
        Cache::forget('seo.sitemap');
        Cache::forget('view.footer_seasons');
        Cache::forget('view.seasons');
        Cache::forget('home.stats');
        Cache::forget('api.seasons');
        Cache::forget('api.translations');
        Cache::forget('api.home');
        Cache::forget('api.specials');
        Cache::forget('api.schedule');
        Cache::forget('availability.page');
    }

    if (!function_exists('optimizedAsset')) {
        function optimizedAsset(string $path): string
        {
            $extension = pathinfo(parse_url($path, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION);
            $webpPath = $extension === '' ? $path . '.webp' : substr($path, 0, -strlen($extension)) . 'webp';

            return file_exists(public_path($webpPath)) ? asset($webpPath) : asset($path);
        }
    }
}

if (!function_exists('seoLimit')) {
    function seoLimit(string $value, int $limit): string
    {
        $value = trim((string) preg_replace('/\s+/', ' ', strip_tags($value)));
        return \Illuminate\Support\Str::limit($value, $limit, '');
    }
}

if (!function_exists('seoSeasonNumber')) {
    function seoSeasonNumber(): string
    {
        $season = DB::table('seasons')->where('id', request()->route('id'))->first();
        return (string) ($season->seasonorj ?? request()->route('id') ?? '');
    }
}

if (!function_exists('seoSeasonLabel')) {
    function seoSeasonLabel(): string
    {
        return 'Season ' . seoSeasonNumber();
    }
}

if (!function_exists('seoEpisodeContext')) {
    function seoEpisodeContext(): array
    {
        $episode = DB::table('episodes')->where('id', request()->route('episodeid'))->first();
        $season = DB::table('seasons')->where('id', $episode->seasonid ?? 0)->first();
        $name = strip_tags(getEpName($episode->videosource ?? '', $season->seasonorj ?? ''));

        return [$episode, $season, $name];
    }
}

if (!function_exists('seoEpisodeLabel')) {
    function seoEpisodeLabel(): string
    {
        [$episode, $season, $name] = seoEpisodeContext();
        $prefix = ($season->isspecial ?? '') === 'true' ? 'Special' : 'Episode ' . ($episode->episode ?? '');
        return trim($prefix . ($name !== '' ? ': ' . $name : ''));
    }
}

if (!function_exists('seoEpisodeDescription')) {
    function seoEpisodeDescription(): string
    {
        [$episode, $season, $name] = seoEpisodeContext();
        $synopsis = trim(strip_tags((string) ($episode->sypnosis ?? $episode->synopsis ?? '')));
        if ($synopsis !== '') {
            return $synopsis;
        }

        return 'Watch ' . seoEpisodeLabel() . ' from Kwami Kingdom with subtitles and episode details.';
    }
}

if (!function_exists('seoShort')) {
    function seoShort(): ?\App\Models\Short
    {
        $short = request()->route('short');
        return $short instanceof \App\Models\Short
            ? $short
            : \App\Models\Short::find($short);
    }
}

if (!function_exists('seoShortLabel')) {
    function seoShortLabel(): string
    {
        return trim((string) (seoShort()?->title ?: 'Shorts & Clips'));
    }
}

if (!function_exists('seoShortDescription')) {
    function seoShortDescription(): string
    {
        $short = seoShort();
        return trim(strip_tags((string) ($short?->description ?: 'Watch this short clip from Kwami Kingdom.')));
    }
}

if (!function_exists('seoStructuredData')) {
    function seoStructuredData(): array
    {
        $route = Route::currentRouteName();
        $siteUrl = url('/');
        $items = [[
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Home',
            'item' => $siteUrl,
        ]];

        if ($route === 'season.show') {
            $items[] = [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => seoSeasonLabel(),
                'item' => route('season.show', request()->route('id')),
            ];
        } elseif ($route === 'watch.normal' || $route === 'watch.special') {
            [$episode, $season, $name] = seoEpisodeContext();
            $items[] = [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Season ' . ($season->seasonorj ?? ''),
                'item' => route('season.show', $season->id ?? 0),
            ];
            $items[] = [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => seoEpisodeLabel(),
                'item' => url()->current(),
            ];
        } elseif ($route === 'shorts.index' || $route === 'shorts.show') {
            $items[] = [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Shorts & Clips',
                'item' => route('shorts.index'),
            ];
            if ($route === 'shorts.show') {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => seoShortLabel(),
                    'item' => url()->current(),
                ];
            }
        }

        $data = [[
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => seoBrand(),
            'url' => $siteUrl,
            'description' => 'Watch Miraculous episodes, specials and shorts on Kwami Kingdom.',
        ], [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ]];

        if ($route === 'watch.normal' || $route === 'watch.special') {
            [$episode, $season] = seoEpisodeContext();
            $video = [
                '@context' => 'https://schema.org',
                '@type' => 'VideoObject',
                'name' => seoEpisodeLabel(),
                'description' => seoEpisodeDescription(),
                'thumbnailUrl' => [asset(($season->isspecial ?? '') === 'true'
                    ? 'episodes/specials/' . ($episode->episode ?? '') . '.png'
                    : 'episodes/' . ($season->seasonorj ?? '') . ($episode->episode ?? '') . '/'
                        . ($season->seasonorj ?? '') . ($episode->episode ?? '') . '.png')],
                'embedUrl' => url()->current(),
                'isFamilyFriendly' => true,
            ];

            if (!empty($episode->releasedate)) {
                $video['uploadDate'] = \Carbon\Carbon::parse($episode->releasedate)->toAtomString();
            }

            $data[] = $video;
        }

        return $data;
    }
}

if(!function_exists('getWord')){
    function getWord($kelime, $kategori)
    {
        return __('messages.' . $kategori . '.' . $kelime);
    }
}
if (!function_exists('getEpName')) {
    function getEpName($vs, $seasonorj)
    {
        $region = Session::get('locale'); // default dil

        $langPath = public_path('langfile/eplang.json');
        if (!file_exists($langPath)) return "Bilinmeyen Bölüm";

        $json = Cache::remember('episode.names', now()->addHour(), function () use ($langPath) {
            $contents = file_get_contents($langPath);
            return json_decode($contents, true) ?: [];
        });

        if (!isset($json[$region][0]["season-{$seasonorj}"][$vs])) {
            $ep = DB::table('episodes')->where('videosource', $vs)->first();
            return $ep ? $ep->heading : "Bilinmeyen Bölüm";
        } else {
            return $json[$region][0]["season-{$seasonorj}"][$vs];
        }
    }
}

if(!function_exists('getAvatar')){
    function getAvatar($mail, $size = 40){
        $user = \App\Models\User::where('email', $mail)->first();
        if($user){
            if ($user->avatar_api === 'dc' && $user->discord_avatar) {
                return $user->discord_avatar;
            }
            return "https://www.gravatar.com/avatar/" . md5( strtolower( trim( $user->email ) ) );
        } else {
            return "https://gravatar.com/avatar/" . md5( strtolower( trim( $mail ) ) );
        }
    }

}

if(!function_exists('alert')){
    function alert($type, $msg, $redirect = "/", $time = 0){
        if($time != 0){
            echo '<script>    setTimeout(function(){
        window.location.assign("'. $redirect .'");
        },' . $time*1000 .  ');</script>';
        }
        if($type == "danger"){
            return '<div class="alert error" role="alert">
  <div>'.$msg .

                '</div>
</div>';
        } elseif($type == "success") {
            return '<div class="alert success" role="alert">
    <div>'.$msg .

                '</div>
</div>';
        } elseif($type == "warning"){
            return '<div class="alert warning" role="alert">
    <div>'.$msg .

                '</div>
</div>';
        }
        return null;
    }
}
