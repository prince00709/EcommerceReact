@extends('frontend.layouts.app')

@section('content')
    <style>
        /* Global Mobile Carousel Arrow Enhancement */
        @media (max-width: 767px) {
            .aiz-carousel .slick-arrow {
                position: absolute !important;
                top: 50% !important;
                transform: translateY(-50%) !important;
                background-color: rgba(0, 0, 0, 0.75) !important;
                opacity: 1 !important;
                width: 44px !important;
                height: 44px !important;
                border-radius: 50% !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                z-index: 5 !important;
                transition: background-color 0.3s ease !important;
            }
            
            .aiz-carousel .slick-arrow i {
                font-size: 22px !important;
                font-weight: bold !important;
                color: #fff !important;
                filter: drop-shadow(0 2px 4px rgba(0,0,0,0.4));
            }
            
            .aiz-carousel .slick-arrow:hover {
                background-color: rgba(0, 0, 0, 0.95) !important;
                transform: translateY(-50%) scale(1.1) !important;
            }
            
            .aiz-carousel .slick-arrow:active {
                transform: translateY(-50%) scale(0.95) !important;
            }
        }

                    /* Cinematic reveal effect for hero image */
                    .hero-carousel-reveal {
                        position: absolute;
                        inset: 0;
                        width: 100%;
                        height: 100%;
                        z-index: 10;
                        pointer-events: none;
                        overflow: hidden;
                    }
                    .hero-carousel-reveal-veil {
                        position: absolute;
                        inset: 0;
                        background: linear-gradient(90deg, #0b0b0b 0%, #1b1b1b 50%, #0b0b0b 100%);
                        transform-origin: left center;
                        animation: cinematicVeil 0.9s cubic-bezier(0.65, 0, 0.35, 1) forwards;
                    }
                    .hero-carousel-reveal-streak {
                        position: absolute;
                        top: 0;
                        bottom: 0;
                        width: 35%;
                        background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.45) 50%, transparent 100%);
                        mix-blend-mode: screen;
                        opacity: 0;
                        transform: translateX(-40%);
                        animation: cinematicStreak 0.9s cubic-bezier(0.65, 0, 0.35, 1) forwards;
                    }
                    .hero-carousel-image {
                        transition: filter 0.6s ease;
                        will-change: filter;
                    }
                    .hero-carousel-image.reveal-settle {
                        filter: blur(7px) saturate(1.05) brightness(1.02);
                    }
                    @keyframes cinematicVeil {
                        0% {
                            transform: scaleX(1);
                            opacity: 1;
                        }
                        100% {
                            transform: scaleX(0);
                            opacity: 0;
                        }
                    }
                    @keyframes cinematicStreak {
                        0% {
                            opacity: 0;
                            transform: translateX(-40%);
                        }
                        30% {
                            opacity: 0.9;
                        }
                        100% {
                            opacity: 0;
                            transform: translateX(120%);
                        }
                    }
          #section_featured .slick-slider .slick-list{
            background: #fff;
        }
        #section_featured .slick-slider .slick-list .slick-slide {
            margin-bottom: -5px;
        }
        @media (max-width: 575px){
            #section_featured .slick-slider .slick-list .slick-slide {
                margin-bottom: -4px;
            }
        }
        
        /* Flash Deal Products Mobile Fix */
        @media (max-width: 767px) {
            #flash_deal .carousel-box {
                flex: 0 0 50% !important;
            }
            
            #flash_deal .carousel-box.px-2 {
                padding-left: 8px !important;
                padding-right: 8px !important;
            }
        }
        
        /* Flash Sale Badge Animation */
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.2);
                opacity: 0.8;
            }
        }
        
        @keyframes shine {
            0% {
                left: -100%;
            }
            100% {
                left: 100%;
            }
        }
        
        @keyframes titlePulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.05);
                opacity: 0.9;
            }
        }
        
        @keyframes titleFade {
            0% {
                opacity: 0;
                transform: translateY(-10px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .featured-categories-title {
            animation: titleFade 0.5s ease-out;
            display: inline-block;
        }
        
        .flash-sale-badge {
            position: relative;
            overflow: hidden;
        }

        /* Mobile Header Layout for Flash Deals */
        @media (max-width: 767px) {
            .flash-deal-badge-mobile {
                width: 100% !important;
                text-align: center !important;
            }
            
            .flash-deal-title-mobile {
                width: 100% !important;
                position: static !important;
                transform: none !important;
                margin-bottom: 1rem !important;
            }
            
            .flash-deal-buttons-mobile {
                width: 100% !important;
                justify-content: center !important;
            }
            
            #flash_deal .ascolour-press-hero > div {
                flex-direction: column !important;
                align-items: center !important;
            }
            
            #flash_deal .ascolour-press-hero > div > div {
                text-align: center !important;
            }
            
            .flash-sale-badge {
                padding: 8px 16px !important;
            }
            .flash-sale-badge span {
                font-size: 12px !important;
            }
            .flash-sale-badge i {
                font-size: 16px !important;
            }
            .flash-deal-title {
                font-size: 18px !important;
            }
        }
        
        @media (min-width: 768px) {
            .flash-deal-badge-mobile {
                width: auto !important;
                text-align: left !important;
            }
            
            .flash-deal-title-mobile {
                position: absolute !important;
                left: 50% !important;
                transform: translateX(-50%) !important;
                width: auto !important;
            }
            
            .flash-deal-buttons-mobile {
                width: auto !important;
                justify-content: flex-end !important;
                margin-left: auto !important;
            }
        }
        
        @media (max-width: 991px) and (min-width: 768px) {
            .flash-deal-title {
                font-size: 20px !important;
                letter-spacing: 1px !important;
                white-space: normal !important;
            }
        }
        
        .ascolour-hero-section {
            position: relative;
            margin-bottom: 2rem;
        }
        .ascolour-hero-banner {
            display: flex;
            min-height: 460px;
            /* border-radius: clamp(16px, 3vw, 26px); */
            overflow: hidden;
            background: linear-gradient(135deg, #fdfbf7 0%, #f0ece6 100%);
            gap: 1px;
            isolation: isolate;
            border: 1px solid #e5dfd4;
        }
        .ascolour-hero-card {
            flex: 1 1 50%;
            position: relative;
            display: flex;
            align-items: flex-end;
            padding: clamp(2.5rem, 4vw, 4rem);
            color: #fefefe;
            text-decoration: none;
            transition: transform .25s ease, filter .25s ease;
            overflow: hidden;
            isolation: isolate;
        }
        .ascolour-hero-card-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            z-index: -1;
        }
        .ascolour-hero-card::before{
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(145deg, rgba(4,4,4,.15) 0%, rgba(4,4,4,.78) 90%);
            transition: opacity .4s ease;
            z-index: 0;
        }
        .ascolour-hero-card:hover{
            transform: translateY(-8px) scale(1.01);
        }
        .ascolour-hero-card:hover::before{
            opacity: .95;
        }
        .ascolour-hero-card-content{
            position: relative;
            z-index: 1;
            max-width: 360px;
            max-height: 140px;
        }
        
        @media (max-width: 767px) {
            .ascolour-hero-card-content {
                max-height: none !important;
            }
            
            .ascolour-hero-cta {
                opacity: 1 !important;
                transform: translateY(0) !important;
                filter: blur(0) !important;
                pointer-events: auto !important;
            }
        }
        
        /* Fade Up Animation */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .ascolour-hero-pill,
        .ascolour-hero-meta,
        .ascolour-hero-copy {
            animation: fadeUp 0.8s ease-out forwards;
            opacity: 0;
        }
        
        .ascolour-hero-pill {
            animation-delay: 0.1s;
        }
        
        .ascolour-hero-meta {
            animation-delay: 0.3s;
        }
        
        .ascolour-hero-copy {
            animation-delay: 0.5s;
        }
        .ascolour-hero-eyebrow{
            text-transform: uppercase;
            letter-spacing: .35rem;
            font-size: .8rem;
            font-weight: 600;
            display: block;
            margin-bottom: 1rem;
            opacity: .75;
        }
        .ascolour-hero-pill{
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .35rem .9rem;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,.35);
            background: rgba(6,6,6,.25);
            font-size: 1rem;
            letter-spacing: .18rem;
            text-transform: uppercase;
            margin-bottom: 1.25rem;
        }
        .ascolour-hero-heading{
            font-size: clamp(1.85rem, 1.4vw, 3rem);
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: .75rem;
            letter-spacing: .04em;
            text-transform: capitalize;
            text-shadow: 0 12px 36px rgba(0,0,0,.5);
            transition: transform .2s ease, color .2s ease;
        }
        .ascolour-hero-card:hover .ascolour-hero-heading{
            transform: translateY(-4px);
            color: #ffffff;
        }
        .ascolour-hero-meta{
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 1.25rem;
            font-size: .85rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            opacity: .8;
        }
        .ascolour-hero-meta span{
            display: inline-flex;
            align-items: center;
            gap: .35rem;
        }
        .ascolour-hero-meta svg{
            width: 16px;
            height: 16px;
        }
        .ascolour-hero-copy{
            /* margin-bottom: 1.5rem; */
            color: rgba(255,255,255,.9);
            font-size: .95rem;
            line-height: 1.55;
            font-family: 'Playfair Display', 'Times New Roman', serif;
        }
        .ascolour-hero-cta-wrap{
            display: inline-flex;
            position: relative;
            overflow: hidden;
        }
        .ascolour-hero-cta{
            font-size: .95rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            /* padding: .85rem 1.35rem; */
            padding: 5px;
            border-radius: 999px;
            background: linear-gradient(135deg, #fef1d2, #f4c27d);
            color: #342a17;
            box-shadow: 0 10px 30px rgba(0,0,0,.35);
            opacity: 0;
            transform: translateY(-30px);
            filter: blur(6px);
            transition: opacity .2s ease, transform .2s ease, filter .2s ease;
            pointer-events: none;
        }
        .ascolour-hero-card:hover .ascolour-hero-cta{
            opacity: 1;
            transform: translateY(0);
            filter: blur(0);
            pointer-events: auto;
        }
        .ascolour-hero-cta svg{
            width: 18px;
            height: 18px;
        }
        .ascolour-hero-floating-number{
            position: absolute;
            top: clamp(1.5rem, 3vw, 2.25rem);
            right: clamp(1.5rem, 3vw, 2.25rem);
            font-size: clamp(2.75rem, 6vw, 4.5rem);
            font-weight: 600;
            letter-spacing: .3rem;
            color: rgba(255,255,255,.35);
            z-index: 0;
        }
        .ascolour-hero-pill,
        .ascolour-hero-meta,
        .ascolour-hero-copy {
            animation: fadeUp 0.4s ease-out forwards;
            opacity: 0;
        }

        .ascolour-hero-pill {
            animation-delay: 0.05s;
        }

        .ascolour-hero-meta {
            animation-delay: 0.15s;
        }

        .ascolour-hero-copy {
            animation-delay: 0.25s;
        }
                padding: 2.25rem;
            }
        }

        .ascolour-press-hero{
            padding: 3rem 0 2rem;
        }
        .ascolour-press-copy{
            text-align: center;
            margin-bottom: 2rem;
        }
        .ascolour-press-eyebrow{
            font-size: .85rem;
            letter-spacing: .35rem;
            text-transform: uppercase;
            color: #9b9b9b;
            display: block;
            margin-bottom: 1rem;
        }
        .ascolour-press-title{
            font-size: clamp(2rem, 3.5vw, 3rem);
            font-weight: 700;
            color: #111;
            margin-bottom: .75rem;
        }
        .ascolour-press-subtitle{
            font-size: .95rem;
            letter-spacing: .25rem;
            text-transform: uppercase;
            color: #a1a1a1;
        }
        .ascolour-press-slider{
            /* border-radius: 28px; */
            overflow: hidden;
            box-shadow: 0 40px 80px rgba(0,0,0,.12);
        }
        .ascolour-press-slide img{
            width: 100%;
            min-height: 280px;
            max-height: 560px;
            object-fit: cover;
            display: block;
        }
        @media (max-width: 767px){
            .ascolour-press-hero{
                padding-top: 2rem;
            }
            .ascolour-press-subtitle{
                letter-spacing: .15rem;
            }
        }
    </style>

    <div class="custom-container bg-light">

    @php $lang = get_system_language()->code;  @endphp

{{--
    @php
        // Use selected categories from header settings, same logic as header navigation
        $selectedCategoryIds = json_decode(get_setting('header_selected_categories', '[]'), true) ?? [];
        if (!empty($selectedCategoryIds) && count($selectedCategoryIds) > 0) {
            $categories = \App\Models\Category::with(['childrenCategories'])
                ->where('level', 0)
                ->whereIn('id', $selectedCategoryIds)
                ->get();
            
            // Sort by the order they were selected
            $heroCategories = $categories->sortBy(function($category) use ($selectedCategoryIds) {
                return array_search($category->id, $selectedCategoryIds);
            })->values();
        } else {
            // Fallback to first 2 categories if none selected
            $heroCategories = get_level_zero_categories()->take(2);
        }
    @endphp
    @if($heroCategories->count())
        <section class="ascolour-hero-section hero-carousel-section">
            @foreach($heroCategories as $index => $category)
                @php
                    $bannerImage = $category->banner ? uploaded_asset($category->banner) : null;
                    $categoryUrl = route('products.category', $category->slug);
                @endphp
                <div class="hero-carousel-slide" data-index="{{ $index }}" style="display: {{ $index === 0 ? 'block' : 'none' }};">
                    <a href="{{ $categoryUrl }}" class="hero-carousel-image-link" style="display:block;position:absolute;inset:0;z-index:2;">
                        <div class="hero-carousel-image" style="background-image: url('{{ $bannerImage }}'); width:100%; height:100%;"></div>
                    </a>
                    <div class="hero-carousel-caption hero-carousel-brand-caption">
                        <div class="hero-carousel-brand-content">
                            <a href="{{ $categoryUrl }}" class="hero-carousel-brand-link">
                                <span class="hero-carousel-brand-name">{{ $category->getTranslation('name') }}</span>
                            </a>
                            @if(!empty($category->featured_subtitle))
                                <span class="hero-carousel-brand-subtitle">{{ $category->featured_subtitle }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
                <style>
                    .hero-carousel-caption.hero-carousel-brand-caption {
                        position: absolute;
                        left: 0;
                        right: 0;
                        bottom: 60px;
                        z-index: 20;
                        display: flex;
                        justify-content: center;
                        align-items: flex-end;
                        pointer-events: none;
                        background: none;
                    }
                    @media (max-width: 767px) {
                        .hero-carousel-caption.hero-carousel-brand-caption {
                            bottom: 80px;
                        }
                        .hero-carousel-brand-content {
                            margin-bottom: 20px;
                        }
                    }
                    .hero-carousel-brand-content {
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        pointer-events: auto;
                        background: rgba(255,255,255,0.45);
                        border-radius: 16px;
                        box-shadow: 0 2px 16px rgba(0,0,0,0.10);
                        padding: 0.7em 2em 0.7em 2em;
                        min-width: 0;
                        max-width: 90vw;
                        border: none;
                        transition: box-shadow 0.2s;
                    }
                    .hero-carousel-brand-link {
                        text-decoration: none;
                        display: block;
                        margin-bottom: 0.2em;
                    }
                    .hero-carousel-brand-name {
                        font-family: 'Playfair Display', 'Times New Roman', serif;
                        font-size: 2.2rem;
                        font-weight: 800;
                        color: #18181b;
                        letter-spacing: 0.04em;
                        text-shadow: 0 2px 16px rgba(99,102,241,0.08);
                        line-height: 1.1;
                        transition: color 0.2s;
                    }
                    .hero-carousel-brand-link:hover .hero-carousel-brand-name,
                    .hero-carousel-brand-link:focus .hero-carousel-brand-name {
                        color: #18181b;
                        text-shadow: 0 2px 24px rgba(99,102,241,0.18);
                    }
                    .hero-carousel-brand-subtitle {
                        display: block;
                        font-size: 1.05rem;
                        font-weight: 500;
                        color: #3f3f4a;
                        letter-spacing: 0.12em;
                        margin-top: 0.18em;
                        text-transform: uppercase;
                        opacity: 0.92;
                        font-family: 'Montserrat', 'Arial', sans-serif;
                    }
                    @media (max-width: 991px) {
                        .hero-carousel-caption.hero-carousel-brand-caption {
                            bottom: 18px;
                        }
                        .hero-carousel-brand-content {
                            padding: 0.7em 1.2em 0.7em 1.2em;
                            min-width: 160px;
                        }
                        .hero-carousel-brand-name {
                            font-size: 1.2rem;
                        }
                        .hero-carousel-brand-subtitle {
                            font-size: 0.85rem;
                        }
                    }
                </style>
            <div class="hero-carousel-dots">
                @foreach($heroCategories as $index => $category)
                    <span class="hero-carousel-dot{{ $index === 0 ? ' active' : '' }}" data-index="{{ $index }}"></span>
                @endforeach
            </div>
        </section>
        <style>
            .hero-carousel-section {
                position: relative;
                min-height: 1000px;
                width: 100%;
                border-radius: 0;
                overflow: hidden;
                margin-bottom: 2.5rem;
                box-shadow: 0 8px 40px rgba(0,0,0,0.10);
                display: block;
            }
            .hero-carousel-slide {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                display: none;
                opacity: 1;
            }
            .hero-carousel-slide[style*='block'] {
                display: block;
            }
            .hero-carousel-slide.dragging {
                transition: none !important;
                cursor: grabbing;
            }
            .hero-carousel-image {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                background-size: cover;

                background-position: center;
                background-repeat: no-repeat;
                background-color: #fff;
            }
            .hero-carousel-dots {
                position: absolute;
                left: 50%;
                bottom: 32px;
                transform: translateX(-50%);
                display: flex;
                gap: 18px;
                z-index: 10;
            }
            .hero-carousel-dot {
                width: 16px;
                height: 16px;
                border-radius: 50%;
                background: rgba(255,255,255,0.7);
                border: 2px solid #000000;
                cursor: pointer;
                transition: background .2s, border .2s, transform .2s;
                box-shadow: 0 2px 8px rgba(0,0,0,0.10);
            }
            .hero-carousel-dot.active {
                background: #000000;
                border: 2px solid #ffffff;
                transform: scale(1.18);
            }
            @media (max-width: 991px) {
                .hero-carousel-section {
                    border-radius: 0;
                    min-height: 650px;
                }
                .hero-carousel-dots { bottom: 18px; }
            }
            @media (max-width: 767px) {
                .hero-carousel-section {
                    min-height: 500px;
                    border-radius: 0;
                }
                .hero-carousel-dot { width: 12px; height: 12px; }
            }
        </style>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var slides = document.querySelectorAll('.hero-carousel-slide');
            var dots = document.querySelectorAll('.hero-carousel-dot');
            var current = 0;
            var autoInterval = null;
            var autoDuration = 5000;

            function cinematicRevealImage(slide) {
                var imgLink = slide.querySelector('.hero-carousel-image-link');
                var imgDiv = slide.querySelector('.hero-carousel-image');
                if (!imgLink || !imgDiv) return;

                var existingReveal = imgLink.querySelector('.hero-carousel-reveal');
                if (existingReveal) {
                    existingReveal.parentNode.removeChild(existingReveal);
                }

                var reveal = document.createElement('div');
                reveal.className = 'hero-carousel-reveal';
                reveal.innerHTML = '<div class="hero-carousel-reveal-veil"></div><div class="hero-carousel-reveal-streak"></div>';
                imgLink.appendChild(reveal);

                imgDiv.classList.add('reveal-settle');
                setTimeout(function() {
                    imgDiv.classList.remove('reveal-settle');
                }, 600);

                setTimeout(function() {
                    if (reveal.parentNode) {
                        reveal.parentNode.removeChild(reveal);
                    }
                }, 900);
            }

            function showSlide(idx, auto) {
                if (idx < 0) idx = slides.length - 1;
                if (idx >= slides.length) idx = 0;
                slides.forEach(function(slide, i) {
                    slide.style.display = (i === idx) ? 'block' : 'none';
                    slide.style.transform = '';
                    slide.classList.remove('dragging');
                });
                dots.forEach(function(dot, i) {
                    dot.classList.toggle('active', i === idx);
                });
                if (auto) {
                    cinematicRevealImage(slides[idx]);
                }
                current = idx;
            }
            function startAuto() {
                if (autoInterval) clearInterval(autoInterval);
                autoInterval = setInterval(function() {
                    showSlide(current + 1, true);
                }, autoDuration);
            }
            function resetAuto() {
                if (autoInterval) clearInterval(autoInterval);
                startAuto();
            }
            dots.forEach(function(dot, i) {
                dot.addEventListener('click', function() { showSlide(i, false); resetAuto(); });
            });
            // Swipe support for touch devices
            var startX = null;
            var section = document.querySelector('.hero-carousel-section');
            if (section) {
                // Touch events for swipe (mobile)
                section.addEventListener('touchstart', function(e) {
                    if (e.touches.length === 1) startX = e.touches[0].clientX;
                });
                section.addEventListener('touchmove', function(e) {
                    if (startX !== null && e.touches.length === 1) {
                        var dx = e.touches[0].clientX - startX;
                        slides.forEach(function(slide, i) {
                            if (slide.style.display === 'block') {
                                slide.style.transform = 'translateX(' + dx + 'px)';
                                slide.classList.add('dragging');
                            }
                        });
                    }
                });
                section.addEventListener('touchend', function(e) {
                    if (startX !== null && e.changedTouches.length === 1) {
                        var dx = e.changedTouches[0].clientX - startX;
                        slides.forEach(function(slide) {
                            slide.style.transform = '';
                            slide.classList.remove('dragging');
                        });
                        if (Math.abs(dx) > 40) {
                            showSlide(current + (dx < 0 ? 1 : -1), false);
                            resetAuto();
                        }
                    }
                    startX = null;
                });
                // Also allow swipe on the image link itself (for iOS Safari edge case)
                var imageLinks = document.querySelectorAll('.hero-carousel-image-link');
                imageLinks.forEach(function(link) {
                    link.addEventListener('touchstart', function(e) {
                        if (e.touches.length === 1) startX = e.touches[0].clientX;
                    });
                    link.addEventListener('touchmove', function(e) {
                        if (startX !== null && e.touches.length === 1) {
                            var dx = e.touches[0].clientX - startX;
                            slides.forEach(function(slide, i) {
                                if (slide.style.display === 'block') {
                                    slide.style.transform = 'translateX(' + dx + 'px)';
                                    slide.classList.add('dragging');
                                }
                            });
                        }
                    });
                    link.addEventListener('touchend', function(e) {
                        if (startX !== null && e.changedTouches.length === 1) {
                            var dx = e.changedTouches[0].clientX - startX;
                            slides.forEach(function(slide) {
                                slide.style.transform = '';
                                slide.classList.remove('dragging');
                            });
                            if (Math.abs(dx) > 40) {
                                // Prevent click if swipe
                                e.preventDefault();
                                showSlide(current + (dx < 0 ? 1 : -1), false);
                                resetAuto();
                            }
                        }
                        startX = null;
                    });
                });

                // Mouse drag events (web/desktop swipe)
                var isDragging = false;
                var dragStartX = null;
                var dragThreshold = 40;
                var lastDx = 0;
                section.addEventListener('mousedown', function(e) {
                    isDragging = true;
                    dragStartX = e.clientX;
                    section.style.cursor = 'grabbing';
                    lastDx = 0;
                });
                section.addEventListener('mousemove', function(e) {
                    if (!isDragging) return;
                    var dx = e.clientX - dragStartX;
                    lastDx = dx;
                    slides.forEach(function(slide, i) {
                        if (slide.style.display === 'block') {
                            slide.style.transform = 'translateX(' + dx + 'px)';
                            slide.classList.add('dragging');
                        }
                    });
                });
                section.addEventListener('mouseup', function(e) {
                    if (!isDragging) return;
                    slides.forEach(function(slide) {
                        slide.style.transform = '';
                        slide.classList.remove('dragging');
                    });
                    if (Math.abs(lastDx) > dragThreshold) {
                        showSlide(current + (lastDx < 0 ? 1 : -1), false);
                        resetAuto();
                    }
                    isDragging = false;
                    section.style.cursor = '';
                });
                section.addEventListener('mouseleave', function(e) {
                    if (isDragging) {
                        slides.forEach(function(slide) {
                            slide.style.transform = '';
                            slide.classList.remove('dragging');
                        });
                        isDragging = false;
                        section.style.cursor = '';
                    }
                });
            }

            // Initial
            showSlide(0, false);
            startAuto();

            window.heroCarouselShow = function(idx) { showSlide(idx, false); resetAuto(); };
        });
        </script>
    @endif
--}}

    <!-- Flash Deal -->
    @php
        $flash_deal = get_featured_flash_deal();
        $flash_deal_bg = get_setting('flash_deal_bg_color');
        $flash_deal_bg_full_width = (get_setting('flash_deal_bg_full_width') == 1) ? true : false;
        $flash_deal_banner_menu_text = ((get_setting('flash_deal_banner_menu_text') == 'dark') ||  (get_setting('flash_deal_banner_menu_text') == null)) ? 'text-dark' : 'text-white';

    @endphp
    @if ($flash_deal != null)
        @php
            $flash_deal_products = get_flash_deal_products($flash_deal->id);
        @endphp
        <!-- Header Section -->
        <div class="bg-white">
            <!-- Top Section -->
            <div class="ascolour-press-hero mb-3 mb-md-4" style="padding-top: 1rem; padding-bottom: 1rem;">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between position-relative">
                    <!-- Flash Sale Badge - Left Side -->
                    <div class="mb-2 mb-md-0 flash-deal-badge-mobile" style="flex: 0 0 auto; order: 1; width: 100%; text-align: center;">
                        <span style="width: auto;" class="flash-sale-badge badge badge-danger px-4 px-md-5 py-2 py-md-3" 
                            style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%); border-radius: 12px; box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4); display: inline-block;">
                            <i class="las la-bolt" style="font-size: 20px; vertical-align: middle;"></i>
                            <span style="font-size: 16px; font-weight: 700; letter-spacing: 1px; vertical-align: middle;">{{ translate('FLASH SALE') }}</span>
                        </span>
                    </div>
                    
                    <!-- Title - Center -->
                    <div class="flex-grow-1 text-center mb-2 mb-md-0 flash-deal-title-mobile" style="order: 2; width: 100%; position: static; transform: none;">
                        <h3 class="ascolour-press-title mb-0" 
                            style="{{ ($flash_deal_bg_full_width && $flash_deal_bg != null && get_setting('flash_deal_banner_menu_text') == 'light') ? 'color: #fff;' : '' }}">
                            {{ $flash_deal->getTranslation('title') }}
                        </h3>
                    </div>
                    
                    <!-- Action Links - Right Side -->
                    <div class="d-flex align-items-center justify-content-center flash-deal-buttons-mobile" style="flex: 0 0 auto; order: 3; width: 100%;">
                        <a href="{{ route('flash-deals') }}"
                            class="btn btn-sm btn-secondary mr-2 mr-md-3 has-transition @if ((get_setting('flash_deal_banner_menu_text') == 'light') && $flash_deal_bg_full_width && $flash_deal_bg != null) btn-outline-light @endif" style="border-radius: 5px;">
                            <span class="d-none d-md-inline">{{ translate('View All') }}</span>
                            <span class="d-md-none">{{ translate('All') }}</span>
                        </a>
                        <a href="{{ route('flash-deal-details', $flash_deal->slug) }}"
                            class="btn btn-sm btn-secondary has-transition @if ((get_setting('flash_deal_banner_menu_text') == 'light') && $flash_deal_bg_full_width && $flash_deal_bg != null) btn-outline-light @endif" style="border-radius: 5px;">
                            {{ translate('Shop Now') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Card -->
        <section class="mb-4 mb-md-5 mt-4 mt-md-5 ascolour-flash-deal ascolour-flash-deal-bg border border-shadow-lg" style="background: white;" id="flash_deal">
            <div class="container-fluid px-3 px-md-4">
                <div class="bg-white rounded-lg overflow-hidden shadow-sm" style="border-radius: 12px; @if($flash_deal_bg) border: 2px solid {{ $flash_deal_bg }}; border-bottom: 3px solid {{ $flash_deal_bg }}; @else border: 2px solid #ff6b6b; border-bottom: 3px solid #ff6b6b; @endif">
                    <div class="row no-gutters" style="min-height: 450px;">
                        <!-- Banner & Countdown Section -->
                        <div class="col-12 col-lg-4 d-flex align-items-stretch">
                            <a href="{{ route('flash-deal-details', $flash_deal->slug) }}" class="d-block position-relative overflow-hidden w-100 h-100" style="min-height: 450px;">
                                <div class="h-100 w-100 position-relative" 
                                    style="background-image: url('{{ uploaded_asset($flash_deal->banner) }}'); background-size: cover; background-position: center center; background-repeat: no-repeat; background-attachment: local;">
                                    <!-- Gradient Overlay -->
                                    <div class="position-absolute w-100 h-100" style="background: linear-gradient(135deg, rgba(255,107,107,0.15) 0%, rgba(238,90,111,0.15) 100%); pointer-events: none;"></div>
                                    <!-- Countdown Timer - Bottom -->
                                    <div class="position-absolute w-100 bottom-0 left-0 d-flex align-items-center justify-content-center" style="background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.4) 70%, transparent 100%); padding: 20px 15px; backdrop-filter: blur(2px);">
                                        <div class="text-center w-100">
                                            <p class="text-white fs-11 fs-md-12 fw-600 mb-2" style="letter-spacing: 1px; text-transform: uppercase;">{{ translate('Hurry Up! Limited Time') }}</p>
                                            <div class="aiz-count-down-circle" end-date="{{ date('Y/m/d H:i:s', $flash_deal->end_date) }}"></div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Products Section -->
                        <div class="col-12 col-lg-8 d-flex align-items-stretch" style="@if($flash_deal_bg && !$flash_deal_bg_full_width) background: {{ $flash_deal_bg }}; @endif">
                            <div class="p-3 p-md-4 w-100 d-flex flex-column">
                                @if(count($flash_deal_products) > 0)
                                    <div class="aiz-carousel arrow-inactive-none arrow-x-0"
                                        data-rows="2" data-items="4" data-xxl-items="4" data-xl-items="4" data-lg-items="3" data-md-items="3"
                                        data-sm-items="2" data-xs-items="2" data-arrows="true" data-dots="false">
                                        @foreach ($flash_deal_products as $key => $flash_deal_product)
                                            @if ($flash_deal_product->product != null && $flash_deal_product->product->published != 0)
                                                @php
                                                    $product_url = route('product', $flash_deal_product->product->slug);
                                                    if ($flash_deal_product->product->auction_product == 1) {
                                                        $product_url = route('auction-product', $flash_deal_product->product->slug);
                                                    }
                                                @endphp
                                                <div class="carousel-box px-2">
                                                    <a href="{{ $product_url }}" 
                                                        class="d-block bg-white rounded-lg p-3 text-center h-100 has-transition hov-shadow-lg"
                                                        style="border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.08), 0 0 0 1px rgba(0,0,0,0.04); transition: all 0.3s ease; border-radius: 10px;"
                                                        title="{{ $flash_deal_product->product->getTranslation('name') }}"
                                                        onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 20px rgba(255,107,107,0.25), 0 0 0 1px rgba(255,107,107,0.3)';"
                                                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08), 0 0 0 1px rgba(0,0,0,0.04)';">
                                                        <!-- Product Image -->
                                                        <div class="position-relative mb-3" style="height: 140px; display: flex; align-items: center; justify-content: center;">
                                                            <img src="{{ get_image($flash_deal_product->product->thumbnail) }}"
                                                                class="lazyload mw-100 mh-100 mx-auto has-transition"
                                                                style="max-height: 140px; object-fit: contain; transition: transform 0.3s ease;"
                                                                alt="{{ $flash_deal_product->product->getTranslation('name') }}"
                                                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';"
                                                                onmouseover="this.style.transform='scale(1.1)';"
                                                                onmouseout="this.style.transform='scale(1)';">
                                                            <!-- Discount Badge -->
                                                            @if (home_base_price($flash_deal_product->product) != home_discounted_base_price($flash_deal_product->product))
                                                                @php
                                                                    $discount = discount_in_percentage($flash_deal_product->product);
                                                                @endphp
                                                                @if($discount > 0)
                                                                    <span style="width: auto;" class="position-absolute top-0 right-0 badge badge-danger fs-11 px-2 py-1" style="border-radius: 6px; background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);">
                                                                        -{{ number_format($discount, 0) }}%
                                                                    </span>
                                                                @endif
                                                            @endif
                                                        </div>
                                                        <!-- Product Name -->
                                                        <h6 class="fs-13 fs-md-14 fw-600 text-dark mb-2 text-truncate" style="min-height: 40px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                                            {{ $flash_deal_product->product->getTranslation('name') }}
                                                        </h6>
                                                        <!-- Price -->
                                                        <div class="text-center">
                                                            <span class="d-block mb-1" style="font-size: 20px; font-weight: 900; color: #111; line-height: 1.2;">
                                                                {{ home_discounted_base_price($flash_deal_product->product) }}
                                                            </span>
                                                            @if (home_base_price($flash_deal_product->product) != home_discounted_base_price($flash_deal_product->product))
                                                                <del class="d-block" style="font-size: 13px; color: #999; font-weight: 400; margin-top: 2px;">
                                                                    {{ home_base_price($flash_deal_product->product) }}
                                                                </del>
                                                            @endif
                                                        </div>
                                                    </a>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <p class="text-muted mb-0">{{ translate('No products available in this flash deal.') }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Today's deal -->
    @php
        $todays_deal_section_bg = get_setting('todays_deal_section_bg_color');
    @endphp
    <div id="todays_deal" class="mb-2rem mt-2 mt-md-3" @if(get_setting('todays_deal_section_bg') == 1) style="background: {{ $todays_deal_section_bg }};" @endif>

    </div>

    <!-- Featured Categories -->
    @php
        $featured_categories_eyebrow = get_setting('metro_featured_categories_eyebrow', null, $lang);
        $featured_categories_title = get_setting('metro_featured_categories_title', null, $lang);
        $featured_categories_subtitle = get_setting('metro_featured_categories_subtitle', null, $lang);
        $featured_categories_eyebrow = $featured_categories_eyebrow ?: translate('Explore Our');
        $featured_categories_title = $featured_categories_title ?: translate('Featured Collections');
        $featured_categories_subtitle = $featured_categories_subtitle ?: translate('Discover our curated selection of premium apparel categories');
    @endphp
    @if (count($featured_categories) > 0)
        @include('frontend.metro.partials.category_shop_styles')
        <section class="mb-4 mb-md-5 mt-4 mt-md-5 featured-section-wrapper">
            <div class="container-fluid">
                <!-- Title Section -->
                <div class="text-center mb-4 mb-md-5" style="padding: 0 15px;">
                    <span class="featured-eyebrow d-block text-uppercase text-muted mb-2" style="font-size: 12px; letter-spacing: 3px; font-weight: 600;">{{ $featured_categories_eyebrow }}</span>
                    <h2 class="featured-title ascolour-press-title mb-2" style="font-size: clamp(28px, 4vw, 40px); font-weight: 700; color: #111; letter-spacing: -0.5px;">
                        {{ $featured_categories_title }}
                    </h2>
                    <p class="featured-subtitle text-muted mb-0" style="font-size: 15px; max-width: 600px; margin: 0 auto;">{{ $featured_categories_subtitle }}</p>
                </div>
                
                <!-- Category Tabs + Products -->
                <div class="px-2 px-md-3">
                    <div class="featured-cat-tabs-wrap">
                        <div class="featured-cat-tabs" role="tablist">
                            @foreach ($featured_categories as $index => $category)
                                <button type="button"
                                    class="featured-cat-tab {{ $index === 0 ? 'is-active' : '' }}"
                                    role="tab"
                                    data-category-id="{{ $category->id }}"
                                    data-category-url="{{ route('products.category', $category->slug) }}"
                                    data-category-name="{{ $category->getTranslation('name') }}"
                                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                                    {{ $category->getTranslation('name') }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="featured-cat-panel">
                        <div class="featured-cat-loader" id="featured-cat-loader">
                            <div class="featured-cat-spinner"></div>
                        </div>
                        <div class="featured-cat-grid" id="featured-cat-grid">{!! \Cache::remember(home_category_grid_cache_key($active_featured_category->id), 3600, function () use ($featured_category_products, $active_featured_category) {
                            return view('frontend.' . get_setting('homepage_select') . '.partials.category_products_grid', ['products' => $featured_category_products, 'category' => $active_featured_category])->render();
                        }) !!}</div>
                    </div>

                </div>
            </div>
        </section>
        <script>
            (function() {
                let attempts = 0;
                const maxAttempts = 50;

                function initFeaturedAnimation() {
                    const section = document.querySelector('.featured-section-wrapper');
                    if (!section) {
                        attempts++;
                        if (attempts < maxAttempts) setTimeout(initFeaturedAnimation, 100);
                        return;
                    }
                    if (section.dataset.observerInit) return;
                    section.dataset.observerInit = 'true';

                    if ('IntersectionObserver' in window) {
                        const observer = new IntersectionObserver(function(entries) {
                            entries.forEach(function(entry) {
                                entry.target.classList.toggle('animate-in', entry.isIntersecting);
                            });
                        }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });
                        observer.observe(section);
                    }
                }

                function initFeaturedCategoryTabs() {
                    const section = document.querySelector('.featured-section-wrapper');
                    if (!section || section.dataset.tabsInit) return;
                    section.dataset.tabsInit = 'true';

                    const tabs = section.querySelectorAll('.featured-cat-tab');
                    const grid = document.getElementById('featured-cat-grid');
                    const loader = document.getElementById('featured-cat-loader');
                    const viewAll = document.getElementById('featured-cat-view-all');

                    // Client cache: viewed tabs are kept in memory (instant re-click) and prefetched on hover.
                    const htmlCache = {};
                    const inflight = {};
                    const loadRoute = '{{ route('home.section.category_products.load') }}';
                    const bakedCsrf = '{{ csrf_token() }}';
                    // Prefer the live, server-refreshed token over the baked one so a stale
                    // (cached / back-forward restored) page does not POST an expired token → 419.
                    const liveCsrf = function () {
                        return (window.AIZ && AIZ.data && AIZ.data.csrf)
                            || $('meta[name="csrf-token"]').attr('content')
                            || bakedCsrf;
                    };

                    function applyFeaturedGrid(html) {
                        grid.innerHTML = html;
                        if (typeof window.metroProductThumbSliderInit === 'function') window.metroProductThumbSliderInit();
                        if (typeof syncFeaturedThumbSliders === 'function') syncFeaturedThumbSliders();
                        if (typeof initFeaturedCardTilt === 'function') initFeaturedCardTilt();
                    }

                    function fetchFeatured(cid) {
                        if (htmlCache[cid]) return $.Deferred().resolve(htmlCache[cid]).promise();
                        if (inflight[cid]) return inflight[cid];
                        inflight[cid] = $.post(loadRoute, { _token: liveCsrf(), category_id: cid })
                            .then(function(html) { htmlCache[cid] = html; delete inflight[cid]; return html; },
                                  function(err) { delete inflight[cid]; return $.Deferred().reject(err).promise(); });
                        return inflight[cid];
                    }

                    // Seed cache with the server-rendered first tab.
                    var activeFeaturedTab = section.querySelector('.featured-cat-tab.is-active');
                    if (activeFeaturedTab && grid) htmlCache[activeFeaturedTab.dataset.categoryId] = grid.innerHTML;

                    tabs.forEach(function(tab) {
                        var cid = tab.dataset.categoryId;
                        var prefetch = function() { fetchFeatured(cid); };
                        tab.addEventListener('mouseenter', prefetch);
                        tab.addEventListener('touchstart', prefetch, { passive: true });

                        tab.addEventListener('click', function() {
                            if (tab.classList.contains('is-active')) return;

                            tabs.forEach(function(t) {
                                t.classList.remove('is-active');
                                t.setAttribute('aria-selected', 'false');
                            });
                            tab.classList.add('is-active');
                            tab.setAttribute('aria-selected', 'true');

                            if (viewAll) {
                                viewAll.href = tab.dataset.categoryUrl;
                                var nameEl = document.getElementById('featured-cat-view-all-name');
                                if (nameEl) nameEl.textContent = tab.dataset.categoryName;
                            }

                            if (htmlCache[cid]) {
                                applyFeaturedGrid(htmlCache[cid]); // instant
                                return;
                            }

                            loader.classList.add('is-visible');
                            grid.classList.add('is-loading');
                            fetchFeatured(cid)
                                .then(function(html) { applyFeaturedGrid(html); })
                                .always(function() {
                                    loader.classList.remove('is-visible');
                                    grid.classList.remove('is-loading');
                                });
                        });
                    });
                }

                function syncFeaturedThumbSliders() {
                    document.querySelectorAll('#featured-cat-grid .position-relative.img-cover').forEach(function(card) {
                        var swiper = card.querySelector('.product-thumb-swiper');
                        if (!swiper) return;
                        var index = Math.round(swiper.scrollLeft / (swiper.clientWidth || 1));
                        card.querySelectorAll('.product-thumb-dot').forEach(function(dot, i) {
                            dot.classList.toggle('active', i === index);
                        });
                    });
                }

                function initFeaturedCardTilt() {
                    if (window.matchMedia && window.matchMedia('(hover: none)').matches) return;
                    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

                    var MAX_TILT = 7; // degrees
                    document.querySelectorAll('#featured-cat-grid .fcp-card').forEach(function(card) {
                        if (card.dataset.tiltInit) return;
                        card.dataset.tiltInit = 'true';

                        var frame = null;

                        function apply(e) {
                            var rect = card.getBoundingClientRect();
                            var px = (e.clientX - rect.left) / rect.width;  // 0..1
                            var py = (e.clientY - rect.top) / rect.height;  // 0..1
                            var rotY = (px - 0.5) * 2 * MAX_TILT;
                            var rotX = (0.5 - py) * 2 * MAX_TILT;
                            card.style.transform =
                                'perspective(1100px) rotateX(' + rotX.toFixed(2) + 'deg) rotateY(' +
                                rotY.toFixed(2) + 'deg) translateY(-6px) scale(1.02)';
                        }

                        card.addEventListener('mouseenter', function() {
                            card.classList.add('is-tilting');
                        });
                        card.addEventListener('mousemove', function(e) {
                            if (frame) cancelAnimationFrame(frame);
                            frame = requestAnimationFrame(function() { apply(e); });
                        });
                        card.addEventListener('mouseleave', function() {
                            if (frame) cancelAnimationFrame(frame);
                            card.classList.remove('is-tilting');
                            card.style.transform = '';
                        });
                    });
                }

                if (typeof window.metroProductThumbSliderInit === 'function') {
                    window.metroProductThumbSliderInit();
                }
                syncFeaturedThumbSliders();
                initFeaturedCardTilt();

                initFeaturedAnimation();
                initFeaturedCategoryTabs();

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', function() {
                        initFeaturedAnimation();
                        initFeaturedCategoryTabs();
                        if (typeof window.metroProductThumbSliderInit === 'function') {
                            window.metroProductThumbSliderInit();
                        }
                        syncFeaturedThumbSliders();
                        initFeaturedCardTilt();
                    });
                }
            })();
        </script>
        @include('frontend.metro.partials.product_thumb_slider_init')
    @endif

    <!-- Grouped Product Categories Section -->
    @php
        use App\Models\GroupProductCategoryStandalone;
        $group_categories_eyebrow = get_setting('metro_group_categories_eyebrow', null, $lang);
        $group_categories_title = get_setting('metro_group_categories_title', null, $lang);
        $group_categories_subtitle = get_setting('metro_group_categories_subtitle', null, $lang);
        $group_categories_eyebrow = $group_categories_eyebrow ?: translate('Discover More');
        $group_categories_title = $group_categories_title ?: translate('Bundle Collections');
        $group_categories_subtitle = $group_categories_subtitle ?: translate('Explore our specially curated product groups and collections');
        $group_product_categories = GroupProductCategoryStandalone::with(['coverImage', 'bannerImage', 'childrenCategories'])
            ->where('parent_id', 0)
            ->where('active', 1)
            ->where('featured', 1)
            ->orderBy('order_level', 'desc')
            ->limit(6)
            ->get();
        $is_single_bundle_category = count($group_product_categories) === 1;
    @endphp
    @if(count($group_product_categories) > 0)
        <style>
            /* keep available even if the featured-categories section isn't rendered */
            @keyframes shimmer {
                0% { background-position: -200% center; }
                100% { background-position: 200% center; }
            }
            /* --- Bundle section uses featured section styles for consistency --- */
            .bundle-section-wrapper:not(.animate-in) .featured-eyebrow,
            .bundle-section-wrapper:not(.animate-in) .featured-title,
            .bundle-section-wrapper:not(.animate-in) .featured-subtitle {
                opacity: 0;
            }
            /* same animated gradient color effect as the Featured Categories title */
            .bundle-section-wrapper .featured-title {
                background: linear-gradient(100deg, #111 0%, #4338ca 45%, #db2777 100%);
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
                background-size: 200% auto;
            }
            .bundle-section-wrapper.animate-in .featured-eyebrow {
                animation: slideInLeft 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.05s both;
                opacity: 1;
            }
            .bundle-section-wrapper.animate-in .featured-title {
                animation: fadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both;
                opacity: 1;
            }
            .bundle-section-wrapper.animate-in .featured-subtitle {
                animation: slideInRight 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.2s both;
                opacity: 1;
            }
            .bundle-section-wrapper:not(.animate-in) .carousel-box {
                opacity: 0;
                transform: translateY(30px);
            }
            .bundle-section-wrapper.animate-in .carousel-box {
                animation: fadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
                opacity: 1;
            }
            .bundle-section-wrapper.animate-in .carousel-box:nth-child(1) { animation-delay: 0.26s; }
            .bundle-section-wrapper.animate-in .carousel-box:nth-child(2) { animation-delay: 0.32s; }
            .bundle-section-wrapper.animate-in .carousel-box:nth-child(3) { animation-delay: 0.38s; }
            .bundle-section-wrapper.animate-in .carousel-box:nth-child(4) { animation-delay: 0.44s; }
            .bundle-section-wrapper.animate-in .carousel-box:nth-child(5) { animation-delay: 0.50s; }
            .bundle-section-wrapper.animate-in .carousel-box:nth-child(6) { animation-delay: 0.56s; }
            
            /* Bundle card center text overlay - same style as banner1 */
            .bundle-text-overlay {
                position: absolute;
                bottom: 30px;
                left: 50%;
                transform: translateX(-50%);
                text-align: center;
                z-index: 2;
                width: 90%;
                max-width: 800px;
            }
            .bundle-text-overlay::before {
                content: '';
                position: absolute;
                inset: -20px;
                background: radial-gradient(ellipse at center, rgba(0,0,0,0.6) 0%, transparent 70%);
                z-index: -1;
            }
            .bundle-title {
                font-size: clamp(1rem, 2.5vw, 1.5rem);
                font-weight: 700;
                color: #fff;
                margin-bottom: 0.3rem;
                line-height: 1.2;
                text-shadow: 0 4px 16px rgba(0,0,0,0.7);
            }
            .bundle-subtitle {
                font-size: clamp(0.65rem, 1.2vw, 0.85rem);
                letter-spacing: 0.15rem;
                text-transform: uppercase;
                color: rgba(255,255,255,0.85);
                text-shadow: 0 2px 8px rgba(0,0,0,0.5);
            }
            .bundle-section-wrapper.animate-in .bundle-title {
                animation: fadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.26s both;
            }
            .bundle-section-wrapper.animate-in .bundle-subtitle {
                animation: slideInRight 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.32s both;
            }
            .bundle-section-wrapper:not(.animate-in) .bundle-single-desktop-card {
                opacity: 0;
                transform: translateY(30px);
            }
            .bundle-section-wrapper.animate-in .bundle-single-desktop-card {
                animation: fadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.26s both;
                opacity: 1;
            }
            @media (min-width: 992px) {
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-desktop-card {
                    display: grid;
                    grid-template-columns: minmax(0, 1fr) minmax(300px, 42%);
                    align-items: stretch;
                    background: linear-gradient(135deg, #0b0b0f 0%, #14141b 100%);
                    border: 1px solid #2a2a34;
                    border-radius: 16px;
                    box-shadow: 0 16px 44px rgba(0, 0, 0, 0.4);
                    overflow: hidden;
                    text-decoration: none;
                    position: relative;
                    isolation: isolate;
                    transition: transform 0.25s ease, box-shadow 0.25s ease;
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-desktop-card:hover {
                    transform: translateY(-5px);
                    box-shadow: 0 24px 56px rgba(0, 0, 0, 0.55);
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-content {
                    padding: 2.6rem 2.8rem;
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                    position: relative;
                    z-index: 1;
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-chip {
                    display: inline-flex;
                    width: fit-content;
                    font-size: 10px;
                    letter-spacing: 0.1rem;
                    text-transform: uppercase;
                    color: #ffffff;
                    background: #1d1d26;
                    border: 1px solid #3a3a46;
                    border-radius: 999px;
                    padding: 6px 11px;
                    margin-bottom: 12px;
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-title {
                    font-size: clamp(28px, 2.3vw, 36px);
                    font-weight: 700;
                    color: #ffffff;
                    line-height: 1.14;
                    margin-bottom: 10px;
                    letter-spacing: -0.03em;
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-subtitle {
                    color: rgba(255,255,255,0.82);
                    font-size: 13px;
                    line-height: 1.65;
                    margin-bottom: 16px;
                    max-width: 480px;
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-meta {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 8px 7px;
                    margin-bottom: 20px;
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-meta-item {
                    font-size: 11px;
                    font-weight: 600;
                    color: #ffffff;
                    background: #171720;
                    border: 1px solid #343442;
                    border-radius: 999px;
                    padding: 6px 11px;
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-cta {
                    font-size: 12px;
                    font-weight: 700;
                    letter-spacing: 0.07rem;
                    text-transform: uppercase;
                    color: #0f1115;
                    background: #ffffff;
                    border: 1px solid #ffffff;
                    width: fit-content;
                    padding: 10px 16px;
                    border-radius: 999px;
                    transition: all 0.25s ease;
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-desktop-card:hover .bundle-single-cta {
                    background: #e8e8e8;
                    border-color: #e8e8e8;
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-image-wrap {
                    position: relative;
                    min-height: 400px;
                    overflow: hidden;
                    background: #151515;
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-image-wrap::after {
                    content: '';
                    position: absolute;
                    inset: 0;
                    background: linear-gradient(to top, rgba(0,0,0,0.72), rgba(0,0,0,0.2) 48%, transparent 78%);
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-image {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    object-position: center;
                    transition: transform 0.35s ease;
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-desktop-card:hover .bundle-single-image {
                    transform: scale(1.06);
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-image-caption {
                    position: absolute;
                    left: 26px;
                    right: 26px;
                    bottom: 24px;
                    z-index: 2;
                    color: #fff;
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-image-kicker {
                    display: inline-block;
                    font-size: 10px;
                    letter-spacing: 0.16rem;
                    text-transform: uppercase;
                    font-weight: 700;
                    opacity: 0.88;
                    margin-bottom: 8px;
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-image-title {
                    margin: 0;
                    font-size: clamp(24px, 2vw, 30px);
                    line-height: 1.2;
                    font-weight: 700;
                    text-shadow: 0 6px 20px rgba(0,0,0,0.45);
                }
                .bundle-section-wrapper.bundle-single-desktop .bundle-single-image-subtitle {
                    margin: 6px 0 0;
                    font-size: 12px;
                    line-height: 1.6;
                    color: rgba(255,255,255,0.9);
                }
            }
            @media (max-width: 767px) {
                .bundle-text-overlay {
                    left: 0;
                    right: 0;
                    transform: none;
                    margin: 0 auto;
                    width: 95%;
                    bottom: 20px;
                }
                .bundle-title {
                    font-size: 1.35rem;
                }
                .bundle-subtitle {
                    letter-spacing: 0.1rem;
                }
                .featured-card-container {
                    height: 500px !important;
                    width: 100% !important;
                    max-width: 414px;
                    margin: 0 auto;
                }
                /* Fix carousel overflow in mobile */
                .bundle-section-wrapper .aiz-carousel {
                    overflow: hidden !important;
                }
                .bundle-section-wrapper .slick-list {
                    overflow: hidden !important;
                }
                .bundle-section-wrapper .slick-track {
                    display: flex !important;
                }
                .bundle-section-wrapper .slick-slide {
                    float: none !important;
                }
                .bundle-section-wrapper .carousel-box {
                    padding-left: 0 !important;
                    padding-right: 0 !important;
                }
                /* Remove section padding and margin */
                .bundle-section-wrapper {
                    margin: 0 !important;
                    padding: 0 !important;
                }
                .bundle-section-wrapper {
                    margin-top: 1.5rem !important;
                    margin-bottom: 1.5rem !important;
                }
                .bundle-section-wrapper .container-fluid {
                    padding: 0 !important;
                    margin: 0 !important;
                }
                .bundle-section-wrapper .px-2,
                .bundle-section-wrapper .px-md-3 {
                    padding-left: 0 !important;
                    padding-right: 0 !important;
                }
            }
            /* ===== "Discover More" 3D button ===== */
            .discover3d-btn{
                position:relative; display:inline-flex; align-items:center; gap:10px; cursor:pointer;
                font-size:12.5px; font-weight:800; letter-spacing:.14em; text-transform:uppercase;
                color:#fff !important; text-decoration:none !important;
                background:linear-gradient(180deg,#33303d 0%,#15131c 100%);
                padding:14px 30px; border-radius:14px; border:1px solid rgba(255,255,255,.08);
                box-shadow:0 7px 0 #050507, 0 7px 0 1px #2a2733, 0 16px 26px -10px rgba(0,0,0,.6),
                    inset 0 1px 0 rgba(255,255,255,.14);
                transform:translateY(0); transition:transform .12s ease, box-shadow .12s ease, filter .2s ease;
                touch-action:manipulation;
            }
            .discover3d-btn:hover{ transform:translateY(-2px); filter:brightness(1.1);
                box-shadow:0 9px 0 #050507, 0 9px 0 1px #2a2733, 0 20px 30px -10px rgba(0,0,0,.65),
                    inset 0 1px 0 rgba(255,255,255,.16); color:#fff !important; }
            .discover3d-btn:active{ transform:translateY(5px);
                box-shadow:0 2px 0 #050507, 0 2px 0 1px #2a2733, 0 5px 12px -6px rgba(0,0,0,.5),
                    inset 0 1px 0 rgba(255,255,255,.12); }
            .discover3d-btn i{ font-size:1.05rem; transition:transform .2s ease; }
            .discover3d-btn:hover i{ transform:translateX(4px); }

            /* ===== Bundle collection shell — half black / half image backdrop ===== */
            .bundle-shell{
                position:relative; border-radius:22px; overflow:hidden; perspective:1800px;
                box-shadow:0 18px 48px -20px rgba(0,0,0,.6);
                padding:5rem 1.75rem 5rem;
            }
            .bundle-shell__split{ position:absolute; inset:0; z-index:0; background-size:cover; background-position:center; }
            /* black on the left smoothly fading into the image on the right — no visible seam */
            .bundle-shell__split::after{ content:''; position:absolute; inset:0;
                background:linear-gradient(90deg,
                    #0c0c11 0%, #0c0c11 34%,
                    rgba(12,12,17,.92) 46%, rgba(12,12,17,.7) 58%,
                    rgba(12,12,17,.42) 72%, rgba(12,12,17,.2) 86%, rgba(12,12,17,.08) 100%); }
            .bundle-shell__body{ position:relative; z-index:1; }
            .bundle-shell .slick-arrow{ background:rgba(255,255,255,.18) !important; }
            .bundle-shell .slick-arrow:hover{ background:rgba(255,255,255,.34) !important; }
            .bundle-shell .slick-arrow::before{ color:#fff !important; }
            /* dots are for mobile only — hide on desktop/tablet */
            .bundle-shell .slick-dots{ display:none !important; }
            @media (max-width:767px){
                .bundle-shell{ padding:3.25rem 1rem 3.25rem; border-radius:18px; }
                /* make the carousel obviously swipeable on mobile: bold visible arrows */
                .bundle-shell .slick-arrow{
                    background:#111 !important;
                    width:42px !important; height:42px !important;
                    border-radius:50% !important;
                    box-shadow:0 6px 16px -4px rgba(0,0,0,.55), 0 0 0 3px rgba(255,255,255,.85) !important;
                    opacity:1 !important; z-index:30 !important;
                    display:flex !important; align-items:center; justify-content:center;
                }
                .bundle-shell .slick-prev{ left:6px !important; }
                .bundle-shell .slick-next{ right:6px !important; }
                .bundle-shell .slick-arrow::before{ color:#fff !important; font-size:20px !important; opacity:1 !important; }
                /* show + style the navigation dots */
                .bundle-shell .slick-dots{ display:flex !important; justify-content:center; align-items:center;
                    gap:9px; list-style:none; margin:1.25rem 0 0; padding:0; position:static; }
                .bundle-shell .slick-dots li{ width:auto; height:auto; margin:0; }
                .bundle-shell .slick-dots li button{ width:9px; height:9px; padding:0; border-radius:50%;
                    background:rgba(255,255,255,.45); border:1px solid rgba(255,255,255,.7); transition:all .25s ease; }
                .bundle-shell .slick-dots li button::before{ display:none; }
                .bundle-shell .slick-dots li.slick-active button{ background:#fff; width:24px; border-radius:6px; }
            }

            /* ===== Bundle collections 3D fan carousel ===== */
            .bundle3d-wrap{ perspective:1800px; }
            .bundle3d-head{ margin-bottom:1.75rem; }
            .bundle3d-eyebrow{ display:inline-block; font-size:12px; letter-spacing:3px; text-transform:uppercase; font-weight:700;
                background:linear-gradient(90deg,#6366f1,#db2777); -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent; margin-bottom:.4rem; }
            .bundle3d-title{ font-size:clamp(20px,3vw,30px); font-weight:800; color:#111; margin:0 0 .3rem; letter-spacing:-.4px; }
            .bundle3d-subtitle{ font-size:14px; color:#9aa0ab; margin:0; }
            .bundle3d-slide{ padding:6px 5px; }
            .bundle3d-carousel .slick-slide{ transition:opacity .5s ease, transform .55s cubic-bezier(.22,1,.36,1); opacity:.45; transform:scale(.9);
                backface-visibility:hidden; -webkit-backface-visibility:hidden; }
            .bundle3d-carousel .slick-slide.slick-active{ opacity:1; transform:scale(1); }

            .bcol3d{ display:flex; flex-direction:column; height:100%; background:#fff; border:1px solid #ececf1; border-radius:13px; overflow:hidden;
                box-shadow:0 10px 24px -18px rgba(17,24,39,.5); transition:box-shadow .3s ease, border-color .3s ease, transform .3s ease; }
            .bcol3d:hover{ border-color:#111; box-shadow:0 26px 50px -26px rgba(99,102,241,.5); transform:translateY(-4px); }
            .bcol3d__stage{ position:relative; display:block; aspect-ratio:1/1; perspective:1100px;
                background:radial-gradient(120% 120% at 50% 0%, #f3f4ff 0%, #f6f6f9 60%, #eef0f6 100%); overflow:hidden; }
            .bcol3d__fan{ position:absolute; inset:0; transform-style:preserve-3d; transition:transform .6s cubic-bezier(.22,1,.36,1);
                backface-visibility:hidden; -webkit-backface-visibility:hidden; }
            /* layer width/z-index inline; spread position via CSS vars so hover can re-stack them */
            .bcol3d__layer{ position:absolute; top:50%; left:50%; aspect-ratio:4/5; object-fit:cover;
                border-radius:10px; background:#fff; border:2px solid #fff; box-shadow:0 12px 24px -12px rgba(0,0,0,.45);
                transform-style:preserve-3d;
                transform:translate(-50%,-50%) translateX(var(--tx,0)) translateY(var(--ty,0)) translateZ(var(--tz,0)) rotateY(var(--ry,0)) rotate(var(--rz,0));
                transition:transform .4s cubic-bezier(.4,0,.2,1), box-shadow .3s ease; }
            /* Hover → shirts spin ~3 full turns, then gather into one neat stacked bundle */
            .bcol3d:hover .bcol3d__layer{
                animation:bcolGather 2s cubic-bezier(.2,.45,.3,1) forwards;
                box-shadow:0 16px 30px -14px rgba(0,0,0,.55);
            }
            @keyframes bcolGather{
                0%{ transform:translate(-50%,-50%) translateX(var(--tx,0)) translateY(var(--ty,0)) translateZ(var(--tz,0)) rotateY(var(--ry,0)) rotate(var(--rz,0)); }
                100%{ transform:translate(-50%,-50%)
                        translateX(calc((var(--i) - (var(--n) - 1) / 2) * 5px))
                        translateY(calc((var(--i) - (var(--n) - 1) / 2) * -4px))
                        translateZ(calc(var(--i) * 9px))
                        rotateY(720deg)
                        rotate(calc((var(--i) - (var(--n) - 1) / 2) * 2.5deg)); }
            }
            .bundle3d-subhead{ margin-bottom:1rem; }
            .bundle3d-subhead__eyebrow{ display:inline-block; font-size:11px; letter-spacing:2.5px; text-transform:uppercase; font-weight:700; color:#9aa0ab; }
            .bundle3d-carousel .slick-slide.slick-active .bcol3d__fan{ animation:bcolSpin .7s cubic-bezier(.22,1,.36,1); }
            @keyframes bcolSpin{ 0%{ transform:rotateY(-32deg); opacity:.3; } 100%{ transform:rotateY(0); opacity:1; } }
            .bcol3d:hover .bcol3d__fan{ transform:rotateY(-10deg) rotateX(3deg); }
            /* Rope tie — wraps the gathered bundle on hover (cylindrical jute look) */
            .bcol3d__tie{ position:absolute; inset:0; z-index:160; pointer-events:none; opacity:0; transition:opacity .25s ease; }
            .bcol3d:hover .bcol3d__tie{ opacity:1; transition:opacity .3s ease 1.8s; }
            .bcol3d__rope{ position:absolute;
                /* cylindrical shading + twisted strands */
                background:
                    repeating-linear-gradient(118deg, rgba(255,255,255,.22) 0 1.5px, rgba(0,0,0,.16) 1.5px 4px),
                    linear-gradient(90deg, #6e4d1d 0%, #b78d49 28%, #ecd49a 50%, #b78d49 72%, #6e4d1d 100%);
                box-shadow:0 2px 4px rgba(0,0,0,.4); }
            .bcol3d__rope--v{ left:50%; top:22%; bottom:22%; width:7px; border-radius:4px; transform:translateX(-50%) scaleY(0); transform-origin:center; transition:transform .25s ease; }
            .bcol3d__rope--h{ top:50%; left:24%; right:24%; height:7px; border-radius:4px;
                background:
                    repeating-linear-gradient(28deg, rgba(255,255,255,.22) 0 1.5px, rgba(0,0,0,.16) 1.5px 4px),
                    linear-gradient(0deg, #6e4d1d 0%, #b78d49 28%, #ecd49a 50%, #b78d49 72%, #6e4d1d 100%);
                transform:translateY(-50%) scaleX(0); transform-origin:center; transition:transform .25s ease; }
            .bcol3d:hover .bcol3d__rope--v{ transform:translateX(-50%) scaleY(1); transition:transform .35s ease 1.85s; }
            .bcol3d:hover .bcol3d__rope--h{ transform:translateY(-50%) scaleX(1); transition:transform .35s ease 1.92s; }
            .bcol3d__bow{ position:absolute; left:50%; top:50%; width:42px; height:auto; z-index:162;
                transform:translate(-50%,-50%) scale(0) rotate(-12deg); transform-origin:center;
                filter:drop-shadow(0 3px 4px rgba(0,0,0,.4));
                transition:transform .3s ease; }
            .bcol3d:hover .bcol3d__bow{ transform:translate(-50%,-50%) scale(1) rotate(0deg); transition:transform .4s cubic-bezier(.34,1.7,.5,1) 2.02s; }
            /* Realistic 3D shopping bag (with site logo) — pops in at the corner on hover */
            .bcol3d__bag{ position:absolute; right:5px; bottom:5px; z-index:170; width:48px; height:auto;
                opacity:0; transform:translateY(16px) scale(.35) rotate(8deg); transform-origin:bottom right;
                filter:drop-shadow(0 6px 10px rgba(0,0,0,.42));
                transition:transform .3s ease, opacity .25s ease; }
            .bcol3d__bag svg{ display:block; width:100%; height:auto; }
            /* site logo printed on the white bag's front face */
            .bcol3d__bag-logo{ position:absolute; left:16%; top:46%; width:49%; height:26%; z-index:2;
                object-fit:contain; object-position:center; pointer-events:none; }
            .bcol3d:hover .bcol3d__bag{ opacity:1; transform:translateY(0) scale(1) rotate(0deg); transition:transform .5s cubic-bezier(.34,1.56,.6,1) 2.12s, opacity .35s ease 2.12s; }
            .bcol3d__badge{ position:absolute; top:8px; left:8px; z-index:200; background:#e60023; color:#fff; font-size:.66rem; font-weight:800;
                padding:4px 9px; border-radius:999px; letter-spacing:.01em; box-shadow:0 6px 14px -6px rgba(230,0,35,.7); }
            .bcol3d__body{ padding:8px 7px 9px; display:flex; flex-direction:column; flex:1; text-align:center; }
            .bcol3d__title{ margin:0 0 4px; font-size:.68rem; font-weight:700; line-height:1.28; min-height:2.1em; }
            .bcol3d__title a{ color:#1f2230; text-decoration:none; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
            .bcol3d__title a:hover{ color:var(--primary); }
            .bcol3d__price{ display:flex; align-items:baseline; justify-content:center; gap:5px; flex-wrap:wrap; }
            .bcol3d__now{ font-size:.82rem; font-weight:800; color:#111; }
            .bcol3d__old{ font-size:.62rem; color:#9ca3af; text-decoration:line-through; }
            .bcol3d__save{ display:inline-flex; align-items:center; gap:4px; align-self:center; margin-top:5px; font-size:.55rem; font-weight:800; color:#16a34a; background:#e8f8ee; padding:2px 8px; border-radius:999px; }
            .bcol3d__btn{ position:relative; margin-top:8px; display:flex; align-items:center; justify-content:center; gap:5px; padding:7px 8px; border-radius:9px;
                background:linear-gradient(180deg,#2c2839 0%,#111 100%); color:#fff !important; font-size:.62rem; font-weight:700; text-decoration:none !important;
                border:1px solid rgba(255,255,255,.07);
                box-shadow:0 3px 0 #040406, 0 6px 9px -4px rgba(0,0,0,.5), inset 0 1px 0 rgba(255,255,255,.13);
                transform:translateY(0); transition:transform .12s ease, box-shadow .12s ease, filter .2s ease; touch-action:manipulation; }
            .bcol3d__btn:hover{ filter:brightness(1.13); transform:translateY(-1px);
                box-shadow:0 4px 0 #040406, 0 9px 13px -4px rgba(0,0,0,.55), inset 0 1px 0 rgba(255,255,255,.15); }
            .bcol3d__btn:active{ transform:translateY(2px);
                box-shadow:0 1px 0 #040406, 0 3px 6px -3px rgba(0,0,0,.5), inset 0 1px 0 rgba(255,255,255,.1); }
            .bcol3d__btn i{ font-size:.85rem; }
            @media (max-width:575px){
                .bcol3d__now{ font-size:.85rem; }
                .bcol3d__title{ font-size:.7rem; }
            }
            /* ===== Mobile: make the bundle cards & section as large as possible (2 per row) ===== */
            @media (max-width:767px){
                /* trim slide padding so each card uses the maximum available width */
                .bundle3d-slide{ padding:5px 4px; }
                /* enlarge the whole card */
                .bcol3d{ border-radius:16px; }
                .bcol3d__body{ padding:12px 10px 14px; }
                .bcol3d__title{ font-size:.92rem; line-height:1.3; min-height:2.4em; margin:0 0 6px; }
                .bcol3d__price{ gap:7px; }
                .bcol3d__now{ font-size:1.1rem; }
                .bcol3d__old{ font-size:.8rem; }
                .bcol3d__save{ font-size:.72rem; margin-top:7px; padding:3px 11px; }
                .bcol3d__btn{ margin-top:11px; padding:11px 10px; font-size:.82rem; border-radius:11px; }
                .bcol3d__btn i{ font-size:1.05rem; }
                .bcol3d__badge{ font-size:.78rem; padding:5px 11px; top:10px; left:10px; }
                .bcol3d__bag{ width:60px; }
                .bcol3d__bow{ width:52px; }
                /* enlarge the section shell so the bigger cards have more breathing room */
                .bundle-shell{ padding:3.75rem .75rem 3.75rem; border-radius:18px; }
            }
        </style>
        <section class="mb-4 mb-md-5 mt-4 mt-md-5 bundle-section-wrapper {{ $is_single_bundle_category ? 'bundle-single-desktop' : '' }}">
            <div class="container-fluid">
                <!-- Title Section -->
                @if($is_single_bundle_category)
                    @php
                        $sbCat = $group_product_categories->first();
                        $sbSlug = $sbCat->slug ?? \Illuminate\Support\Str::slug($sbCat->getTranslation('name'));
                    @endphp
                    <div class="text-center mb-4 mb-md-5" style="padding: 0 15px;">
                        <h2 class="featured-title ascolour-press-title mb-2" style="font-size: clamp(28px, 4vw, 40px); font-weight: 700; color: #111; letter-spacing: -0.5px;">
                            {{ $group_categories_title }}
                        </h2>
                        <p class="featured-subtitle text-muted mb-3" style="font-size: 15px; max-width: 600px; margin: 0 auto;">{{ $group_categories_subtitle }}</p>
                        <a href="{{ route('group_products.category', ['category_slug' => $sbSlug]) }}" class="discover3d-btn">
                            <span>{{ $group_categories_eyebrow }}</span>
                            <i class="las la-arrow-right"></i>
                        </a>
                    </div>
                @else
                    <div class="text-center mb-4 mb-md-5" style="padding: 0 15px;">
                        <span class="featured-eyebrow d-block text-uppercase text-muted mb-2" style="font-size: 12px; letter-spacing: 3px; font-weight: 600;">{{ $group_categories_eyebrow }}</span>
                        <h2 class="featured-title ascolour-press-title mb-2" style="font-size: clamp(28px, 4vw, 40px); font-weight: 700; color: #111; letter-spacing: -0.5px;">
                            {{ $group_categories_title }}
                        </h2>
                        <p class="featured-subtitle text-muted mb-0" style="font-size: 15px; max-width: 600px; margin: 0 auto;">{{ $group_categories_subtitle }}</p>
                    </div>
                @endif
                <!-- Categories Grid -->
                @if($is_single_bundle_category)
                    @php
                        $single_bundle = $group_product_categories->first();
                        $single_bundle_name = $single_bundle->getTranslation('name');
                        $single_bundle_slug = $single_bundle->slug ?? \Illuminate\Support\Str::slug($single_bundle_name);
                        if (isset($single_bundle->coverImage->file_name)) {
                            $single_bundle_image = my_asset($single_bundle->coverImage->file_name);
                        } elseif (isset($single_bundle->bannerImage->file_name)) {
                            $single_bundle_image = my_asset($single_bundle->bannerImage->file_name);
                        } else {
                            $single_bundle_image = static_asset('assets/img/placeholder.jpg');
                        }
                        $single_bundle_subtitle = $single_bundle->featured_subtitle ?? null;
                        $single_bundle_subcategory_count = $single_bundle->childrenCategories ? $single_bundle->childrenCategories->count() : 0;
                        $single_bundle_product_count = method_exists($single_bundle, 'groupProducts') ? $single_bundle->groupProducts()->count() : 0;
                        $single_bundle_brand_count = method_exists($single_bundle, 'brands') ? $single_bundle->brands()->count() : 0;

                        // Bundle collections inside this category (for the 3D carousel)
                        $single_bundle_collections = collect();
                        try {
                            if (method_exists($single_bundle, 'groupProducts')) {
                                $single_bundle_collections = $single_bundle->groupProducts()
                                    ->where('published', 1)->where('active', 1)
                                    ->with(['slots.slotItems.product'])->get();
                            }
                        } catch (\Throwable $e) {
                            $single_bundle_collections = collect();
                        }
                    @endphp

                    <div class="px-2 px-md-3">
                        <div class="bundle-shell">
                            <div class="bundle-shell__split" style="background-image:url('{{ $single_bundle_image }}');"></div>
                            @if ($single_bundle_collections->count() > 0)
                                <div class="bundle-shell__body">
                                    <div class="aiz-carousel bundle3d-carousel" data-items="4" data-xxl-items="4" data-xl-items="4"
                                        data-lg-items="4" data-md-items="3" data-sm-items="1" data-xs-items="1" data-arrows="true"
                                        data-dots="true" data-autoplay="false" data-infinite="true" data-gap="12">
                                        @foreach ($single_bundle_collections as $bundle)
                                            <div class="bundle3d-slide">
                                                @include('frontend.metro.partials.bundle_collection_3d_card', ['bundle' => $bundle])
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="px-2 px-md-3">
                        <div class="aiz-carousel" data-items="4" data-xxl-items="4" data-xl-items="3"
                            data-lg-items="3" data-md-items="2" data-sm-items="1" data-xs-items="1" data-arrows="true"
                            data-dots="false" data-autoplay="false" data-infinite="true" data-gap="20">
                            @foreach ($group_product_categories as $key => $category)
                                @php
                                    $category_name = $category->getTranslation('name');
                                    $category_slug = $category->slug ?? \Illuminate\Support\Str::slug($category_name);
                                    $cover_image = null;
                                    if (isset($category->coverImage->file_name)) {
                                        $cover_image = my_asset($category->coverImage->file_name);
                                    } elseif (isset($category->bannerImage->file_name)) {
                                        $cover_image = my_asset($category->bannerImage->file_name);
                                    } else {
                                        $cover_image = static_asset('assets/img/placeholder.jpg');
                                    }
                                    $featured_subtitle = $category->featured_subtitle ?? null;
                                @endphp
                                <div class="carousel-box px-2">
                                    <a href="{{ route('group_products.category', ['category_slug' => $category_slug]) }}" class="featured-category-card text-decoration-none">
                                        <div class="featured-card-container position-relative">
                                            <img src="{{ $cover_image }}"
                                                alt="{{ $category_name }}"
                                                class="featured-category-image"
                                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                            <div class="featured-overlay"></div>
                                            <div class="bundle-text-overlay">
                                                <h3 class="bundle-title">{{ $category_name }}</h3>
                                                @if($featured_subtitle)
                                                <div class="bundle-subtitle">{{ $featured_subtitle }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
        <script>
            (function() {
                let attempts = 0;
                const maxAttempts = 50;
                function initBundleAnimation() {
                    const section = document.querySelector('.bundle-section-wrapper');
                    if (!section) {
                        attempts++;
                        if (attempts < maxAttempts) {
                            setTimeout(initBundleAnimation, 100);
                        }
                        return;
                    }
                    if (section.dataset.observerInit) {
                        return;
                    }
                    section.dataset.observerInit = 'true';
                    if ('IntersectionObserver' in window) {
                        const observer = new IntersectionObserver(function(entries) {
                            entries.forEach(function(entry) {
                                if (entry.isIntersecting) {
                                    entry.target.classList.add('animate-in');
                                } else {
                                    entry.target.classList.remove('animate-in');
                                }
                            });
                        }, {
                            threshold: 0.15,
                            rootMargin: '0px 0px -50px 0px'
                        });
                        observer.observe(section);
                    }
                }
                initBundleAnimation();
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initBundleAnimation);
                }
            })();
        </script>
    @endif

    <style>
        /* Home banners (1/2/3): title inside image, no shadow, underline, slightly higher position */
        .home-banner-slide-wrapper{
            position: relative;
            overflow: hidden;
        }
        .home-banner-text-overlay{
            position: absolute;
            top: 84%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            z-index: 2;
            width: 90%;
            max-width: 800px;
        }
        .home-banner-title{
            font-weight: 700;
            color: #fff;
            margin: 0;
            line-height: 1.2;
            /* White text with black outline (like a white "C" with black stroke) */
            -webkit-text-stroke: 1.5px #000;
            text-stroke: 1.5px #000;
            paint-order: stroke fill;
            text-shadow: none;
            display: inline-block;
            position: relative;
            padding-bottom: 0.35rem;
        }
        .home-banner-title::after{
            content: '';
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: clamp(40px, 10vw, 90px);
            height: 2px;
            background: currentColor;
            opacity: 0.95;
        }
        @media (max-width: 767px){
            .home-banner-text-overlay{
                width: 95%;
                top: 82%;
            }
        }
    </style>

    <!-- Banner section 1 (category-shop, same concept as Featured Categories) -->
    @if(isset($banner1_categories) && $banner1_categories->count() > 0)
        @php
            $banner1_eyebrow = get_setting('metro_banner1_eyebrow', null, $lang) ?: translate('Explore');
            $banner1_title = get_setting('metro_banner1_title', null, $lang) ?: translate('Shop by Category');
            $banner1_subtitle = get_setting('metro_banner1_subtitle', null, $lang) ?: translate('Browse our curated collections');
        @endphp
        @include('frontend.metro.partials.category_shop_section', [
            'sectionId' => 'banner1-catshop',
            'categories' => $banner1_categories,
            'products' => $banner1_category_products,
            'activeCategory' => $banner1_active_category,
            'eyebrow' => $banner1_eyebrow,
            'title' => $banner1_title,
            'subtitle' => $banner1_subtitle,
        ])
    @endif

    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }
        
        /* Press section animations */
        .press-section-wrapper:not(.animate-in) .ascolour-press-eyebrow,
        .press-section-wrapper:not(.animate-in) .ascolour-press-title,
        .press-section-wrapper:not(.animate-in) .ascolour-press-subtitle {
            opacity: 0;
        }
        .press-section-wrapper.animate-in .ascolour-press-eyebrow {
            animation: slideInLeft 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.05s both;
            opacity: 1;
        }
        .press-section-wrapper.animate-in .ascolour-press-title {
            animation: scaleIn 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both;
            opacity: 1;
        }
        .press-section-wrapper.animate-in .ascolour-press-subtitle {
            animation: slideInRight 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.2s both;
            opacity: 1;
        }

        /* Slider animation */
        .press-section-wrapper:not(.animate-in) .ascolour-press-slider {
            opacity: 0;
            transform: translateY(30px);
        }
        .press-section-wrapper.animate-in .ascolour-press-slider {
            animation: fadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.26s both;
            opacity: 1;
        }
    </style>
    
    {{-- The "BOTTOM COLLECTION" heading was moved to Banner 2 (category-shop) to remove the duplicate header.
         This section now renders only the image slider, and only when slider images are configured. --}}
    @if (get_setting('home_slider_images', null, $lang) != null)
        <section class="ascolour-press-hero press-section-wrapper">
            @php
                $decoded_slider_images = json_decode(get_setting('home_slider_images', null, $lang), true);
                $sliders = get_slider_images($decoded_slider_images);
                $home_slider_links = get_setting('home_slider_links', null, $lang);
            @endphp
            @if(count($sliders))
                <div class="ascolour-press-slider">
                    <div class="aiz-carousel dots-inside-bottom" data-items="1" data-fade="true" data-autoplay="true" data-infinite="true">
                        @foreach ($sliders as $key => $slider)
                            @php
                                $slideLink = isset(json_decode($home_slider_links, true)[$key]) ? json_decode($home_slider_links, true)[$key] : '';
                                
                                // Try to extract category name from URL
                                $displayTitle = null;
                                
                                // If link is set, try to extract category from URL
                                if (!empty($slideLink)) {
                                    // Parse URL to get path
                                    $urlPath = parse_url($slideLink, PHP_URL_PATH);
                                    
                                    // Check if it's a category URL (contains /category/)
                                    if ($urlPath && strpos($urlPath, '/category/') !== false) {
                                        // Extract category slug (everything after /category/)
                                        $categorySlug = trim(substr($urlPath, strpos($urlPath, '/category/') + 10), '/');
                                        
                                        // Look up category by slug
                                        if (!empty($categorySlug)) {
                                            $category = \App\Models\Category::where('slug', $categorySlug)->first();
                                            if ($category) {
                                                $displayTitle = $category->getTranslation('name');
                                            } else {
                                                // Fallback to slug formatted nicely
                                                $displayTitle = ucwords(str_replace(['-', '_'], ' ', $categorySlug));
                                            }
                                        }
                                    }
                                }
                            @endphp
                            <!-- <div class="ascolour-press-slide">
                                <a href="{{ $slideLink }}">
                                    <img src="{{ $slider ? my_asset($slider->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                        alt="{{ env('APP_NAME') }} press hero"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                </a>
                            </div> -->
                            <div class="carousel-box position-relative">
                                <a href="{{ isset(json_decode($home_slider_links, true)[$key]) ? json_decode($home_slider_links, true)[$key] : '' }}">
                                    <!-- Image -->
                                    <div class="d-block mw-100 img-fit overflow-hidden h-180px h-md-320px h-lg-460px h-xl-553px overflow-hidden">
                                        <img class="img-fit h-100 m-auto has-transition ls-is-cached lazyloaded"
                                        src="{{ $slider ? my_asset($slider->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                        alt="{{ env('APP_NAME') }} promo"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                    </div>
                                </a>
                                @if($displayTitle)
                                    <div class="banner1-text-overlay">
                                        <h4 class="banner1-title">{{ $displayTitle }}</h4>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    @endif
    <script>
        (function() {
            let attempts = 0;
            const maxAttempts = 50;
            
            function initPressAnimation() {
                const section = document.querySelector('.press-section-wrapper');
                
                if (!section) {
                    attempts++;
                    if (attempts < maxAttempts) {
                        setTimeout(initPressAnimation, 100);
                    }
                    return;
                }
                
                if (section.dataset.observerInit) {
                    return;
                }
                
                section.dataset.observerInit = 'true';
                
                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver(function(entries) {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('animate-in');
                            } else {
                                entry.target.classList.remove('animate-in');
                            }
                        });
                    }, {
                        threshold: 0.15,
                        rootMargin: '0px 0px -50px 0px'
                    });
                    
                    observer.observe(section);
                }
            }
            
            initPressAnimation();
            
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initPressAnimation);
            }
        })();
    </script>

    <!-- Featured Products -->
    <div id="section_featured" class="pt-2 pt-md-3" style="background: #f5f5fa;">

    </div>

    @if (addon_is_activated('preorder'))

        <!-- Preorder Banner 1 -->
        @php $homepreorder_banner_1Images = get_setting('home_preorder_banner_1_images', null, $lang);   @endphp
        @if ($homepreorder_banner_1Images != null)
            <div class="mb-2 mb-md-3 mt-2 mt-md-3">
                <div class="">
                    @php
                        $banner_2_imags = json_decode($homepreorder_banner_1Images);
                        $data_md = count($banner_2_imags) >= 2 ? 2 : 1;
                        $home_preorder_banner_1_links = get_setting('home_preorder_banner_1_links', null, $lang);
                    @endphp
                    <div class="aiz-carousel gutters-16 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15"
                        data-items="{{ count($banner_2_imags) }}" data-xxl-items="{{ count($banner_2_imags) }}"
                        data-xl-items="{{ count($banner_2_imags) }}" data-lg-items="{{ $data_md }}"
                        data-md-items="{{ $data_md }}" data-sm-items="1" data-xs-items="1" data-arrows="true"
                        data-dots="false">
                        @foreach ($banner_2_imags as $key => $value)
                            <div class="carousel-box overflow-hidden hov-scale-img">
                                <a href="{{ isset(json_decode($home_preorder_banner_1_links, true)[$key]) ? json_decode($home_preorder_banner_1_links, true)[$key] : '' }}"
                                    class="d-block text-reset overflow-hidden">
                                    <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                        data-src="{{ uploaded_asset($value) }}" alt="{{ env('APP_NAME') }} promo"
                                        class="img-fluid lazyload w-100 has-transition"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif


        <!-- Featured Preorder Products -->
        <div id="section_featured_preorder_products">

        </div>
    @endif

    <!-- Banner Section 2 (category-shop, same concept as Featured Categories) -->
    @if(isset($banner2_categories) && $banner2_categories->count() > 0)
        @php
            // Use the former "press" section heading ("BOTTOM COLLECTION") here so there is a single header.
            $banner2_eyebrow = get_setting('metro_press_eyebrow', null, $lang) ?: translate('Established in Bangladesh, 2018');
            $banner2_title = get_setting('metro_press_title', null, $lang) ?: translate('Vibes | Premium Blanks | Built to Last');
            $banner2_subtitle = get_setting('metro_press_subtitle', null, $lang) ?: translate('The global leader in premium blank apparel');
        @endphp
        @include('frontend.metro.partials.category_shop_section', [
            'sectionId' => 'banner2-catshop',
            'categories' => $banner2_categories,
            'products' => $banner2_category_products,
            'activeCategory' => $banner2_active_category,
            'eyebrow' => $banner2_eyebrow,
            'title' => $banner2_title,
            'subtitle' => $banner2_subtitle,
        ])
    @endif

    <!-- Best Selling  -->
    <div id="section_best_selling">

    </div>

    <!-- New Products -->
    <div id="section_newest">

    </div>

    <!-- Banner Section 3 -->
    @php $homeBanner3Images = get_setting('home_banner3_images', null, $lang);   @endphp
    @if ($homeBanner3Images != null)
        <div class="mb-2 mb-md-3 mt-2 mt-md-3">
            <div class="">
                @php
                    $banner_3_imags = json_decode($homeBanner3Images);
                    $data_md = count($banner_3_imags) >= 2 ? 2 : 1;
                    $home_banner3_links = get_setting('home_banner3_links', null, $lang);
                    $home_banner3_titles = get_setting('home_banner3_titles', null, $lang);
                    $banner_3_titles = json_decode($home_banner3_titles, true) ?? [];
                @endphp
                <div class="aiz-carousel gutters-16 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15"
                    data-items="{{ count($banner_3_imags) }}" data-xxl-items="{{ count($banner_3_imags) }}"
                    data-xl-items="{{ count($banner_3_imags) }}" data-lg-items="{{ $data_md }}"
                    data-md-items="{{ $data_md }}" data-sm-items="1" data-xs-items="1" data-arrows="true"
                    data-dots="false">
                    @foreach ($banner_3_imags as $key => $value)
                        @php
                            $bannerLink = isset(json_decode($home_banner3_links, true)[$key]) ? json_decode($home_banner3_links, true)[$key] : '';
                            $displayTitle = isset($banner_3_titles[$key]) && !empty($banner_3_titles[$key]) ? $banner_3_titles[$key] : null;

                            if (!$displayTitle && !empty($bannerLink)) {
                                $path = parse_url($bannerLink, PHP_URL_PATH);
                                $slug = trim(basename($path), '/');
                                if (!empty($slug)) {
                                    $category = \App\Models\Category::where('slug', $slug)->first();
                                    if ($category) {
                                        $displayTitle = $category->getTranslation('name', $lang, false);
                                    } else {
                                        $displayTitle = ucfirst(str_replace('-', ' ', $slug));
                                    }
                                }
                            }
                        @endphp
                        <div class="carousel-box overflow-hidden hov-scale-img position-relative">
                            <a href="{{ $bannerLink }}"
                                class="d-block text-reset overflow-hidden position-relative home-banner-slide-wrapper">
                                <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                    data-src="{{ uploaded_asset($value) }}" alt="{{ env('APP_NAME') }} promo"
                                    class="img-fluid lazyload w-100 has-transition"
                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">

                                @if($displayTitle)
                                    <div class="home-banner-text-overlay">
                                        <h4 class="home-banner-title">{{ $displayTitle }}</h4>
                                    </div>
                                @endif
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Auction Product -->
    @if (addon_is_activated('auction'))
        <div id="auction_products">

        </div>
    @endif

    <!-- Fashion Coupon Section -->
    @php
        $coupon_count = \App\Models\Coupon::where('status', 1)->count();
    @endphp
    @if (get_setting('coupon_system') == 1 && $coupon_count > 0)
        <style>
            @keyframes couponSlideInLeft {
                from { opacity: 0; transform: translateX(-40px); }
                to { opacity: 1; transform: translateX(0); }
            }
            @keyframes couponFadeInUp {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes couponSlideInRight {
                from { opacity: 0; transform: translateX(40px); }
                to { opacity: 1; transform: translateX(0); }
            }
            @keyframes couponScaleIn {
                from { opacity: 0; transform: scale(0.9); }
                to { opacity: 1; transform: scale(1); }
            }
            @keyframes couponImageReveal {
                from { opacity: 0; transform: scale(0.8) rotate(-5deg); }
                to { opacity: 1; transform: scale(1) rotate(0deg); }
            }
            @keyframes couponCardEntry {
                from { opacity: 0; transform: translateY(20px) scale(0.95); }
                to { opacity: 1; transform: translateY(0) scale(1); }
            }
            
            .fashion-coupon-section-wrapper:not(.animate-in) .fashion-coupon-card {
                opacity: 0;
                transform: translateY(20px) scale(0.95);
            }
            
            .fashion-coupon-section-wrapper.animate-in .fashion-coupon-card {
                animation: couponCardEntry 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
            }

            .fashion-coupon-section-wrapper:not(.animate-in) .fashion-coupon-tag,
            .fashion-coupon-section-wrapper:not(.animate-in) .fashion-coupon-heading,
            .fashion-coupon-section-wrapper:not(.animate-in) .fashion-coupon-text,
            .fashion-coupon-section-wrapper:not(.animate-in) .fashion-coupon-btn,
            .fashion-coupon-section-wrapper:not(.animate-in) .fashion-coupon-img {
                opacity: 0;
            }

            .fashion-coupon-section-wrapper.animate-in .fashion-coupon-tag {
                animation: couponSlideInLeft 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.1s both;
            }

            .fashion-coupon-section-wrapper.animate-in .fashion-coupon-heading {
                animation: couponFadeInUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
            }

            .fashion-coupon-section-wrapper.animate-in .fashion-coupon-text {
                animation: couponSlideInRight 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.26s both;
            }

            .fashion-coupon-section-wrapper.animate-in .fashion-coupon-btn {
                animation: couponScaleIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) 0.34s both;
            }

            .fashion-coupon-section-wrapper.animate-in .fashion-coupon-img {
                animation: couponImageReveal 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s both;
            }
            
            .fashion-coupon-wrapper {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 15px;
            }
            
            .fashion-coupon-card {
                position: relative;
                overflow: hidden;
                background: {{ get_setting('cupon_background_color', '#1a1a1a') }};
                border-radius: 16px;
                box-shadow: 0 8px 32px rgba(0,0,0,0.12);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }
            
            .fashion-coupon-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 12px 48px rgba(0,0,0,0.18);
            }
            
            .fashion-coupon-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                align-items: center;
                min-height: 280px;
            }
            
            .fashion-coupon-content {
                padding: 2.5rem 3rem;
            }
            
            .fashion-coupon-tag {
                display: inline-block;
                font-size: 0.75rem;
                font-weight: 600;
                letter-spacing: 2px;
                text-transform: uppercase;
                color: rgba(255, 255, 255, 0.7);
                margin-bottom: 0.75rem;
            }
            
            .fashion-coupon-heading {
                font-size: clamp(1.5rem, 3vw, 2.25rem);
                font-weight: 700;
                color: #fff;
                margin-bottom: 0.5rem;
                line-height: 1.2;
            }
            
            .fashion-coupon-text {
                font-size: 0.95rem;
                color: rgba(255, 255, 255, 0.8);
                margin-bottom: 1.75rem;
                line-height: 1.5;
            }
            
            .fashion-coupon-btn {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.75rem 1.75rem;
                background: #fff;
                color: {{ get_setting('cupon_background_color', '#1a1a1a') }};
                border-radius: 8px;
                font-weight: 600;
                font-size: 0.9rem;
                text-decoration: none;
                transition: all 0.3s ease;
            }
            
            .fashion-coupon-btn:hover {
                transform: translateX(4px);
                background: rgba(255, 255, 255, 0.95);
                color: {{ get_setting('cupon_background_color', '#1a1a1a') }};
                text-decoration: none;
            }
            
            .fashion-coupon-btn svg {
                transition: transform 0.3s ease;
            }
            
            .fashion-coupon-btn:hover svg {
                transform: translateX(4px);
            }
            
            .fashion-coupon-image-container {
                position: relative;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem;
            }
            
            .fashion-coupon-img {
                max-width: 100%;
                max-height: 240px;
                object-fit: contain;
                filter: drop-shadow(0 4px 12px rgba(0,0,0,0.15));
            }
            
            @media (max-width: 768px) {
                .fashion-coupon-grid {
                    grid-template-columns: 1fr;
                    min-height: auto;
                }
                
                .fashion-coupon-content {
                    padding: 2rem 1.5rem;
                    text-align: center;
                }
                
                .fashion-coupon-image-container {
                    padding: 1.5rem;
                }
                
                .fashion-coupon-img {
                    max-height: 180px;
                }
                
                .fashion-coupon-heading {
                    font-size: 1.5rem;
                }
            }
        </style>
        
        <div class="mt-2 mt-md-3 mb-2 mb-md-3 fashion-coupon-section-wrapper">
            <div class="fashion-coupon-wrapper">
                <div class="fashion-coupon-card">
                    <div class="fashion-coupon-grid">
                        <div class="fashion-coupon-content">
                            <div class="fashion-coupon-tag">{{ translate('Special Offer') }}</div>
                            <h2 class="fashion-coupon-heading">{{ translate(get_setting('cupon_title')) }}</h2>
                            <p class="fashion-coupon-text">{{ translate(get_setting('cupon_subtitle')) }}</p>
                            <a href="{{ route('coupons.all') }}" class="fashion-coupon-btn">
                                {{ translate('View All Coupons') }}
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <path d="M6 3l5 5-5 5"/>
                                </svg>
                            </a>
                        </div>
                        <div class="fashion-coupon-image-container">
                            <img class="fashion-coupon-img" 
                                src="{{ uploaded_asset(get_setting('coupon_background_image', null, $lang)) }}"
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/coupon.svg') }}';"
                                alt="{{ translate('Exclusive Offers') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <script>
            (function() {
                let attempts = 0;
                const maxAttempts = 50;
                
                function initCouponAnimation() {
                    const section = document.querySelector('.fashion-coupon-section-wrapper');
                    
                    if (!section) {
                        attempts++;
                        if (attempts < maxAttempts) {
                            setTimeout(initCouponAnimation, 100);
                        }
                        return;
                    }
                    
                    if (section.dataset.observerInit) {
                        return;
                    }
                    
                    section.dataset.observerInit = 'true';
                    
                    if ('IntersectionObserver' in window) {
                        const observer = new IntersectionObserver(function(entries) {
                            entries.forEach(function(entry) {
                                if (entry.isIntersecting) {
                                    entry.target.classList.add('animate-in');
                                } else {
                                    entry.target.classList.remove('animate-in');
                                }
                            });
                        }, {
                            threshold: 0.2,
                            rootMargin: '0px 0px -50px 0px'
                        });
                        
                        observer.observe(section);
                    }
                }
                
                initCouponAnimation();
                
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initCouponAnimation);
                }
            })();
        </script>
    @endif

    <!-- Category wise Products -->
    <div id="section_home_categories" style="background: #f5f5fa;">

    </div>

    @if (addon_is_activated('preorder'))
        <!-- Newest Preorder Products -->
        @include('preorder.frontend.home_page.newest_preorder')
    @endif

    <!-- Classified Product -->
    @if (get_setting('classified_product') == 1)
        @php
            $classified_products = get_home_page_classified_products(6);
        @endphp
        @if (count($classified_products) > 0)
            <section class="mb-2 mb-md-3 mt-3 mt-md-5">
                <div class="">
                    <!-- Top Section -->
                    <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                        <!-- Title -->
                        <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                            <span class="">{{ translate('Classified Ads') }}</span>
                        </h3>
                        <!-- Links -->
                        <div class="d-flex">
                            <a class="text-blue fs-10 fs-md-12 fw-700 hov-text-primary animate-underline-primary"
                                href="{{ route('customer.products') }}">{{ translate('View All Products') }}</a>
                        </div>
                    </div>
                    <!-- Banner -->
                    @php
                        $classifiedBannerImage = get_setting('classified_banner_image', null, $lang);
                        $classifiedBannerImageSmall = get_setting('classified_banner_image_small', null, $lang);
                    @endphp
                    @if ($classifiedBannerImage != null || $classifiedBannerImageSmall != null)
                        <div class="mb-3 overflow-hidden hov-scale-img d-none d-md-block">
                            <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                data-src="{{ uploaded_asset($classifiedBannerImage) }}"
                                alt="{{ env('APP_NAME') }} promo" class="lazyload img-fit h-100 has-transition"
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                        </div>
                        <div class="mb-3 overflow-hidden hov-scale-img d-md-none">
                            <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                data-src="{{ $classifiedBannerImageSmall != null ? uploaded_asset($classifiedBannerImageSmall) : uploaded_asset($classifiedBannerImage) }}"
                                alt="{{ env('APP_NAME') }} promo" class="lazyload img-fit h-100 has-transition"
                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                        </div>
                    @endif
                    <!-- Products Section -->
                    <div class="bg-white pt-3">
                        <div class="row no-gutters border-top border-left">
                            @foreach ($classified_products as $key => $classified_product)
                                <div
                                    class="col-xl-4 col-md-6 border-right border-bottom has-transition hov-shadow-out z-1">
                                    <div class="aiz-card-box p-2 has-transition bg-white">
                                        <div class="row hov-scale-img">
                                            <div class="col-4 col-md-5 mb-3 mb-md-0">
                                                <a href="{{ route('customer.product', $classified_product->slug) }}"
                                                    class="d-block overflow-hidden h-auto h-md-150px text-center">
                                                    <img class="img-fluid lazyload mx-auto has-transition"
                                                        src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                                        data-src="{{ isset($classified_product->thumbnail->file_name) ? my_asset($classified_product->thumbnail->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                                        alt="{{ $classified_product->getTranslation('name') }}"
                                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                                </a>
                                            </div>
                                            <div class="col">
                                                <h3
                                                    class="fw-400 fs-14 text-dark text-truncate-2 lh-1-4 mb-3 h-35px d-none d-sm-block">
                                                    <a href="{{ route('customer.product', $classified_product->slug) }}"
                                                        class="d-block text-reset hov-text-primary">{{ $classified_product->getTranslation('name') }}</a>
                                                </h3>
                                                <div class="fs-14 mb-3">
                                                    <span
                                                        class="text-secondary">{{ $classified_product->user ? $classified_product->user->name : '' }}</span><br>
                                                    <span
                                                        class="fw-700 text-primary">{{ single_price($classified_product->unit_price) }}</span>
                                                </div>
                                                @if ($classified_product->conditon == 'new')
                                                    <span
                                                        class="badge badge-inline badge-soft-info fs-13 fw-700 px-3 py-2 text-info"
                                                        style="border-radius: 20px;">{{ translate('New') }}</span>
                                                @elseif($classified_product->conditon == 'used')
                                                    <span
                                                        class="badge badge-inline badge-soft-secondary-base fs-13 fw-700 px-3 py-2 text-danger"
                                                        style="border-radius: 20px;">{{ translate('Used') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endif

    <!-- Top Sellers -->
    @if (get_setting('vendor_system_activation') == 1)
        @php
            $best_selers = get_best_sellers(10);
        @endphp
        @if (count($best_selers) > 0)
        <section class="mb-2 mb-md-3 mt-2 mt-md-3">
            <div class="">
                <!-- Top Section -->
                <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                    <!-- Title -->
                    <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                        <span class="pb-3">{{ translate('Top Sellers') }}</span>
                    </h3>
                    <!-- Links -->
                    <div class="d-flex">
                        <a class="text-blue fs-10 fs-md-12 fw-700 hov-text-primary animate-underline-primary"
                            href="{{ route('sellers') }}">{{ translate('View All Sellers') }}</a>
                    </div>
                </div>
                <!-- Sellers Section -->
                <div class="aiz-carousel arrow-x-0 arrow-inactive-none" data-items="5" data-xxl-items="5"
                    data-xl-items="4" data-lg-items="3.4" data-md-items="2.5" data-sm-items="2" data-xs-items="1.4"
                    data-arrows="true" data-dots="false">
                    @foreach ($best_selers as $key => $seller)
                        @if ($seller->user != null)
                            <div
                                class="carousel-box h-100 position-relative text-center border-right border-top border-bottom @if ($key == 0) border-left @endif has-transition hov-animate-outline">
                                <div class="position-relative px-3" style="padding-top: 2rem; padding-bottom:2rem;">
                                    <!-- Shop logo & Verification Status -->
                                    <div class="mx-auto size-100px size-md-120px">
                                        <a href="{{ route('shop.visit', $seller->slug) }}"
                                            class="d-flex mx-auto justify-content-center align-item-center size-100px size-md-120px border overflow-hidden hov-scale-img"
                                            tabindex="0"
                                            style="border: 1px solid #e5e5e5; border-radius: 50%; box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.06);">
                                            <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                                data-src="{{ uploaded_asset($seller->logo) }}" alt="{{ $seller->name }}"
                                                class="img-fit lazyload has-transition"
                                                onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                        </a>
                                    </div>
                                    <!-- Shop name -->
                                    <h2 class="fs-14 fw-700 text-dark text-truncate-2 h-40px mt-3 mt-md-4 mb-0 mb-md-3">
                                        <a href="{{ route('shop.visit', $seller->slug) }}"
                                            class="text-reset hov-text-primary" tabindex="0">{{ $seller->name }}</a>
                                    </h2>
                                    <!-- Shop Rating -->
                                    <div class="rating rating-mr-2 text-dark mb-3">
                                        {{ renderStarRating($seller->rating) }}
                                        <span class="opacity-60 fs-14">({{ $seller->num_of_reviews }}
                                            {{ translate('Reviews') }})</span>
                                    </div>
                                    <!-- Visit Button -->
                                    <a href="{{ route('shop.visit', $seller->slug) }}" class="btn-visit">
                                        <span class="circle" aria-hidden="true">
                                            <span class="icon arrow"></span>
                                        </span>
                                        <span class="button-text">{{ translate('Visit Store') }}</span>
                                    </a>
                                    @if ($seller->verification_status == 1)
                                        <span class="absolute-top-right mr-2rem">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="31.999" height="48.001" viewBox="0 0 31.999 48.001">
                                                <g id="Group_25062" data-name="Group 25062" transform="translate(-532 -1033.999)">
                                                <path id="Union_3" data-name="Union 3" d="M1937,12304h16v14Zm-16,0h16l-16,14Zm0,0v-34h32v34Z" transform="translate(-1389 -11236)" fill="#85b567"/>
                                                <path id="Union_5" data-name="Union 5" d="M1921,12280a10,10,0,1,1,10,10A10,10,0,0,1,1921,12280Zm1,0a9,9,0,1,0,9-9A9.011,9.011,0,0,0,1922,12280Zm1,0a8,8,0,1,1,8,8A8.009,8.009,0,0,1,1923,12280Zm4.26-1.033a.891.891,0,0,0-.262.636.877.877,0,0,0,.262.632l2.551,2.551a.9.9,0,0,0,.635.266.894.894,0,0,0,.639-.266l4.247-4.244a.9.9,0,0,0-.639-1.542.893.893,0,0,0-.635.266l-3.612,3.608-1.912-1.906a.89.89,0,0,0-1.274,0Z" transform="translate(-1383 -11226)" fill="#fff"/>
                                                </g>
                                            </svg>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
        @endif
    @endif

    </div>{{-- /.custom-container.bg-light (opened above; was unclosed, which nested footer + mobile bottom-nav inside it) --}}

    {{-- ===== Cinematic scroll-reveal for home sections (motion only, design unchanged) ===== --}}
    <style>
        .vibes-reveal { opacity: 0; transform: translateY(46px); }
        .vibes-reveal.is-revealed {
            opacity: 1;
            transform: none;
            transition: opacity .9s ease, transform .9s cubic-bezier(.22, 1, .36, 1);
        }
        @media (prefers-reduced-motion: reduce) {
            .vibes-reveal, .vibes-reveal.is-revealed { opacity: 1 !important; transform: none !important; transition: none !important; }
        }
    </style>
    <script>
    (function () {
        if (!('IntersectionObserver' in window)) return;

        // Wrappers that already run their own entrance animation — never touch these.
        var SKIP_SELF = '.featured-section-wrapper, .bundle-section-wrapper, .press-section-wrapper, .fashion-coupon-section-wrapper';
        var SKIP_TAGS = { SCRIPT: 1, STYLE: 1, LINK: 1, TEMPLATE: 1, FOOTER: 1, NAV: 1, HEADER: 1 };

        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

        function reveal(el) {
            if (!el || el.nodeType !== 1 || el.dataset.vibesReveal) return;
            el.dataset.vibesReveal = '1';
            el.classList.add('vibes-reveal');
            io.observe(el);
        }

        function skippable(el) {
            if (SKIP_TAGS[el.tagName]) return true;
            var cls = (el.className && el.className.toString) ? el.className.toString() : '';
            return /footer|copyright|back-to-top|floating|smart-scroll/i.test(cls);
        }

        function init() {
            var container = document.querySelector('.custom-container.bg-light');
            if (!container) return;

            // Static, server-rendered top-level sections.
            Array.prototype.forEach.call(container.children, function (el) {
                if (el.nodeType !== 1 || skippable(el)) return;
                if (el.matches && el.matches(SKIP_SELF)) return;             // self-animating section
                if (el.querySelector && el.querySelector(SKIP_SELF)) return; // wraps a self-animating section
                if (!el.querySelector('img, section, .aiz-carousel, .row, h2, h3') && !el.textContent.trim()) return; // empty/ajax shell
                reveal(el);
            });

            // Ajax-filled sections: reveal their content the moment it is injected.
            ['todays_deal', 'section_featured', 'section_featured_preorder_products',
             'section_best_selling', 'section_newest', 'section_home_categories', 'auction_products'
            ].forEach(function (id) {
                var host = document.getElementById(id);
                if (!host) return;
                Array.prototype.forEach.call(host.children, reveal);
                new MutationObserver(function (muts) {
                    muts.forEach(function (m) {
                        Array.prototype.forEach.call(m.addedNodes, function (n) { reveal(n); });
                    });
                }).observe(host, { childList: true });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })();
    </script>

@endsection

