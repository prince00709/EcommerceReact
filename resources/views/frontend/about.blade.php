@extends('frontend.layouts.app')

@section('content')
<!-- <div class="about-modern-universe overflow-hidden bg-white"> -->
    <div class="contact-ultra-modern py-5" style="background-color: #0c0e12; color: #fff; min-height: 100vh; position: relative; overflow: hidden;">
    
    <section class="position-relative py-5">
        <div class="bg-shape-skew"></div>
        <div class="container position-relative py-lg-5" style="z-index: 5;">
            <div class="row align-items-center g-5">
                
                <div class="col-lg-7">
                    <div class="pe-xl-5">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="line-sep"></div>
                            <span class="text-primary fw-bold text-uppercase tracking-widest small">
                                {{ translate('Est.') }} {{ $about['year_established'] }}
                            </span>
                        </div>
                        
                        <h1 class="display-3 fw-bold text-gradient mb-4 ls-tight">
                            {{ $about['title'] }}
                        </h1>
                        
                        <div class="subtitle-box mb-5">
                            <h4 class="text-secondary opacity-75 fw-light italic mb-4">{{ $about['subtitle'] }}</h4>
                            <div class="description-lead text-white">
                                {{ $about['description'] }}
                            </div>
                        </div>

                        <div class="contact-glass-strip shadow-sm">
                            <div class="row g-0">
                                <div class="col-md-4 border-end p-3 px-4">
                                    <small class="d-block text-dark text-uppercase fw-bold mb-1" style="font-size: 10px;">{{ translate('Our Headquarters') }}</small>
                                    <span class="d-flex align-items-center gap-2 fw-medium text-dark bg-glass p-2 rounded-3">
                                        <i class="las la-map-pin text-gradient"></i> {{ $about['address'] }}
                                    </span>
                                </div>
                                <div class="col-md-4 border-end p-3 px-4">
                                    <small class="d-block text-dark text-uppercase fw-bold mb-1" style="font-size: 10px;">{{ translate('Business Inquiries') }}</small>
                                    <span class="d-flex align-items-center gap-2 fw-medium text-dark bg-glass p-2 rounded-3">
                                        <i class="las la-envelope-open text-gradient"></i> {{ $about['email'] }}
                                    </span>
                                </div>
                                <div class="col-md-4 p-3 px-4">
                                    <small class="d-block text-dark text-uppercase fw-bold mb-1" style="font-size: 10px;">{{ translate('Contact Number') }}</small>
                                    <span class="d-flex align-items-center gap-2 fw-medium text-dark bg-glass p-2 rounded-3">
                                        <i class="las la-phone text-gradient"></i> {{ $about['phone'] }}
                                    </span>
                                </div>
                            </div>
                            <div class="row g-0">
                                <div class="col-12">
                                    <div class="social-box p-4 rounded-5 mt-2 shadow-sm border border-secondary border-opacity-25 bg-glass">
                                        <h6 class="small text-uppercase mb-3 fw-bold text-gradient">{{ translate('Follow our journey') }}</h6>
                                        @if ( get_setting('show_social_links') )
                                        <ul class="list-inline mb-0 d-flex gap-3">
                                            @if (!empty(get_setting('instagram_link')))
                                                <li class="list-inline-item mr-3">
                                                    <a href="{{ get_setting('instagram_link') }}" target="_blank" class="social-icon-link social-instagram d-inline-block" style="font-size: 24px; background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                                                        <i class="lab la-instagram"></i>
                                                    </a>
                                                </li>
                                            @endif
                                            @if (!empty(get_setting('facebook_link')))
                                                <li class="list-inline-item mr-3">
                                                    <a href="{{ get_setting('facebook_link') }}" target="_blank" class="social-icon-link social-facebook d-inline-block" style="font-size: 24px; color: #1877F2;">
                                                        <i class="lab la-facebook-f"></i>
                                                    </a>
                                                </li>
                                            @endif
                                            @if (!empty(get_setting('twitter_link')))
                                                <li class="list-inline-item mr-3">
                                                    <a href="{{ get_setting('twitter_link') }}" target="_blank" class="social-icon-link social-twitter d-inline-block" style="font-size: 24px; color: #1DA1F2;">
                                                        <i class="lab la-twitter"></i>
                                                    </a>
                                                </li>
                                            @endif
                                            @if (!empty(get_setting('youtube_link')))
                                                <li class="list-inline-item mr-3">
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
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="brand-visual-stack">
                        <div class="arch-decoration"></div>
                        <div class="image-wrapper shadow-2xl">
                            <img src="{{ uploaded_asset($about['image']) }}" alt="About" class="img-fluid rounded-custom bg-white">
                            
                            <div class="experience-card bg-primary text-white p-4 shadow-lg">
                                <span class="d-block h2 fw-black mb-0">
                                    @php
                                        $years = date('Y') - ($about['year_established'] ?? date('Y'));
                                    @endphp
                                    {{ $years > 0 ? $years : '1' }}+
                                </span>
                                <small class="text-uppercase fw-bold opacity-75">{{ translate('Years of Impact') }}</small>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="py-5 bg-dark section-overlap">
        <div class="container py-lg-5">
            <div class="row g-0 rounded-5 overflow-hidden shadow-2xl">
                
                <div class="col-md-4">
                    <div class="identity-box bg-white p-5 border-end border-light h-100">
                        <div class="icon-circle bg-primary-soft text-primary mb-4">
                            <i class="las la-compass"></i>
                        </div>
                        <h4 class="fw-bold text-dark">{{ translate('The Mission') }}</h4>
                        <p class="text-dark mb-0 small">{{ $about['mission'] }}</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="identity-box bg-white p-5 border-end border-light h-100">
                        <div class="icon-circle bg-info-soft text-info mb-4">
                            <i class="las la-lightbulb"></i>
                        </div>
                        <h4 class="fw-bold text-dark">{{ translate('The Vision') }}</h4>
                        <p class="text-dark mb-0 small">{{ $about['vision'] }}</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="identity-box bg-white p-5 h-100">
                        <div class="icon-circle bg-success-soft text-success mb-4">
                            <i class="las la-shield-alt"></i>
                        </div>
                        <h4 class="fw-bold text-dark">{{ translate('The Values') }}</h4>
                        <p class="text-dark mb-0 small">{{ $about['values'] }}</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="py-5 mb-5">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="rich-text-content">
                        {!! $about['content'] !!}
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<style>
/* 1. Global Effects */
.bg-shape-skew {
    position: absolute;
    top: 0; right: 0;
    width: 40%; height: 100%;
    background: #f8fafc;
    clip-path: polygon(25% 0%, 100% 0%, 100% 100%, 0% 100%);
    z-index: 1;
}

/* 2. Typography */
.ls-tight { letter-spacing: -2px; }
.italic { font-style: italic; font-family: 'Georgia', serif; }
.description-lead {
    font-size: 1.15rem;
    line-height: 1.8;
    color: #4b5563;
    border-left: 4px solid #0d6efd;
    padding-left: 2rem;
}
.line-sep { width: 40px; height: 2px; background: #0d6efd; }

/* 3. Image & Arch */
.brand-visual-stack { position: relative; }
.arch-decoration {
    position: absolute;
    top: -30px; left: -30px;
    width: 200px; height: 200px;
    border: 40px solid rgba(13, 110, 253, 0.05);
    border-radius: 50%;
    z-index: 1;
}
.rounded-custom { border-radius: 40px 40px 200px 40px; }
.image-wrapper { position: relative; z-index: 2; }

.experience-card {
    position: absolute;
    bottom: -20px;
    right: 20px;
    border-radius: 20px;
    text-align: center;
    min-width: 150px;
    z-index: 5;
}

/* 4. Glass Strip */
.contact-glass-strip {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid #e2e8f0;
    border-radius: 20px;
}

/* 5. Identity Cards */
.section-overlap { margin-top: -60px; padding-top: 100px; }
.icon-circle {
    width: 60px; height: 60px;
    border-radius: 18px;
    display: flex; align-items: center; justify-content: center;
    font-size: 28px;
}
.bg-primary-soft { background: #eff6ff; }
.bg-info-soft { background: #f0f9ff; }
.bg-success-soft { background: #f0fdf4; }

.identity-box { transition: 0.3s ease; }
.identity-box:hover { transform: scale(1.02); z-index: 10; background: #fafafa !important; }

/* 6. Rich Content Styling */
.rich-text-content { font-size: 1.1rem; line-height: 2; color: #374151; }
.rich-text-content h2 { font-weight: 800; margin-top: 3rem; color: #111827; }

.shadow-2xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.12);
}

@media (max-width: 991px) {
    .bg-shape-skew { display: none; }
    .section-overlap { margin-top: 0; padding-top: 50px; }
    .display-3 { font-size: 2.5rem; }
}
</style>
<style>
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
    font-size: 14px;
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
.fs-18 { font-size: 18px; }
</style>
@endsection