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
            animation: titleFade 0.5s ease-out, titlePulse 1.5s ease-in-out infinite;
            display: inline-block;
        }
        
        .flash-sale-badge {
            position: relative;
            overflow: hidden;
        }
        
        .flash-sale-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: shine 2s infinite;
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
                            <i class="las la-bolt" style="font-size: 20px; vertical-align: middle; animation: pulse 1.5s infinite;"></i> 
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
        @php
            // Sort featured categories by updated_at ascending (oldest first)
            $featured_categories = $featured_categories->sortBy('updated_at');
        @endphp
        <style>
            @keyframes magneticPulse {
                0%, 100% { box-shadow: 0 4px 20px rgba(0,0,0,0.15), 0 0 0 1px rgba(0,0,0,0.05); }
                50% { box-shadow: 0 20px 60px rgba(0,0,0,0.25), 0 0 0 2px rgba(0,0,0,0.15), 0 0 40px rgba(99, 102, 241, 0.3); }
            }
            @keyframes shine {
                0% { transform: translateX(-100%) translateY(-100%) rotate(30deg); opacity: 0; }
                50% { opacity: 0.8; }
                100% { transform: translateX(200%) translateY(200%) rotate(30deg); opacity: 0; }
            }
            @keyframes badgePulse {
                0%, 100% { transform: scale(1) rotate(0deg); }
                25% { transform: scale(1.08) rotate(-2deg); }
                75% { transform: scale(1.08) rotate(2deg); }
            }
            @keyframes cornerAccent {
                0%, 100% { opacity: 0.4; transform: scale(0.8) rotate(0deg); }
                50% { opacity: 1; transform: scale(1.2) rotate(90deg); }
            }
            @keyframes shimmer {
                0% { background-position: -200% center; }
                100% { background-position: 200% center; }
            }
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
            }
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
            
            /* Featured section header animations */
            .featured-section-wrapper.animate-in .featured-eyebrow {
                animation: slideInLeft 0.6s ease-out 0.12s both;
                opacity: 1;
            }
            .featured-section-wrapper.animate-in .featured-title {
                animation: fadeInUp 0.6s ease-out 0.22s both;
                opacity: 1;
            }
            .featured-section-wrapper.animate-in .featured-subtitle {
                animation: slideInRight 0.6s ease-out 0.32s both;
                opacity: 1;
            }
            
            /* Featured category cards animations */
            .featured-section-wrapper.animate-in .carousel-box {
                animation: fadeInUp 0.35s ease-out both;
                opacity: 1;
            }
            .featured-section-wrapper.animate-in .carousel-box:nth-child(1) { animation-delay: 0.5s; }
            .featured-section-wrapper.animate-in .carousel-box:nth-child(2) { animation-delay: 0.6s; }
            .featured-section-wrapper.animate-in .carousel-box:nth-child(3) { animation-delay: 0.7s; }
            .featured-section-wrapper.animate-in .carousel-box:nth-child(4) { animation-delay: 0.8s; }
            .featured-section-wrapper.animate-in .carousel-box:nth-child(5) { animation-delay: 0.9s; }
            .featured-section-wrapper.animate-in .carousel-box:nth-child(6) { animation-delay: 1s; }
            
            .featured-category-card {
                display: block;
                text-decoration: none;
            }
            .featured-card-container {
                position: relative;
                overflow: hidden;
                border-radius: 0;
                width: 100%;
                height: auto;
                aspect-ratio: 4 / 5;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            }
            .featured-category-card:hover .featured-card-container {
                transform: translateY(-8px);
                box-shadow: 0 12px 40px rgba(0,0,0,0.2);
                transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .featured-category-image {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center;
                transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .featured-category-card:hover .featured-category-image {
                transform: scale(1.08);
            }
            .featured-overlay {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.1) 40%, rgba(0,0,0,0.7) 100%);
                z-index: 1;
                transition: background 0.2s ease;
            }
            .featured-category-card:hover .featured-overlay {
                background: linear-gradient(to bottom, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.2) 40%, rgba(0,0,0,0.85) 100%);
            }
            .featured-top-badge {
                position: absolute;
                top: 20px;
                left: 20px;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 8px 16px;
                background: rgba(255, 255, 255, 0.95);
                border-radius: 8px;
                font-size: 11px;
                font-weight: 600;
                color: #333;
                z-index: 2;
                transition: all 0.3s ease;
            }
            .featured-badge-dot {
                color: #999;
            }
            .featured-category-card:hover .featured-top-badge {
                background: rgba(255, 255, 255, 1);
                transform: translateY(-2px);
                transition: all 0.15s ease;
            }
            .featured-category-pill {
                position: absolute;
                top: 50%;
                left: 20px;
                transform: translateY(-50%);
                display: inline-block;
                padding: 10px 20px;
                background: rgba(0, 0, 0, 0.85);
                border-radius: 8px;
                font-size: 13px;
                font-weight: 700;
                color: #fff;
                text-transform: capitalize;
                letter-spacing: 0.5px;
                z-index: 2;
                transition: all 0.4s ease;
            }
            .featured-category-card:hover .featured-category-pill {
                background: rgba(0, 0, 0, 0.95);
                padding: 12px 24px;
                letter-spacing: 1px;
                transition: all 0.15s ease;
            }
            .featured-bottom-content {
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                padding: 24px;
                z-index: 2;
            }
            .featured-main-title {
                font-size: clamp(18px, 2.2vw, 26px);
                font-weight: 700;
                color: #fff;
                line-height: 1.3;
                margin: 0;
                letter-spacing: -0.3px;
                transition: all 0.4s ease;
            }
            .featured-category-card:hover .featured-main-title {
                transform: translateY(-4px);
                letter-spacing: 0px;
                transition: all 0.15s ease;
            }
            
            /* Featured text overlay - same as bundle */
            .featured-text-overlay {
                position: absolute;
                bottom: 30px;
                left: 50%;
                transform: translateX(-50%);
                text-align: center;
                z-index: 2;
                width: 90%;
                max-width: 800px;
            }
            .featured-text-overlay::before {
                content: '';
                position: absolute;
                inset: -20px;
                background: radial-gradient(ellipse at center, rgba(0,0,0,0.6) 0%, transparent 70%);
                z-index: -1;
            }
            .featured-title-main {
                font-size: clamp(1rem, 2.5vw, 1.5rem);
                font-weight: 700;
                color: #fff;
                margin-bottom: 0.3rem;
                line-height: 1.2;
                text-shadow: 0 4px 16px rgba(0,0,0,0.7);
            }
            .featured-subtitle-text {
                font-size: clamp(0.65rem, 1.2vw, 0.85rem);
                letter-spacing: 0.15rem;
                text-transform: uppercase;
                color: rgba(255,255,255,0.85);
                text-shadow: 0 2px 8px rgba(0,0,0,0.5);
            }
            @media (max-width: 1199px) {
                .featured-section-wrapper .carousel-box,
                .bundle-section-wrapper .carousel-box {
                    padding-left: 6px !important;
                    padding-right: 6px !important;
                }
                .featured-card-container {
                    aspect-ratio: 3 / 4;
                }
            }
            @media (max-width: 767px) {
                    .featured-card-container {
                        border-radius: 0;
                        height: 500px !important;
                        width: 100% !important;
                        max-width: 414px;
                        margin: 0 auto;
                    }
                    .featured-title-main {
                        font-size: 1.35rem;
                    }
                    .featured-text-overlay {
                        left: 0;
                        right: 0;
                        transform: none;
                        margin: 0 auto;
                        width: 95%;
                        bottom: 20px;
                    }
                    .featured-subtitle-text {
                        letter-spacing: 0.1rem;
                    }
                    /* Fix carousel overflow in mobile */
                    .featured-section-wrapper .aiz-carousel {
                        overflow: hidden !important;
                    }
                    .featured-section-wrapper .slick-list {
                        overflow: hidden !important;
                    }
                    .featured-section-wrapper .slick-track {
                        display: flex !important;
                    }
                    .featured-section-wrapper .slick-slide {
                        float: none !important;
                    }
                    .featured-section-wrapper .carousel-box {
                        padding-left: 0 !important;
                        padding-right: 0 !important;
                    }
                    /* Remove section padding and margin */
                    .featured-section-wrapper {
                        margin: 0 !important;
                        padding: 0 !important;
                    }
                    .featured-section-wrapper {
                        margin-bottom: 1.5rem !important;
                    }
                    .featured-section-wrapper .container-fluid {
                        padding: 0 !important;
                        margin: 0 !important;
                    }
                    .featured-section-wrapper .px-2,
                    .featured-section-wrapper .px-md-3 {
                        padding-left: 0 !important;
                        padding-right: 0 !important;
                    }
            }
        </style>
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
                
                <!-- Categories Grid -->
                <div class="px-2 px-md-3">
                    <div class="aiz-carousel" data-items="4" data-xxl-items="4" data-xl-items="3"
                        data-lg-items="3" data-md-items="2" data-sm-items="1" data-xs-items="1" data-arrows="true"
                        data-dots="false" data-autoplay="false" data-infinite="true" data-gap="20">
                        @foreach ($featured_categories as $key => $category)
                            @php
                                $category_name = $category->getTranslation('name');
                                $subcategory_count = $category->childrenCategories->count();
                                // Get product count for this category
                                $product_count = \App\Models\Product::where('published', 1)
                                    ->where(function($q) use ($category) {
                                        $q->where('category_id', $category->id)
                                          ->orWhereHas('categories', function($q) use ($category) {
                                              $q->where('category_id', $category->id);
                                          });
                                    })->count();
                                // Count brands
                                $brand_count = \App\Models\Product::where('published', 1)
                                    ->where(function($q) use ($category) {
                                        $q->where('category_id', $category->id)
                                          ->orWhereHas('categories', function($q) use ($category) {
                                              $q->where('category_id', $category->id);
                                          });
                                    })->distinct('brand_id')->count('brand_id');
                            @endphp
                            <div class="carousel-box px-2">
                                <a href="{{ route('products.category', $category->slug) }}" class="featured-category-card d-block text-decoration-none">
                                    <div class="featured-card-container">
                                        <!-- Background Image -->
                                        <img src="{{ isset($category->coverImage->file_name) ? my_asset($category->coverImage->file_name) : static_asset('assets/img/placeholder.jpg') }}"
                                            alt="{{ $category_name }}"
                                            class="featured-category-image lazyload"
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                        
                                        <!-- Gradient Overlay -->
                                        <div class="featured-overlay"></div>
                                        
                                        <!-- Center Text Overlay -->
                                        <div class="featured-text-overlay">
                                            <h3 class="featured-title-main">{{ $category_name }}</h3>
                                            @if($category->featured_subtitle)
                                            <div class="featured-subtitle-text">{{ $category->featured_subtitle }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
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
                        if (attempts < maxAttempts) {
                            setTimeout(initFeaturedAnimation, 100);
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
                
                initFeaturedAnimation();
                
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initFeaturedAnimation);
                }
            })();
        </script>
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
            ->orderBy('order_level', 'desc')
            ->limit(6)
            ->get();
    @endphp
    @if(count($group_product_categories) > 0)
        <style>
            /* --- Bundle section uses featured section styles for consistency --- */
            .bundle-section-wrapper:not(.animate-in) .featured-eyebrow,
            .bundle-section-wrapper:not(.animate-in) .featured-title,
            .bundle-section-wrapper:not(.animate-in) .featured-subtitle {
                opacity: 0;
            }
            .bundle-section-wrapper.animate-in .featured-eyebrow {
                animation: slideInLeft 0.4s ease-out 0.1s both;
                opacity: 1;
            }
            .bundle-section-wrapper.animate-in .featured-title {
                animation: fadeInUp 0.4s ease-out 0.2s both;
                opacity: 1;
            }
            .bundle-section-wrapper.animate-in .featured-subtitle {
                animation: slideInRight 0.4s ease-out 0.3s both;
                opacity: 1;
            }
            .bundle-section-wrapper:not(.animate-in) .carousel-box {
                opacity: 0;
                transform: translateY(30px);
            }
            .bundle-section-wrapper.animate-in .carousel-box {
                animation: fadeInUp 0.3s ease-out both;
                opacity: 1;
            }
            .bundle-section-wrapper.animate-in .carousel-box:nth-child(1) { animation-delay: 0.2s; }
            .bundle-section-wrapper.animate-in .carousel-box:nth-child(2) { animation-delay: 0.3s; }
            .bundle-section-wrapper.animate-in .carousel-box:nth-child(3) { animation-delay: 0.4s; }
            .bundle-section-wrapper.animate-in .carousel-box:nth-child(4) { animation-delay: 0.5s; }
            .bundle-section-wrapper.animate-in .carousel-box:nth-child(5) { animation-delay: 0.6s; }
            .bundle-section-wrapper.animate-in .carousel-box:nth-child(6) { animation-delay: 0.7s; }
            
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
                animation: fadeInUp 0.4s ease-out 0.3s both;
            }
            .bundle-section-wrapper.animate-in .bundle-subtitle {
                animation: slideInRight 0.4s ease-out 0.4s both;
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
        </style>
        <section class="mb-4 mb-md-5 mt-4 mt-md-5 bundle-section-wrapper">
            <div class="container-fluid">
                <!-- Title Section -->
                <div class="text-center mb-4 mb-md-5" style="padding: 0 15px;">
                    <span class="featured-eyebrow d-block text-uppercase text-muted mb-2" style="font-size: 12px; letter-spacing: 3px; font-weight: 600;">{{ $group_categories_eyebrow }}</span>
                    <h2 class="featured-title ascolour-press-title mb-2" style="font-size: clamp(28px, 4vw, 40px); font-weight: 700; color: #111; letter-spacing: -0.5px;">
                        {{ $group_categories_title }}
                    </h2>
                    <p class="featured-subtitle text-muted mb-0" style="font-size: 15px; max-width: 600px; margin: 0 auto;">{{ $group_categories_subtitle }}</p>
                </div>
                <!-- Categories Grid -->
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
                                $subcategory_count = $category->childrenCategories ? $category->childrenCategories->count() : 0;
                                $featured_subtitle = $category->featured_subtitle ?? null;
                                // Get group product count for this group category
                                $product_count = method_exists($category, 'groupProducts') ? $category->groupProducts()->count() : 0;
                                // Get brand count for this group category (assuming a brands() relationship or similar)
                                $brand_count = method_exists($category, 'brands') ? $category->brands()->count() : 0;
                            @endphp
                            <div class="carousel-box px-2">
                                <a href="{{ route('group_products.category', ['category_slug' => $category_slug]) }}" class="featured-category-card text-decoration-none">
                                    <div class="featured-card-container position-relative">
                                        <!-- Image -->
                                        <img src="{{ $cover_image }}"
                                            alt="{{ $category_name }}"
                                            class="featured-category-image"
                                            onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                        <!-- Overlay -->
                                        <div class="featured-overlay"></div>
                                        <!-- Center Text Overlay (like Banner 1) -->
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

    <!-- Banner section 1 -->
    @php $homeBanner1Images = get_setting('home_banner1_images', null, $lang);   @endphp
    @if ($homeBanner1Images != null)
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
            
            .banner1-section-wrapper:not(.animate-in) .carousel-box {
                opacity: 0;
                transform: translateY(30px);
            }
            .banner1-section-wrapper.animate-in .carousel-box {
                animation: fadeInUp 0.3s ease-out both;
                opacity: 1;
            }
            .banner1-section-wrapper.animate-in .carousel-box:nth-child(1) { animation-delay: 0.1s; }
            .banner1-section-wrapper.animate-in .carousel-box:nth-child(2) { animation-delay: 0.2s; }
            .banner1-section-wrapper.animate-in .carousel-box:nth-child(3) { animation-delay: 0.3s; }
            
            .banner1-slide-wrapper {
                position: relative;
                overflow: hidden;
            }
            .banner1-text-overlay {
                position: absolute;
                top: 90%;
                left: 50%;
                transform: translate(-50%, -50%);
                text-align: center;
                z-index: 2;
                width: 90%;
                max-width: 800px;
            }
            .banner1-text-overlay::before {
                content: '';
                position: absolute;
                inset: -20px;
                background: radial-gradient(ellipse at center, rgba(0,0,0,0.6) 0%, transparent 70%);
                z-index: -1;
            }
            .banner1-eyebrow {
                font-size: clamp(0.7rem, 1.2vw, 0.85rem);
                letter-spacing: 0.35rem;
                text-transform: uppercase;
                color: rgba(255,255,255,0.9);
                display: block;
                margin-bottom: 1rem;
                font-weight: 600;
                text-shadow: 0 2px 8px rgba(0,0,0,0.5);
            }
            .banner1-title {
                /* font-size: clamp(1.5rem, 4vw, 3rem); */
                font-weight: 700;
                color: #fff;
                margin-bottom: 0.5rem;
                line-height: 1.2;
                text-shadow: 0 4px 16px rgba(0,0,0,0.7);
            }
            .banner1-subtitle {
                font-size: clamp(0.75rem, 1.5vw, 0.95rem);
                letter-spacing: 0.25rem;
                text-transform: uppercase;
                color: rgba(255,255,255,0.85);
                text-shadow: 0 2px 8px rgba(0,0,0,0.5);
            }
            .banner1-section-wrapper.animate-in .banner1-eyebrow {
                animation: slideInLeft 0.4s ease-out 0.2s both;
            }
            .banner1-section-wrapper.animate-in .banner1-title {
                animation: fadeInUp 0.4s ease-out 0.3s both;
            }
            .banner1-section-wrapper.animate-in .banner1-subtitle {
                animation: slideInRight 0.4s ease-out 0.4s both;
            }
            
            /* Black carousel arrows for better visibility */
            .banner1-section-wrapper .aiz-carousel .slick-arrow {
                background-color: rgba(0, 0, 0, 0.7) !important;
                width: 40px !important;
                height: 40px !important;
                border-radius: 50%;
                display: flex !important;
                align-items: center;
                justify-content: center;
                z-index: 10;
            }
            .banner1-section-wrapper .aiz-carousel .slick-arrow::before {
                color: #fff !important;
                font-size: 20px !important;
            }
            .banner1-section-wrapper .aiz-carousel .slick-arrow:hover {
                background-color: rgba(0, 0, 0, 0.9) !important;
            }
            
            @media (max-width: 767px) {
                .banner1-text-overlay {
                    width: 95%;
                }
                .banner1-eyebrow {
                    letter-spacing: 0.2rem;
                    margin-bottom: 0.5rem;
                }
                .banner1-subtitle {
                    letter-spacing: 0.15rem;
                }
            }
        </style>
        <div class="pb-2 pb-md-3 pt-2 pt-md-3 banner1-section-wrapper" style="background: #f5f5fa;">
            <div class=" mb-2 mb-md-3">
                @php
                    $banner_1_imags = json_decode($homeBanner1Images);
                    $data_md = count($banner_1_imags) >= 2 ? 2 : 1;
                    $home_banner1_links = get_setting('home_banner1_links', null, $lang);
                    $home_banner1_titles = get_setting('home_banner1_titles', null, $lang);
                    $banner_1_titles = json_decode($home_banner1_titles, true) ?? [];
                @endphp
                <div class="w-100">
                    <div class="aiz-carousel gutters-16 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15"
                        data-items="{{ count($banner_1_imags) }}" data-xxl-items="{{ count($banner_1_imags) }}"
                        data-xl-items="{{ count($banner_1_imags) }}" data-lg-items="{{ $data_md }}"
                        data-md-items="{{ $data_md }}" data-sm-items="1" data-xs-items="1" data-arrows="true"
                        data-dots="false">
                        @foreach ($banner_1_imags as $key => $value)
                            @php
                                // Get the link for this banner
                                $bannerLink = isset(json_decode($home_banner1_links, true)[$key]) ? json_decode($home_banner1_links, true)[$key] : '';
                                
                                // Try to extract category name from URL
                                $displayTitle = isset($banner_1_titles[$key]) && !empty($banner_1_titles[$key]) ? $banner_1_titles[$key] : null;
                                
                                // If no title set, try to extract from category URL
                                if (!$displayTitle && !empty($bannerLink)) {
                                    // Parse URL to get path
                                    $urlPath = parse_url($bannerLink, PHP_URL_PATH);
                                    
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
                            <div class="carousel-box overflow-hidden hov-scale-img">
                                <a href="{{ $bannerLink }}"
                                    class="d-block text-reset overflow-hidden position-relative banner1-slide-wrapper">
                                    <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                        data-src="{{ uploaded_asset($value) }}" alt="{{ env('APP_NAME') }} promo"
                                        class="img-fluid lazyload w-100 has-transition"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                    
                                    @if($displayTitle)
                                        <div class="banner1-text-overlay">
                                            <!-- <span class="banner1-eyebrow">{{ translate('Featured Collection') }}</span> -->
                                            <h4 class="banner1-title">{{ $displayTitle }}</h4>
                                            <!-- <div class="banner1-subtitle">{{ translate('Shop Now') }}</div> -->
                                        </div>
                                    @endif
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <script>
            (function() {
                let attempts = 0;
                const maxAttempts = 50;
                
                function initBanner1Animation() {
                    const section = document.querySelector('.banner1-section-wrapper');
                    
                    if (!section) {
                        attempts++;
                        if (attempts < maxAttempts) {
                            setTimeout(initBanner1Animation, 100);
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
                
                initBanner1Animation();
                
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initBanner1Animation);
                }
            })();
        </script>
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
            animation: slideInLeft 0.4s ease-out 0.1s both;
            opacity: 1;
        }
        .press-section-wrapper.animate-in .ascolour-press-title {
            animation: scaleIn 0.4s ease-out 0.2s both;
            opacity: 1;
        }
        .press-section-wrapper.animate-in .ascolour-press-subtitle {
            animation: slideInRight 0.4s ease-out 0.3s both;
            opacity: 1;
        }
        
        /* Slider animation */
        .press-section-wrapper:not(.animate-in) .ascolour-press-slider {
            opacity: 0;
            transform: translateY(30px);
        }
        .press-section-wrapper.animate-in .ascolour-press-slider {
            animation: fadeInUp 0.3s ease-out 0.4s both;
            opacity: 1;
        }
    </style>
    
    @php
        $press_eyebrow = get_setting('metro_press_eyebrow', null, $lang);
        $press_title = get_setting('metro_press_title', null, $lang);
        $press_subtitle = get_setting('metro_press_subtitle', null, $lang);
        $press_eyebrow = $press_eyebrow ?: translate('Established in Bangladesh, 2018');
        $press_title = $press_title ?: translate('Vibes | Premium Blanks | Built to Last');
        $press_subtitle = $press_subtitle ?: translate('The global leader in premium blank apparel');
    @endphp
    <section class="ascolour-press-hero press-section-wrapper">
        <div class="ascolour-press-copy">
            <span class="ascolour-press-eyebrow">{{ $press_eyebrow }}</span>
            <h2 class="ascolour-press-title">{{ $press_title }}</h2>
            <div class="ascolour-press-subtitle">{{ $press_subtitle }}</div>
        </div>
        @if (get_setting('home_slider_images', null, $lang) != null)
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
        @endif
    </section>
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

    <!-- Banner Section 2 -->
    @php $homeBanner2Images = get_setting('home_banner2_images', null, $lang);   @endphp
    @if ($homeBanner2Images != null)
        <style>
            @keyframes fadeInUpBanner2 {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .banner2-section-wrapper:not(.animate-in) .carousel-box {
                opacity: 0;
                transform: translateY(30px);
            }
            .banner2-section-wrapper.animate-in .carousel-box {
                animation: fadeInUpBanner2 0.3s ease-out both;
                opacity: 1;
            }
            .banner2-section-wrapper.animate-in .carousel-box:nth-child(1) { animation-delay: 0.1s; }
            .banner2-section-wrapper.animate-in .carousel-box:nth-child(2) { animation-delay: 0.2s; }
            .banner2-section-wrapper.animate-in .carousel-box:nth-child(3) { animation-delay: 0.3s; }
            .banner2-section-wrapper.animate-in .carousel-box:nth-child(4) { animation-delay: 0.4s; }
            
            /* Black carousel arrows for better visibility - all screen sizes */
            .banner2-section-wrapper .aiz-carousel .slick-arrow {
                background-color: rgba(0, 0, 0, 0.7) !important;
                width: 40px !important;
                height: 40px !important;
                border-radius: 50%;
                display: flex !important;
                align-items: center;
                justify-content: center;
                z-index: 10;
            }
            .banner2-section-wrapper .aiz-carousel .slick-arrow::before {
                color: #fff !important;
                font-size: 20px !important;
            }
            .banner2-section-wrapper .aiz-carousel .slick-arrow:hover {
                background-color: rgba(0, 0, 0, 0.9) !important;
            }
            
            @media (max-width: 767px) {
                .banner2-section-wrapper .aiz-carousel .aiz-carousel-arrow {
                    background-color: rgba(0, 0, 0, 0.7) !important;
                    opacity: 1 !important;
                    width: 40px !important;
                    height: 40px !important;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .banner2-section-wrapper .aiz-carousel .aiz-carousel-arrow svg {
                    width: 24px !important;
                    height: 24px !important;
                    stroke-width: 2.5 !important;
                    color: #fff !important;
                    filter: drop-shadow(0 1px 2px rgba(0,0,0,0.3));
                }
                .banner2-section-wrapper .aiz-carousel .aiz-carousel-arrow:hover {
                    background-color: rgba(0, 0, 0, 0.9) !important;
                }
            }
        </style>
        <div class="mb-2 mb-md-3 mt-2 mt-md-3 banner2-section-wrapper">
            <div class="">
                @php
                    $banner_2_imags = json_decode($homeBanner2Images);
                    $data_md = count($banner_2_imags) >= 2 ? 2 : 1;
                    $home_banner2_links = get_setting('home_banner2_links', null, $lang);
                @endphp
                <div class="aiz-carousel gutters-16 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15"
                    data-items="{{ count($banner_2_imags) }}" data-xxl-items="{{ count($banner_2_imags) }}"
                    data-xl-items="{{ count($banner_2_imags) }}" data-lg-items="{{ $data_md }}"
                    data-md-items="{{ $data_md }}" data-sm-items="1" data-xs-items="1" data-arrows="true"
                    data-dots="false">
                    @foreach ($banner_2_imags as $key => $value)
                        <div class="carousel-box overflow-hidden hov-scale-img position-relative">
                            <a href="{{ isset(json_decode($home_banner2_links, true)[$key]) ? json_decode($home_banner2_links, true)[$key] : '' }}"
                                class="d-block text-reset overflow-hidden position-relative">
                                <img src="{{ static_asset('assets/img/placeholder-rect.jpg') }}"
                                    data-src="{{ uploaded_asset($value) }}" alt="{{ env('APP_NAME') }} promo"
                                    class="img-fluid lazyload w-100 has-transition"
                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder-rect.jpg') }}';">
                                <!-- Category Name Overlay -->
                                @php
                                    // Try to extract category name from URL for displayTitle
                                    $displayTitle = null;
                                    $bannerLink = isset(json_decode($home_banner2_links, true)[$key]) ? json_decode($home_banner2_links, true)[$key] : '';
                                    if (!empty($bannerLink)) {
                                        $path = parse_url($bannerLink, PHP_URL_PATH);
                                        $slug = trim(basename($path), '/');
                                        // Try to get category from DB if possible
                                        $category = \App\Models\Category::where('slug', $slug)->first();
                                        if ($category) {
                                            $displayTitle = $category->getTranslation('name', $lang, false);
                                        } else {
                                            $displayTitle = ucfirst(str_replace('-', ' ', $slug));
                                        }
                                    }
                                @endphp
                                @if($displayTitle)
                                <!-- <div class="position-absolute bottom-0 start-0 end-0 p-3 bg-dark bg-opacity-50 text-white d-flex align-items-end justify-content-end" style="min-height: 60px;">
                                    <h4 class="banner1-title mb-0 ms-auto">{{ $displayTitle }}</h4>
                                </div> -->

                                <div class="banner1-text-overlay">
                                            <!-- <span class="banner1-eyebrow">{{ translate('Featured Collection') }}</span> -->
                                            <h4 class="banner1-title">{{ $displayTitle }}</h4>
                                            <!-- <div class="banner1-subtitle">{{ translate('Shop Now') }}</div> -->
                                        </div>
                                @endif
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <script>
            (function() {
                let attempts = 0;
                const maxAttempts = 50;
                function initBanner2Animation() {
                    const section = document.querySelector('.banner2-section-wrapper');
                    if (!section) {
                        attempts++;
                        if (attempts < maxAttempts) {
                            setTimeout(initBanner2Animation, 100);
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
                initBanner2Animation();
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initBanner2Animation);
                }
            })();
        </script>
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
                @endphp
                <div class="aiz-carousel gutters-16 overflow-hidden arrow-inactive-none arrow-dark arrow-x-15"
                    data-items="{{ count($banner_3_imags) }}" data-xxl-items="{{ count($banner_3_imags) }}"
                    data-xl-items="{{ count($banner_3_imags) }}" data-lg-items="{{ $data_md }}"
                    data-md-items="{{ $data_md }}" data-sm-items="1" data-xs-items="1" data-arrows="true"
                    data-dots="false">
                    @foreach ($banner_3_imags as $key => $value)
                        <div class="carousel-box overflow-hidden hov-scale-img">
                            <a href="{{ isset(json_decode($home_banner3_links, true)[$key]) ? json_decode($home_banner3_links, true)[$key] : '' }}"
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
                animation: couponCardEntry 0.6s cubic-bezier(0.4, 0, 0.2, 1) both;
            }
            
            .fashion-coupon-section-wrapper:not(.animate-in) .fashion-coupon-tag,
            .fashion-coupon-section-wrapper:not(.animate-in) .fashion-coupon-heading,
            .fashion-coupon-section-wrapper:not(.animate-in) .fashion-coupon-text,
            .fashion-coupon-section-wrapper:not(.animate-in) .fashion-coupon-btn,
            .fashion-coupon-section-wrapper:not(.animate-in) .fashion-coupon-img {
                opacity: 0;
            }
            
            .fashion-coupon-section-wrapper.animate-in .fashion-coupon-tag {
                animation: couponSlideInLeft 0.5s ease-out 0.2s both;
            }
            
            .fashion-coupon-section-wrapper.animate-in .fashion-coupon-heading {
                animation: couponFadeInUp 0.5s ease-out 0.3s both;
            }
            
            .fashion-coupon-section-wrapper.animate-in .fashion-coupon-text {
                animation: couponSlideInRight 0.5s ease-out 0.4s both;
            }
            
            .fashion-coupon-section-wrapper.animate-in .fashion-coupon-btn {
                animation: couponScaleIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) 0.5s both;
            }
            
            .fashion-coupon-section-wrapper.animate-in .fashion-coupon-img {
                animation: couponImageReveal 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.4s both;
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



@endsection

