{{-- Welcome / Splash loading screen — homepage --}}
@php
    $splash_logo = get_setting('header_logo');
    $splash_logo_url = $splash_logo != null ? uploaded_asset($splash_logo) : static_asset('assets/img/logo.png');
    $splash_site_name = get_setting('website_name') ?: env('APP_NAME', 'Vibes');
@endphp

<div id="vibes-splash" class="vibes-splash" role="status" aria-live="polite" aria-label="{{ translate('Loading') }}">
    <div class="vibes-splash__inner">
        <img src="{{ $splash_logo_url }}" alt="{{ $splash_site_name }}" class="vibes-splash__logo"
            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/logo.png') }}';">
        <div class="vibes-splash__dots">
            <span></span><span></span><span></span>
        </div>
    </div>
</div>

<style>
    .vibes-splash {
        position: fixed;
        inset: 0;
        z-index: 100000;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #000000;
        opacity: 1;
        will-change: opacity;
        transition: opacity .5s cubic-bezier(.4, 0, .2, 1), visibility .5s cubic-bezier(.4, 0, .2, 1);
    }
    .vibes-splash.is-hiding {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }
    .vibes-splash__inner {
        text-align: center;
        padding: 24px;
        will-change: transform, opacity, filter;
        transition: transform .5s cubic-bezier(.4, 0, .2, 1), opacity .4s ease, filter .5s ease;
    }
    /* Content gently lifts, scales up and softens as the splash dissolves */
    .vibes-splash.is-hiding .vibes-splash__inner {
        transform: scale(1.08) translateY(-6px);
        opacity: 0;
        filter: blur(6px);
    }
    .vibes-splash__logo {
        display: block;
        margin: 0 auto 40px;
        width: auto;
        height: auto;
        max-width: min(420px, 80vw);
        max-height: 40vh;
        /* The brand logo is dark artwork on transparency — force it white for the black splash. */
        filter: brightness(0) invert(1);
        animation: vibesLogoIn .6s cubic-bezier(.22,1,.36,1) both;
    }
    .vibes-splash__dots {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }
    .vibes-splash__dots span {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #ffffff;
        opacity: .35;
        animation: vibesDot 1.2s ease-in-out infinite;
    }
    .vibes-splash__dots span:nth-child(2) { animation-delay: .2s; }
    .vibes-splash__dots span:nth-child(3) { animation-delay: .4s; }

    @keyframes vibesDot {
        0%, 100% { opacity: .25; transform: scale(.85); }
        40%      { opacity: 1;   transform: scale(1.15); }
    }
    @keyframes vibesLogoIn {
        0%   { opacity: 0; transform: scale(.8); }
        100% { opacity: 1; transform: scale(1); }
    }

    body.vibes-splash-lock { overflow: hidden; }

    /* Homepage gently animates in as the splash dissolves */
    .vibes-page-reveal {
        animation: vibesPageReveal 1.2s cubic-bezier(.22, 1, .36, 1) both;
    }
    @keyframes vibesPageReveal {
        0%   { opacity: 0; transform: translateY(28px) scale(.99); }
        100% { opacity: 1; transform: none; }
    }
</style>

<script>
    (function () {
        var splash = document.getElementById('vibes-splash');
        if (!splash) return;

        // Show only once per browser session.
        try {
            if (sessionStorage.getItem('vibesSplashShown') === '1') {
                splash.parentNode && splash.parentNode.removeChild(splash);
                return;
            }
            sessionStorage.setItem('vibesSplashShown', '1');
        } catch (e) { /* sessionStorage unavailable — just show it */ }

        document.body.classList.add('vibes-splash-lock');

        var hidden = false;
        function hideSplash() {
            if (hidden) return;
            hidden = true;
            splash.classList.add('is-hiding');
            document.body.classList.remove('vibes-splash-lock');
            // Reveal the homepage with a soft entrance as the splash dissolves.
            var wrapper = document.querySelector('.aiz-main-wrapper');
            if (wrapper) {
                wrapper.classList.add('vibes-page-reveal');
                wrapper.addEventListener('animationend', function () {
                    wrapper.classList.remove('vibes-page-reveal');
                }, { once: true });
            }
            setTimeout(function () {
                splash.parentNode && splash.parentNode.removeChild(splash);
            }, 550);
        }

        var MIN_VISIBLE = 900;
        var start = Date.now();
        function scheduleHide() {
            var elapsed = Date.now() - start;
            setTimeout(hideSplash, Math.max(0, MIN_VISIBLE - elapsed));
        }
        if (document.readyState === 'complete') {
            scheduleHide();
        } else {
            window.addEventListener('load', scheduleHide);
        }
        setTimeout(hideSplash, 3500);
    })();
</script>
