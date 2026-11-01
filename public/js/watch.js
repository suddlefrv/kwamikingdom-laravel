(function () {
    'use strict';

    function decode(value) {
        if (!value) {
            return '';
        }
        try {
            return decodeURIComponent(escape(window.atob(value)));
        } catch (error) {
            return '';
        }
    }

    function setupShare() {
        window.share = function () {
            var trigger = document.querySelector('[data-watch-config]');
            if (!trigger || typeof window.Swal === 'undefined') {
                return;
            }

            var config = trigger.dataset;
            var shareUrl = config.shareUrl || window.location.href;
            var episodeTitle = config.episodeTitle || document.title;
            var nativeShare = navigator.share
                ? '<button type="button" id="nativeShare" class="kk-share-action" data-share-url="' + shareUrl + '"><i class="fa-solid fa-share-nodes"></i><span>Share from device</span></button>'
                : '';

            window.Swal.fire({
                showCloseButton: true,
                showConfirmButton: false,
                showCancelButton: false,
                backdrop: 'rgba(5, 7, 14, .82)',
                customClass: { popup: 'kk-share-popup' },
                title: '',
                html: '<div class="kk-share-head"><div class="kk-share-kicker"><i class="fa-solid fa-wand-magic-sparkles"></i><span>KWAMI KINGDOM</span></div><h2 class="kk-share-title">Share this episode</h2><p class="kk-share-subtitle">' + episodeTitle + '</p></div><div class="kk-share-body"><label class="kk-share-label" for="shareUrlInput">Episode link</label><div class="kk-share-url"><input id="shareUrlInput" type="text" value="' + shareUrl + '" readonly aria-label="Episode link"><button type="button" class="kk-share-action kk-share-action--primary" id="copyycik" data-share-url="' + shareUrl + '"><i class="fa-regular fa-copy"></i><span>Copy link</span></button></div><div class="kk-share-actions">' + nativeShare + '</div><p class="kk-share-note"><i class="fa-solid fa-shield-halved"></i><span>Share this link with your friends and keep watching together.</span></p></div>'
            });
        };

        document.addEventListener('click', function (event) {
            var shareTrigger = event.target.closest('[data-share-trigger]');
            if (shareTrigger) {
                window.share();
                return;
            }

            var copyButton = event.target.closest('#copyycik');
            if (copyButton) {
                var url = copyButton.dataset.shareUrl || window.location.href;
                navigator.clipboard.writeText(url).then(function () {
                    var original = copyButton.innerHTML;
                    copyButton.classList.add('is-copied');
                    copyButton.innerHTML = '<i class="fa-solid fa-check"></i><span>Copied</span>';
                    window.setTimeout(function () {
                        copyButton.classList.remove('is-copied');
                        copyButton.innerHTML = original;
                    }, 1800);
                }).catch(function () {
                    window.Swal.fire({ icon: 'error', title: 'Copy failed', text: 'The link could not be copied. Please copy it manually.', customClass: { popup: 'kk-share-alert' } });
                });
                return;
            }

            var shareButton = event.target.closest('#nativeShare');
            if (shareButton && navigator.share) {
                navigator.share({ title: document.title, text: document.title, url: shareButton.dataset.shareUrl }).catch(function (error) {
                    if (error.name !== 'AbortError') {
                        console.error('Native share failed:', error);
                    }
                });
            }
        });
    }

    function setupSlider() {
        document.addEventListener('click', function (event) {
            var button = event.target.closest('[data-slider-prev], [data-slider-next]');
            if (!button) {
                return;
            }
            var track = document.querySelector('[data-episode-slider]');
            if (track) {
                track.scrollBy({ left: (button.hasAttribute('data-slider-next') ? 1 : -1) * Math.max(track.clientWidth * .75, 260), behavior: 'smooth' });
            }
        });

        window.setTimeout(function () {
            var track = document.querySelector('[data-episode-slider]');
            var active = track ? track.querySelector('.season-episode-card.is-current') : null;
            if (track && active) {
                track.scrollLeft = Math.max(0, active.offsetLeft - (track.clientWidth - active.offsetWidth) / 2);
            }
        }, 0);
    }

    function parsePlaylistAttributes(line) {
        var attributes = {};
        line.replace(/([A-Z-]+)=(".*?"|[^,]*)/g, function (_, key, value) {
            attributes[key] = value.charAt(0) === '"' && value.charAt(value.length - 1) === '"'
                ? value.slice(1, -1)
                : value;
            return _;
        });
        return attributes;
    }

    var languageMeta = {
        en: ['gb', 'English', 'Original audio'],
        'en-ad': ['gb', 'English', 'Audio description'],
        fr: ['fr', 'Français', 'Audio original'],
        'fr-ad': ['fr', 'Français', 'Audio description'],
        tr: ['tr', 'Türkçe', 'Altyazı'],
        id: ['id', 'Indonesia', 'Altyazı'],
        ms: ['my', 'Melayu', 'Altyazı'],
        'pt-br': ['br', 'Português (Brasil)', 'Altyazı'],
        'zh-cmn': ['cn', '普通话 (Mandarin)', 'Altyazı'],
        'zh-tw': ['tw', '國語 (Taiwanese Mandarin)', 'Altyazı'],
        uk: ['ua', 'Українська', 'Forced subtitles']
    };

    function trackLabel(language, fallback, type) {
        var metadata = languageMeta[(language || '').toLowerCase()] || ['un', fallback || 'Language', type];
        return metadata[1] + ' · ' + (type || metadata[2]);
    }

    function trackDescription(language, type) {
        var metadata = languageMeta[(language || '').toLowerCase()];
        if (type === 'Altyazı') {
            return metadata && metadata[2] === 'Forced subtitles' ? metadata[2] : 'Altyazı';
        }
        return metadata ? metadata[2] : type;
    }

    function decorateAudioTracks(player) {
        var tracks = player.audioTracks();
        for (var index = 0; index < tracks.length; index += 1) {
            var track = tracks[index];
            track.label = trackLabel(track.language, track.label, languageMeta[track.language] ? languageMeta[track.language][2] : 'Audio');
        }
    }

    function setupTrackCenter(player, playerShell) {
        var center = playerShell && playerShell.querySelector('[data-track-center]');
        if (!center) {
            return { refresh: function () {} };
        }

        var trigger = center.querySelector('[data-track-center-trigger]');
        var panel = center.querySelector('[data-track-center-panel]');
        var value = center.querySelector('[data-track-center-value]');
        var close = center.querySelector('[data-track-center-close]');
        var tabs = center.querySelectorAll('[data-track-tab]');
        var lists = center.querySelectorAll('[data-track-list]');
        var activeTab = 'audio';

        player.ready(function () {
            var controlBar = player.controlBar;
            if (controlBar && center.parentNode !== controlBar.el()) {
                controlBar.el().appendChild(center);
            }
        });

        function setOpen(open) {
            center.classList.toggle('is-open', open);
            if (playerShell) {
                playerShell.classList.toggle('has-track-panel', open);
            }
            trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            panel.hidden = !open;
        }

        function setTab(tab) {
            activeTab = tab;
            for (var tabIndex = 0; tabIndex < tabs.length; tabIndex += 1) {
                var tabButton = tabs[tabIndex];
                var isActive = tabButton.dataset.trackTab === tab;
                tabButton.classList.toggle('is-active', isActive);
                tabButton.setAttribute('aria-selected', isActive ? 'true' : 'false');
            }
            for (var listIndex = 0; listIndex < lists.length; listIndex += 1) {
                lists[listIndex].hidden = lists[listIndex].dataset.trackList !== tab;
            }
            render();
        }

        function getAudioTracks() {
            var tracks = player.audioTracks();
            var result = [];
            for (var index = 0; index < tracks.length; index += 1) {
                result.push(tracks[index]);
            }
            return result;
        }

        function getSubtitleTracks() {
            var remoteTracks = player.remoteTextTracks();
            var result = [];
            for (var index = 0; index < remoteTracks.length; index += 1) {
                if (remoteTracks[index].kind === 'subtitles' || remoteTracks[index].kind === 'captions') {
                    result.push(remoteTracks[index]);
                }
            }
            if (result.length) {
                return result;
            }

            var tracks = player.textTracks();
            for (var trackIndex = 0; trackIndex < tracks.length; trackIndex += 1) {
                if (tracks[trackIndex].kind === 'subtitles' || tracks[trackIndex].kind === 'captions') {
                    result.push(tracks[trackIndex]);
                }
            }
            return result;
        }

        function languageDetails(track, type) {
            var language = (track.language || '').toLowerCase();
            var metadata = languageMeta[language];
            return {
                flagCode: metadata ? metadata[0] : 'un',
                title: metadata ? metadata[1] : (track.label || language || 'Language'),
                description: trackDescription(language, type)
            };
        }

        function createOption(details, selected, handler) {
            var option = document.createElement('button');
            option.type = 'button';
            option.className = 'kk-track-center__option' + (selected ? ' is-selected' : '');
            option.setAttribute('role', 'option');
            option.setAttribute('aria-selected', selected ? 'true' : 'false');
            option.addEventListener('click', handler);

            var flag = document.createElement('span');
            flag.className = 'kk-track-center__flag';
            var flagImage = document.createElement('img');
            flagImage.src = 'https://flagcdn.com/32x24/' + details.flagCode + '.png';
            flagImage.alt = '';
            flagImage.loading = 'lazy';
            flagImage.setAttribute('aria-hidden', 'true');
            flag.appendChild(flagImage);
            flag.setAttribute('aria-hidden', 'true');

            var copy = document.createElement('span');
            copy.className = 'kk-track-center__option-copy';
            var title = document.createElement('span');
            title.className = 'kk-track-center__option-title';
            title.textContent = details.title;
            var description = document.createElement('span');
            description.className = 'kk-track-center__option-description';
            description.textContent = details.description;
            copy.appendChild(title);
            copy.appendChild(description);

            var check = document.createElement('span');
            check.className = 'kk-track-center__check';
            check.textContent = '✓';
            check.setAttribute('aria-hidden', 'true');
            option.appendChild(flag);
            option.appendChild(copy);
            option.appendChild(check);
            return option;
        }

        function emptyOption(text) {
            var empty = document.createElement('div');
            empty.className = 'kk-track-center__option';
            empty.setAttribute('aria-disabled', 'true');
            empty.textContent = text;
            return empty;
        }

        function render() {
            var audioList = center.querySelector('[data-track-list="audio"]');
            var subtitleList = center.querySelector('[data-track-list="subtitle"]');
            var audioTracks = getAudioTracks();
            var subtitleTracks = getSubtitleTracks();
            var selectedAudio = audioTracks.find(function (track) { return track.enabled; });
            var selectedSubtitle = subtitleTracks.find(function (track) { return track.mode === 'showing'; });

            audioList.textContent = '';
            if (!audioTracks.length) {
                audioList.appendChild(emptyOption('Ses seçenekleri yükleniyor...'));
            } else {
                audioTracks.forEach(function (track) {
                    var details = languageDetails(track, 'Ses');
                    audioList.appendChild(createOption(details, track === selectedAudio, function () {
                        audioTracks.forEach(function (audioTrack) { audioTrack.enabled = audioTrack === track; });
                        render();
                    }));
                });
            }

            subtitleList.textContent = '';
            subtitleList.appendChild(createOption({
                flagCode: 'un',
                title: 'Kapalı',
                description: 'Altyazı gösterme'
            }, !selectedSubtitle, function () {
                subtitleTracks.forEach(function (subtitleTrack) { subtitleTrack.mode = 'disabled'; });
                render();
            }));
            subtitleTracks.forEach(function (track) {
                var details = languageDetails(track, 'Altyazı');
                subtitleList.appendChild(createOption(details, track === selectedSubtitle, function () {
                    subtitleTracks.forEach(function (subtitleTrack) {
                        subtitleTrack.mode = subtitleTrack === track ? 'showing' : 'disabled';
                    });
                    render();
                }));
            });

            var current = activeTab === 'audio' ? selectedAudio : selectedSubtitle;
            value.textContent = current
                ? languageDetails(current, activeTab === 'audio' ? 'Ses' : 'Altyazı').title
                : (activeTab === 'subtitle' ? 'Kapalı' : 'Ses seçin');
        }

        trigger.addEventListener('click', function () { setOpen(!center.classList.contains('is-open')); });
        close.addEventListener('click', function () { setOpen(false); });
        for (var tabIndex = 0; tabIndex < tabs.length; tabIndex += 1) {
            tabs[tabIndex].addEventListener('click', function () { setTab(this.dataset.trackTab); });
        }
        document.addEventListener('click', function (event) {
            if (!center.contains(event.target)) {
                setOpen(false);
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setOpen(false);
            }
        });
        player.on('texttrackchange', render);
        player.on('loadedmetadata', render);
        setTab(activeTab);
        setOpen(false);
        render();
        return { refresh: render };
    }

    async function setupPlayer() {
        var videoElement = document.getElementById('cokaciktim');
        var playerShell = document.querySelector('.kk-player-shell');
        var config = document.querySelector('[data-watch-config]');
        if (!videoElement || !config || typeof window.videojs !== 'function') {
            return;
        }

        var isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent)
            || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
        var sourceResponse = await fetch(config.dataset.sourceUrl, {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
            cache: 'no-store'
        });
        if (!sourceResponse.ok) {
            throw new Error('Video source could not be loaded.');
        }
        var source = decode((await sourceResponse.json()).payload);
        if (!source) {
            throw new Error('Video source payload is invalid.');
        }
        var poster = videoElement.dataset.poster;
        var useNativeHls = isIOS;
        var playbackSource = source;
        var seasonSourceMatch = source.match(/\/s(6|7)\/([^/]+)\/master\.m3u8$/);
        if (useNativeHls && seasonSourceMatch) {
            playbackSource = seasonSourceMatch[1] === '6'
                ? source.replace(/\/master\.m3u8$/, '/video/variant_1.m3u8')
                : source.replace(/\/master\.m3u8$/, '/video/' + seasonSourceMatch[2] + '.m3u8');
        }
        var useNativeElement = useNativeHls && Boolean(seasonSourceMatch);
        if (useNativeElement) {
            videoElement.className = 'kk-native-video';
            videoElement.controls = true;
            videoElement.preload = 'auto';
            videoElement.playsInline = true;
            videoElement.setAttribute('webkit-playsinline', '');
            videoElement.poster = poster;
            videoElement.src = playbackSource;
            videoElement.load();
            fetch(source, { credentials: 'omit', cache: 'no-store' }).then(function (response) {
                if (!response.ok) {
                    throw new Error('Master playlist subtitles could not be loaded.');
                }
                return response.text();
            }).then(function (playlist) {
                playlist.split(/\r?\n/).filter(function (line) {
                    return line.indexOf('#EXT-X-MEDIA:') === 0 && line.indexOf('TYPE=SUBTITLES') !== -1;
                }).forEach(function (line) {
                    var attributes = parsePlaylistAttributes(line.slice('#EXT-X-MEDIA:'.length));
                    if (!attributes.URI) {
                        return;
                    }
                    var track = document.createElement('track');
                    track.kind = 'subtitles';
                    track.src = new URL(attributes.URI, source).toString();
                    track.srclang = attributes.LANGUAGE || '';
                    track.label = attributes.NAME || attributes.LANGUAGE || 'Subtitle';
                    track.default = attributes.DEFAULT === 'YES';
                    videoElement.appendChild(track);
                });
            }).catch(function (error) {
                console.error('Native playlist subtitle tracks could not be added:', error);
            });
            return;
        }
        var player = window.videojs('cokaciktim', {
            html5: {
                vhs: { overrideNative: !useNativeHls },
                nativeAudioTracks: useNativeHls,
                nativeVideoTracks: useNativeHls,
                nativeTextTracks: useNativeHls
            },
            controlBar: {
                skipButtons: { backward: 10, forward: 10 }
            },
            plugins: { hotkeys: { enableVolumeScroll: false } },
            enableSmoothSeeking: true
        });
        var trackCenter = setupTrackCenter(player, playerShell);

        player.textTracks().addEventListener('addtrack', function (event) {
            var track = event.track;
            if (track && (track.kind === 'subtitles' || track.kind === 'captions')) {
                if (!useNativeHls) {
                    track.mode = 'hidden';
                }
                trackCenter.refresh();
            }
        });

        player.src({
            src: playbackSource,
            type: useNativeHls ? 'application/vnd.apple.mpegurl' : 'application/x-mpegURL',
            withCredentials: false
        });
        player.poster(poster);
        player.controls(true);
        player.preload('auto');
        player.responsive(true);
        player.playsinline(true);
        player.playbackRates([0.25, 0.5, 0.75, 1, 1.25, 1.5, 2]);

        function clearSubtitleTracks() {
            var tracks = player.remoteTextTracks();
            for (var index = tracks.length - 1; index >= 0; index -= 1) {
                if (tracks[index].kind === 'subtitles' || tracks[index].kind === 'captions') {
                    player.removeRemoteTextTrack(tracks[index]);
                }
            }
        }

        function clearNativeSubtitleTracks() {
            var tracks = player.textTracks();
            for (var index = 0; index < tracks.length; index += 1) {
                if (tracks[index].kind === 'subtitles' || tracks[index].kind === 'captions') {
                    tracks[index].mode = 'disabled';
                }
            }
        }

        fetch(source, { credentials: 'omit', cache: 'no-store' }).then(function (response) {
                if (!response.ok) {
                    throw new Error('Master playlist subtitles could not be loaded.');
                }
                return response.text();
            }).then(function (playlist) {
            var subtitleTracks = playlist.split(/\r?\n/).filter(function (line) {
                return line.indexOf('#EXT-X-MEDIA:') === 0 && line.indexOf('TYPE=SUBTITLES') !== -1;
            }).map(function (line) {
                var attributes = parsePlaylistAttributes(line.slice('#EXT-X-MEDIA:'.length));
                return attributes.URI ? {
                    src: new URL(attributes.URI, source).toString(),
                    srclang: attributes.LANGUAGE || '',
                    label: attributes.NAME || attributes.LANGUAGE || 'Subtitle'
                } : null;
            }).filter(Boolean);

            function addSubtitleTracks() {
                clearSubtitleTracks();
                subtitleTracks.forEach(function (track) {
                    var remoteTrack = player.addRemoteTextTrack({
                        kind: 'subtitles',
                        src: track.src,
                        srclang: track.srclang,
                        label: trackLabel(track.srclang, track.label, trackDescription(track.srclang, 'Altyazı')),
                        default: false
                    }, false);
                    if (remoteTrack && remoteTrack.track) {
                        remoteTrack.track.mode = 'disabled';
                    }
                });
                trackCenter.refresh();
            }

            player.one('loadedmetadata', addSubtitleTracks);
            window.setTimeout(addSubtitleTracks, 2000);
            if (player.readyState() >= 1) {
                addSubtitleTracks();
            }
            }).catch(function (error) {
            console.error('Playlist subtitle tracks could not be added:', error);
            });
        player.on('loadedmetadata', function () {
            decorateAudioTracks(player);
            window.setTimeout(function () { decorateAudioTracks(player); }, 500);
        });

        function state(text) {
            var element = playerShell && playerShell.querySelector('.kk-player-state');
            if (element) {
                element.textContent = text;
            }
        }

        player.on('play', function () { if (playerShell) playerShell.classList.add('is-playing'); state('PLAYING NOW'); });
        player.on('pause', function () { if (playerShell) playerShell.classList.remove('is-playing'); state('PAUSED'); });
        player.on('waiting', function () { if (playerShell) playerShell.classList.add('is-buffering'); });
        player.on('playing', function () { if (playerShell) playerShell.classList.remove('is-buffering'); });
        player.on('ended', function () { if (playerShell) playerShell.classList.remove('is-playing'); state('WATCHED'); });

        if (typeof player.mobileUi === 'function') {
            player.mobileUi({ fullscreen: { enterOnRotate: true, exitOnRotate: true, lockOnRotate: true }, touchControls: { seekSeconds: 10, tapTimeout: 300, disableOnEnd: false } });
        }

        if (config && config.dataset.authenticated === '1') {
            var lastSaved = -1;
            player.on('timeupdate', function () {
                var seconds = Math.floor(player.currentTime());
                if (seconds > 0 && seconds % 15 === 0 && seconds !== lastSaved) {
                    lastSaved = seconds;
                    window.jQuery.post(config.dataset.progressUrl, { episode_id: config.dataset.episodeId, seconds: seconds, _token: config.dataset.csrf });
                }
            });
            player.ready(function () {
                var resume = parseInt(config.dataset.resume || '0', 10);
                if (resume > 0) player.currentTime(resume);
            });
        }
    }

    function setupDownload() {
        document.addEventListener('click', async function (event) {
            var button = event.target.closest('.downloadbutton');
            if (!button) {
                return;
            }

            var label = button.querySelector('.downloadbutton__label');
            var config = document.querySelector('[data-watch-config]');
            var originalLabel = label ? label.textContent : 'Download';
            if (!label || !config) {
                return;
            }

            button.disabled = true;
            button.classList.add('is-loading');
            label.textContent = 'Preparing...';

            try {
                var response = await fetch(button.dataset.downloadUrl, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin'
                });
                if (response.status === 401 || response.url.indexOf('/login') !== -1) {
                    window.location.href = '/login';
                    return;
                }
                if (!response.ok) throw new Error('Download source could not be loaded.');

                var source = decode((await response.json()).payload);
                if (!source) throw new Error('Download source payload is invalid.');
                var playlistResponse = await fetch(source);
                if (!playlistResponse.ok) throw new Error('HLS playlist could not be loaded.');

                var playlistUrl = playlistResponse.url;
                var lines = (await playlistResponse.text()).split(/\r?\n/).map(function (line) { return line.trim(); }).filter(Boolean);
                if (lines.some(function (line) { return line.indexOf('#EXT-X-KEY:') === 0 && line.indexOf('METHOD=NONE') === -1; })) {
                    throw new Error('Encrypted HLS streams cannot be downloaded in the browser.');
                }

                var variantIndex = lines.findIndex(function (line) { return line.indexOf('#EXT-X-STREAM-INF:') === 0; });
                if (variantIndex !== -1) {
                    var variantResponse = await fetch(new URL(lines[variantIndex + 1], playlistUrl));
                    if (!variantResponse.ok) throw new Error('HLS variant could not be loaded.');
                    playlistUrl = variantResponse.url;
                    lines = (await variantResponse.text()).split(/\r?\n/).map(function (line) { return line.trim(); }).filter(Boolean);
                }

                var initializationUrl = null;
                var segmentUrls = [];
                lines.forEach(function (line) {
                    if (line.indexOf('#EXT-X-MAP:') === 0) {
                        var match = line.match(/URI="([^"]+)"/);
                        initializationUrl = match ? new URL(match[1], playlistUrl) : null;
                    } else if (line.charAt(0) !== '#') {
                        segmentUrls.push(new URL(line, playlistUrl));
                    }
                });
                if (!segmentUrls.length) throw new Error('No downloadable HLS segments were found.');

                var parts = initializationUrl ? [await (await fetch(initializationUrl)).arrayBuffer()] : [];
                for (var index = 0; index < segmentUrls.length; index += 1) {
                    var segmentResponse = await fetch(segmentUrls[index]);
                    if (!segmentResponse.ok) throw new Error('An HLS segment could not be loaded.');
                    parts.push(await segmentResponse.arrayBuffer());
                    label.textContent = 'Downloading ' + Math.round(((index + 1) / segmentUrls.length) * 100) + '%';
                }

                var link = document.createElement('a');
                link.href = URL.createObjectURL(new Blob(parts, { type: 'video/mp2t' }));
                link.download = 'kwami-episode-' + config.dataset.episodeId + '.ts';
                link.click();
                URL.revokeObjectURL(link.href);
            } catch (error) {
                if (typeof window.Swal !== 'undefined') {
                    window.Swal.fire({ icon: 'error', title: 'Download failed', text: error.message });
                }
            } finally {
                button.disabled = false;
                button.classList.remove('is-loading');
                label.textContent = originalLabel;
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        setupShare();
        setupSlider();
        setupPlayer().catch(function (error) {
            var stateElement = document.querySelector('.kk-player-state');
            if (stateElement) {
                stateElement.textContent = 'UNAVAILABLE';
            }
            console.error('Video player source could not be initialized:', error);
        });
        setupDownload();
    });
}());
