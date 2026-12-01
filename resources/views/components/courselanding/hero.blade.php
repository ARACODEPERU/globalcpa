@props(['landing'])

{{-- Hero Section --}}
<style>
    .lnd-hero {
        position: relative;
        overflow: hidden;
        background: #e30613;
        padding: 30px 45px 34px;
    }

    /* Retícula de líneas finas sobre el rojo */
    .lnd-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(to right, rgba(0, 0, 0, 0.07) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(0, 0, 0, 0.07) 1px, transparent 1px);
        background-size: 60px 60px;
        pointer-events: none;
    }

    .lnd-hero .row {
        position: relative;
        z-index: 1;
    }

    .lnd-hero-top {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .lnd-hero-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 14px;
        border-radius: 50px;
        background: rgba(255, 255, 255, 0.92);
        color: #1d1d1b;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        line-height: 1.2;
    }

    .lnd-hero-stars {
        display: inline-flex;
        gap: 3px;
        color: #ffffff;
        font-size: 10px;
    }

    .lnd-hero-title {
        color: #ffffff;
        font-size: clamp(1.65rem, 3.2vw, 2.6rem);
        font-weight: 800;
        line-height: 1.12;
        letter-spacing: -0.3px;
        text-transform: uppercase;
        margin: 0 0 22px;
        max-width: 660px;
    }

    .lnd-hero-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        color: #ffffff;
        font-size: 12.5px;
        line-height: 1.5;
    }

    .lnd-hero-meta i {
        font-size: 11px;
        margin-right: 5px;
    }

    .lnd-hero-meta .lnd-hero-meta-sep {
        color: rgba(255, 255, 255, 0.55);
        margin: 0 2px;
    }

    .lnd-hero-media {
        border-radius: 8px;
        overflow: hidden;
    }

    .lnd-hero-media img {
        display: block;
        width: 100%;
        aspect-ratio: 16 / 9;
        object-fit: cover;
        object-position: center;
    }

    @media (max-width: 991.98px) {
        .lnd-hero-media {
            margin-top: 22px;
        }
    }

    @media (max-width: 767.98px) {
        .lnd-hero {
            padding: 24px 20px 28px;
        }
    }
</style>

<div class="container-fluid px-0 mt-4">
    <div class="lnd-hero mb-4" data-aos="fade-in">
        <div class="row align-items-center g-4">

            <div class="col-lg-7">

                <div class="lnd-hero-top">
                    <span class="lnd-hero-badge">
                        {{ $landing->course->category->description ?? 'Categoría' }}
                    </span>

                    <span class="lnd-hero-stars" aria-hidden="true">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </span>
                </div>

                <h1 class="lnd-hero-title">
                    {{ $landing->course->description ?? 'Curso' }}
                </h1>

                @php
                    $startDate = $landing->banner_start_date
                        ? \Carbon\Carbon::parse($landing->banner_start_date)
                        : now();

                    $endDate = $landing->banner_end_date
                        ? \Carbon\Carbon::parse($landing->banner_end_date)
                        : now()->addMonths(1);

                    $totalDays = $startDate->diffInDays($endDate) + 1;

                    if ($totalDays < 30) {
                        $daysRounded = ceil($totalDays);
                        $duration = $daysRounded . ' día(s)';
                    } elseif ($totalDays < 365) {
                        $totalMonths = $startDate->diffInMonths($endDate);
                        $monthsRounded = ceil($totalMonths);
                        $duration = $monthsRounded . ' mes(es)';
                    } else {
                        $totalYears = floor($totalDays / 365);
                        $remainingMonths = floor(($totalDays % 365) / 30);

                        if ($remainingMonths > 0) {
                            $duration = $totalYears . ' año(s) ' . $remainingMonths . ' mes(es)';
                        } else {
                            $duration = $totalYears . ' año(s)';
                        }
                    }
                @endphp

                <div class="lnd-hero-meta">

                    <span>
                        <i class="fa-solid fa-clock"></i>
                        Inicio: {{ $startDate->locale('es')->isoFormat('D [de] MMMM') }}
                    </span>

                    <span class="lnd-hero-meta-sep">|</span>

                    <span>
                        Duración: {{ $duration }}
                    </span>

                    <span class="lnd-hero-meta-sep">|</span>

                    <span>
                        Modalidad: {{ $landing->course->modality->description ?? 'Modalidad' }}
                    </span>

                    <span class="lnd-hero-meta-sep">|</span>

                    <span>
                        <i class="fa-solid fa-earth-americas"></i>
                        {{ [
                            'es' => 'Español',
                            'en' => 'Inglés',
                            'zh' => 'Mandarín',
                        ][$landing->banner_language] ?? $landing->banner_language }}
                    </span>

                </div>

            </div>

            <div class="col-lg-5">

                @if (filled($landing->banner_video_link ?? null))

                    <div class="lnd-hero-media w-100" data-hero-video>
                        <div class="ratio ratio-16x9">
                            {!! \App\Support\LazyContent::process(
                                \App\Support\VideoEmbed::prepare(
                                    $landing->banner_video_link,
                                    $landing->course->description ?? 'Video del curso',
                                    request()->getSchemeAndHttpHost(),
                                ),
                            ) !!}
                        </div>
                    </div>

                    <script>
                        (function() {
                            var audioDelay = 2000;

                            function startHeroVideo(box) {
                                if (box.dataset.heroVideoStarted === '1') {
                                    return;
                                }

                                box.dataset.heroVideoStarted = '1';

                                var video = box.querySelector('video');
                                var iframe = box.querySelector('iframe');
                                var src = iframe ? (iframe.getAttribute('src') || '') : '';
                                var isYouTube = /youtube(-nocookie)?\.com\/embed\//i.test(src);
                                var isVimeo = /player\.vimeo\.com\/video\//i.test(src);

                                window.setTimeout(function() {
                                    if (video) {
                                        var playback = video.play();

                                        if (playback && playback.catch) {
                                            playback.catch(function() {});
                                        }

                                        video.muted = false;
                                    }

                                    if (!iframe || (!isYouTube && !isVimeo)) {
                                        return;
                                    }

                                    var post = function(message) {
                                        try {
                                            iframe.contentWindow.postMessage(message, '*');
                                        } catch (error) {}
                                    };

                                    if (isYouTube) {
                                        post(JSON.stringify({
                                            event: 'command',
                                            func: 'playVideo',
                                            args: []
                                        }));
                                        post(JSON.stringify({
                                            event: 'command',
                                            func: 'unMute',
                                            args: []
                                        }));
                                    } else {
                                        post({
                                            method: 'play'
                                        });
                                        post({
                                            method: 'setMuted',
                                            value: false
                                        });
                                    }
                                }, audioDelay);
                            }

                            function initHeroVideos() {
                                document.querySelectorAll('[data-hero-video]').forEach(function(box) {
                                    var video = box.querySelector('video');
                                    var iframe = box.querySelector('iframe');

                                    if (video) {
                                        video.muted = true;
                                        video.setAttribute('muted', '');
                                        video.setAttribute('playsinline', '');
                                    }

                                    if (iframe) {
                                        iframe.addEventListener('load', function() {
                                            startHeroVideo(box);
                                        });
                                    }

                                    // Respaldo por si el iframe ya habia terminado de cargar.
                                    window.setTimeout(function() {
                                        startHeroVideo(box);
                                    }, 3000);
                                });
                            }

                            if (document.readyState === 'loading') {
                                document.addEventListener('DOMContentLoaded', initHeroVideos);
                            } else {
                                initHeroVideos();
                            }
                        })();
                    </script>
                @else
                    <div class="lnd-hero-media">
                        <img fetchpriority="high" src="{{ asset('storage/' . $landing->course->image) }}"
                            alt="{{ $landing->course->description ?? 'Curso' }}" loading="lazy" decoding="async">
                    </div>
                @endif

            </div>

        </div>
    </div>
</div>
