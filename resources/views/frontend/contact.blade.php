@extends('frontend.layouts.app')

@section('content')
<div class="contact-ultra-modern py-5" style="background-color: #0c0e12; color: #fff; min-height: 100vh; position: relative; overflow: hidden;">
    
    <div class="neon-glow glow-1"></div>
    <div class="neon-glow glow-2"></div>

    <div class="container position-relative" style="z-index: 5;">
        
        <div class="row mb-5">
            <div class="col-lg-8">
                <!-- <h6 class="text-primary text-uppercase tracking-widest fw-bold mb-3">{{ translate('Get in touch') }}</h6> -->
                <h1 class="contact-title fw-bold lh-sm mb-4">
                    {{ translate('Get in Touch') }} <br> 
                    <span class="text-gradient">{{ translate('We’d love to hear from you. Feel free to reach out anytime.') }}</span>
                </h1>
                <p class="lead text-white-50 w-75">{{ $contact_description ?? translate('Have a question? We would love to hear from you.') }}</p>
            </div>
        </div>

        <div class="row g-5">
            {{-- Floating Contact Cards --}}
            <div class="col-lg-4">
                <div class="d-flex flex-column gap-4">
                    
                    @if($contact_phone)
                    <div class="contact-pill shadow-lg">
                        <div class="pill-icon bg-success">
                            <i class="las la-phone-volume"></i>
                        </div>
                        <div class="pill-content">
                            <small class="text-white-50">{{ translate('Call us') }}</small>
                            <a href="tel:{{ $contact_phone }}" class="d-block fw-bold text-white text-decoration-none fs-18">{{ $contact_phone }}</a>
                        </div>
                    </div>
                    @endif

                    @if($contact_email)
                    <div class="contact-pill shadow-lg">
                        <div class="pill-icon bg-primary">
                            <i class="las la-envelope-open"></i>
                        </div>
                        <div class="pill-content">
                            <small class="text-white-50">{{ translate('Email support') }}</small>
                            <a href="mailto:{{ $contact_email }}" class="d-block fw-bold text-white text-decoration-none fs-18">{{ $contact_email }}</a>
                        </div>
                    </div>
                    @endif

                    @if($contact_address)
                    <div class="contact-pill shadow-lg">
                        <div class="pill-icon bg-warning">
                            <i class="las la-map-marker"></i>
                        </div>
                        <div class="pill-content">
                            <small class="text-white-50">{{ translate('Headquarters') }}</small>
                            <span class="d-block fw-bold fs-16">{{ $contact_address }}</span>
                        </div>
                    </div>
                    @endif

                    {{-- Social Connectivity --}}
                    <div class="social-box p-4 rounded-5 mt-2 shadow-sm bg-glass">
                        <h6 class="small text-uppercase mb-3 fw-bold">{{ translate('Follow our journey') }}</h6>
                        @if ( get_setting('show_social_links') )
                        <ul class="list-inline mb-0 d-flex flex-wrap gap-4">
                            @if (!empty(get_setting('instagram_link')))
                                <li class="list-inline-item">
                                    <a href="{{ get_setting('instagram_link') }}" target="_blank" class="social-icon-link social-instagram d-inline-block" style="font-size: 24px; background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                                        <i class="lab la-instagram"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!empty(get_setting('facebook_link')))
                                <li class="list-inline-item">
                                    <a href="{{ get_setting('facebook_link') }}" target="_blank" class="social-icon-link social-facebook d-inline-block" style="font-size: 24px; color: #1877F2;">
                                        <i class="lab la-facebook-f"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!empty(get_setting('twitter_link')))
                                <li class="list-inline-item">
                                    <a href="{{ get_setting('twitter_link') }}" target="_blank" class="social-icon-link social-twitter d-inline-block" style="font-size: 24px; color: #1DA1F2;">
                                        <i class="lab la-twitter"></i>
                                    </a>
                                </li>
                            @endif
                            @if (!empty(get_setting('youtube_link')))
                                <li class="list-inline-item">
                                    <a href="{{ get_setting('youtube_link') }}" target="_blank" class="social-icon-link social-youtube d-inline-block" style="font-size: 24px; color: #FF0000;">
                                        <i class="lab la-youtube"></i>
                                    </a>
                                </li>
                            @endif
                        </ul>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Visual/Map Panel --}}
            <div class="col-lg-8">
                <div class="visual-panel h-100 rounded-5 position-relative overflow-hidden">
                    @if($contact_map)
                        <div class="map-wrapper h-100">
                            {!! $contact_map !!}
                        </div>
                    @elseif($contact_image)
                        <div class="image-overlay h-100" style="background: url('{{ uploaded_asset($contact_image) }}') center/cover no-repeat;">
                            <div class="h-100 w-100" style="background: linear-gradient(to right, rgba(12, 14, 18, 0.9), transparent);"></div>
                        </div>
                    @endif

                    <div class="status-card shadow-2xl">
                        <div class="pulse-icon"></div>
                        <span>{{ translate('Operational 24/7') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Responsive Typography */
.contact-ultra-modern .contact-title {
    font-size: clamp(1.75rem, 1.2rem + 2.2vw, 3rem);
}
.contact-ultra-modern .lead {
    font-size: clamp(1rem, 0.95rem + 0.5vw, 1.25rem);
}
.contact-ultra-modern small {
    font-size: clamp(0.75rem, 0.72rem + 0.2vw, 0.875rem);
}

/* 1. Colors & Gradients */
.text-gradient {
    background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.bg-glass {
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(15px);
}

/* 2. Contact Pills */
.contact-pill {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 100px;
    padding: 12px 25px 12px 12px;
    display: flex;
    align-items: center;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.contact-pill:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: scale(1.05) translateX(10px);
    border-color: #4facfe;
}
.pill-icon {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-right: 15px;
    color: #fff;
}

/* 3. Map Styling */
.map-wrapper iframe {
    width: 100% !important;
    height: 100% !important;
    min-height: 500px;
    border: 0;
    filter: invert(90%) hue-rotate(180deg) brightness(95%) contrast(90%); /* Makes map dark mode */
}
.visual-panel {
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

/* 4. Social Links */
.social-link {
    width: 45px;
    height: 45px;
    background: rgba(255, 255, 255, 0.08);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 20px;
    text-decoration: none;
    transition: 0.3s;
}
.social-link:hover {
    background: #4facfe;
    transform: translateY(-5px);
}

/* 5. Animated Glows */
.neon-glow {
    position: absolute;
    width: 400px;
    height: 400px;
    border-radius: 50%;
    filter: blur(100px);
    z-index: 1;
    opacity: 0.15;
}
.glow-1 { top: -10%; left: -5%; background: #4facfe; }
.glow-2 { bottom: 10%; right: 5%; background: #00f2fe; }

/* 6. Status Widget */
.status-card {
    position: absolute;
    bottom: 30px;
    right: 30px;
    background: #fff;
    color: #000;
    padding: 10px 20px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    font-weight: bold;
    font-size: clamp(0.75rem, 0.72rem + 0.2vw, 0.875rem);
}
.pulse-icon {
    width: 10px;
    height: 10px;
    background: #25d366;
    border-radius: 50%;
    margin-right: 10px;
    box-shadow: 0 0 0 rgba(37, 211, 102, 0.4);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(37, 211, 102, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
}

.tracking-widest { letter-spacing: 3px; }
.fs-18 { font-size: clamp(1rem, 0.96rem + 0.3vw, 1.125rem); }
.fs-16 { font-size: clamp(0.95rem, 0.92rem + 0.2vw, 1rem); }
</style>
@endsection