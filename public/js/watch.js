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

    function parseVttTime(value) {
        var parts = value.trim().split(':');
        var seconds = 0;
        for (var index = 0; index < parts.length; index += 1) {
            seconds = seconds * 60 + parseFloat(parts[index]);
        }
        return seconds;
    }

    function parseVttCues(content) {
        var blocks = content.replace(/^\uFEFF/, '').replace(/\r\n?/g, '\n').split(/\n{2,}/);
        var cues = [];
        blocks.forEach(function (block) {
            var lines = block.split('\n');
            var timingIndex = lines.findIndex(function (line) { return line.indexOf('-->') !== -1; });
            if (timingIndex === -1) {
                return;
            }
            var timing = lines[timingIndex].split('-->');
            var start = parseVttTime(timing[0]);
            var end = parseVttTime(timing[1].split(/\s+/)[0]);
            var text = lines.slice(timingIndex + 1).join('\n').trim();
            if (text && Number.isFinite(start) && Number.isFinite(end)) {
                cues.push({ start: start, end: end, text: text.replace(/<[^>]+>/g, '') });
            }
        });
        return cues;
    }

    async function setupPlayer() {
        var videoElement = document.getElementById('cokaciktim');
        var playerShell = document.querySelector('.kk-player-shell');
        var config = document.querySelector('[data-watch-config]');
        if (!videoElement || !config || typeof window.videojs !== 'function') {
            return;
        }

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
        var player = window.videojs('cokaciktim', {
            html5: {
                vhs: { overrideNative: true },
                nativeAudioTracks: false,
                nativeVideoTracks: false,
                nativeTextTracks: false
            },
            controlBar: {
                skipButtons: { backward: 10, forward: 10 }
            },
            plugins: { hotkeys: { enableVolumeScroll: false } },
            enableSmoothSeeking: true
        });

        var runtimeSubtitle = document.createElement('div');
        runtimeSubtitle.className = 'kk-runtime-subtitle';
        runtimeSubtitle.hidden = true;
        player.el().appendChild(runtimeSubtitle);
        var runtimeTracks = [];
        var selectedRuntimeTrack = null;

        async function loadRuntimeSubtitles() {
            var response = await fetch(source, { credentials: 'omit', cache: 'no-store' });
            if (!response.ok) {
                throw new Error('Master playlist subtitles could not be loaded.');
            }
            var lines = (await response.text()).split(/\r?\n/);
            runtimeTracks = lines.filter(function (line) {
                return line.indexOf('#EXT-X-MEDIA:') === 0 && line.indexOf('TYPE=SUBTITLES') !== -1;
            }).map(function (line) {
                var attributes = parsePlaylistAttributes(line.slice('#EXT-X-MEDIA:'.length));
                return {
                    label: attributes.NAME || attributes.LANGUAGE || 'Subtitle',
                    language: attributes.LANGUAGE || '',
                    url: attributes.URI ? new URL(attributes.URI, source).toString() : '',
                    cues: null
                };
            }).filter(function (track) { return track.url; });
            debugSubtitles('Runtime subtitle tracks discovered', runtimeTracks.map(function (track) {
                return { label: track.label, language: track.language, url: track.url };
            }));
        }

        async function loadRuntimeTrack(track) {
            if (track.cues) {
                return;
            }
            var response = await fetch(track.url, { credentials: 'omit', cache: 'no-store' });
            if (!response.ok) {
                throw new Error('Runtime subtitle file could not be loaded.');
            }
            track.cues = parseVttCues(await response.text());
            debugSubtitles('Runtime subtitle file parsed', { label: track.label, cues: track.cues.length });
        }

        function renderRuntimeSubtitle() {
            if (!selectedRuntimeTrack || !selectedRuntimeTrack.cues) {
                runtimeSubtitle.hidden = true;
                return;
            }
            var time = player.currentTime();
            var active = selectedRuntimeTrack.cues.filter(function (cue) {
                return time >= cue.start && time < cue.end;
            });
            runtimeSubtitle.textContent = active.map(function (cue) { return cue.text; }).join('\n');
            runtimeSubtitle.hidden = active.length === 0;
        }

        loadRuntimeSubtitles().catch(function (error) {
            debugSubtitles('Runtime subtitle discovery failed', error.message);
        });

        function subtitleTrackInfo(track) {
            return {
                kind: track.kind,
                label: track.label,
                language: track.language,
                mode: track.mode,
                readyState: track.readyState,
                cues: track.cues ? track.cues.length : 0,
                activeCues: track.activeCues ? track.activeCues.length : 0,
                src: track.src || ''
            };
        }

        function debugSubtitles(message, details) {
            if (window.console && typeof window.console.log === 'function') {
                window.console.log('[KWAMI SUBTITLE DEBUG] ' + message, details || '');
            }
        }

        function debugAllSubtitleTracks(message) {
            var tracks = player.textTracks();
            var details = [];
            for (var index = 0; index < tracks.length; index += 1) {
                if (tracks[index].kind === 'subtitles' || tracks[index].kind === 'captions') {
                    details.push(subtitleTrackInfo(tracks[index]));
                }
            }
            debugSubtitles(message, details);
        }

        function refreshSubtitleDisplay() {
            var display = player.getChild('TextTrackDisplay');
            if (display && typeof display.updateDisplay === 'function') {
                display.updateDisplay();
            }
        }

        window.kkSubtitleDebug = {
            player: player,
            tracks: function () {
                debugAllSubtitleTracks('Manual track snapshot');
            }
        };
        debugSubtitles('Player initialized', { source: source, nativeTextTracks: false });

        function hideInitialHlsSubtitles() {
            var tracks = player.textTracks();
            for (var index = 0; index < tracks.length; index += 1) {
                if (tracks[index].kind === 'subtitles' || tracks[index].kind === 'captions') {
                    debugSubtitles('Hiding initial track', subtitleTrackInfo(tracks[index]));
                    tracks[index].mode = 'showing';
                    (function (track) {
                        window.setTimeout(function () {
                            if (track.mode === 'showing') {
                                track.mode = 'hidden';
                                debugSubtitles('Track hidden after cue preload', subtitleTrackInfo(track));
                            }
                        }, 250);
                    }(tracks[index]));
                }
            }
            debugAllSubtitleTracks('After initial subtitle hide');
        }

        player.textTracks().addEventListener('addtrack', function (event) {
            var track = event.track;
            if (track && (track.kind === 'subtitles' || track.kind === 'captions')) {
                debugSubtitles('Track added by VHS', subtitleTrackInfo(track));
                track.addEventListener('load', function () {
                    debugSubtitles('Track load event', subtitleTrackInfo(track));
                });
                track.addEventListener('cuechange', function () {
                    debugSubtitles('Track cuechange event', subtitleTrackInfo(track));
                    refreshSubtitleDisplay();
                });
                track.mode = 'showing';
                (function (addedTrack) {
                    window.setTimeout(function () {
                        if (addedTrack.mode === 'showing') {
                            addedTrack.mode = 'hidden';
                            debugSubtitles('Track hidden after cue preload', subtitleTrackInfo(addedTrack));
                        }
                    }, 250);
                }(track));
                debugSubtitles('Track showing for cue preload', subtitleTrackInfo(track));
            }
        });
        player.textTracks().addEventListener('change', function () {
            debugAllSubtitleTracks('Text track selection changed');
            var tracks = player.textTracks();
            for (var index = 0; index < tracks.length; index += 1) {
                if ((tracks[index].kind === 'subtitles' || tracks[index].kind === 'captions') && tracks[index].mode === 'showing') {
                    selectedRuntimeTrack = runtimeTracks.find(function (runtimeTrack) {
                        return runtimeTrack.language === tracks[index].language || runtimeTrack.label === tracks[index].label;
                    }) || null;
                    if (selectedRuntimeTrack) {
                        loadRuntimeTrack(selectedRuntimeTrack).then(renderRuntimeSubtitle).catch(function (error) {
                            debugSubtitles('Runtime subtitle load failed', error.message);
                        });
                    }
                    break;
                }
            }
            if (!selectedRuntimeTrack) {
                runtimeSubtitle.hidden = true;
            }
        });
        player.one('loadedmetadata', hideInitialHlsSubtitles);
        player.on('loadedmetadata', function () {
            debugAllSubtitleTracks('Video.js loadedmetadata');
        });
        player.on('loadeddata', function () {
            debugAllSubtitleTracks('Video.js loadeddata');
        });
        player.on('canplay', function () {
            debugAllSubtitleTracks('Video.js canplay');
        });
        player.on('error', function () {
            debugSubtitles('Video.js error', player.error());
        });
        player.on('timeupdate', refreshSubtitleDisplay);
        player.on('timeupdate', renderRuntimeSubtitle);
        window.setInterval(function () {
            var display = player.el().querySelector('.vjs-text-track-display');
            var activeCueText = [];
            var tracks = player.textTracks();
            for (var index = 0; index < tracks.length; index += 1) {
                if (tracks[index].activeCues) {
                    for (var cueIndex = 0; cueIndex < tracks[index].activeCues.length; cueIndex += 1) {
                        activeCueText.push(tracks[index].activeCues[cueIndex].text);
                    }
                }
            }
            debugSubtitles('Periodic render snapshot', {
                tracks: tracks.length,
                currentTime: player.currentTime(),
                activeCueText: activeCueText,
                displayText: display ? display.textContent.trim() : '',
                displayVisible: display ? window.getComputedStyle(display).display : 'missing',
                displayOpacity: display ? window.getComputedStyle(display).opacity : 'missing'
            });
        }, 5000);

        player.src({ src: source, type: 'application/x-mpegURL', withCredentials: false });
        player.poster(poster);
        player.controls(true);
        player.preload('auto');
        player.responsive(true);
        player.playsinline(true);
        player.playbackRates([0.25, 0.5, 0.75, 1, 1.25, 1.5, 2]);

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
