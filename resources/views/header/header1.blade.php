@php
    $topHeaderTextColor = get_setting('top_header_text_color');
    $middleHeaderTextColor = get_setting('middle_header_text_color');
    $bottomHeaderTextColor = get_setting('bottom_header_text_color');
@endphp
<!-- Link to External CSS -->
<link rel="stylesheet" href="{{ static_asset('assets/css/ascolour-dark-nav.css') }}">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap">

<!-- ASColour Navigation - Replaces Default Header -->


<!-- Search Modal -->
<div class="ascolour-search-modal" id="searchModal" style="display: none;">
    <div class="ascolour-search-overlay" onclick="toggleSearch()"></div>
    <div class="ascolour-search-content">
        <button class="ascolour-search-close" onclick="toggleSearch()">&times;</button>
        <div class="ascolour-search-box">
            <form action="{{ route('search') }}" method="GET">
                <input type="text" name="keyword" placeholder="Search for products..." autocomplete="off" autofocus>
                <button type="submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                        <path d="M9.847,17.839a7.993,7.993,0,1,1,7.993-7.993A8,8,0,0,1,9.847,17.839Zm0-14.387a6.394,6.394,0,1,0,6.394,6.394A6.4,6.4,0,0,0,9.847,3.453Z" transform="translate(-1.854 -1.854)" fill="#fff"/>
                        <path d="M24.4,25.2a.8.8,0,0,1-.565-.234l-6.15-6.15a.8.8,0,0,1,1.13-1.13l6.15,6.15A.8.8,0,0,1,24.4,25.2Z" transform="translate(-5.2 -5.2)" fill="#fff"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function toggleSearch() {
    const modal = document.getElementById('searchModal');
    if (modal.style.display === 'none' || modal.style.display === '') {
        modal.style.display = 'block';
        setTimeout(() => {
            modal.querySelector('input').focus();
        }, 100);
    } else {
        modal.style.display = 'none';
    }
}

// Close search on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('searchModal');
        if (modal.style.display === 'block') {
            toggleSearch();
        }
    }
});
</script>

<!-- Mega Menu Backdrop -->
<!-- <div class="ascolour-backdrop"></div> -->

<!-- ASColour Navigation Styles -->
<style>
    .ascolour-header-wrapper {
        position: relative;
        z-index: 10000 !important;
        margin-top: 35px;
        margin-bottom: 40px;
    }

    /* Top Banner */
    .ascolour-top-banner {
        background: #000000;
        color: #ffffff;
        text-align: center;
        padding: 0 20px;
        height: 35px;
        font-size: 12px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 100000;
        display: flex;
        align-items: center;
    }

    .ascolour-top-banner.banner-hidden {
        display: none !important;
        height: 0 !important;
        min-height: 0 !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        margin: 0 !important;
        border: 0 !important;
        overflow: hidden !important;
    }

    .ascolour-top-banner .custom-container {
        position: relative;
        height: 100%;
        display: flex;
        align-items: center;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .banner-close {
        display: none !important;
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #fff;
        font-size: 20px;
        cursor: pointer;
        padding: 0;
        width: 26px;
        height: 26px;
        line-height: 1;
        z-index: 3;
        touch-action: manipulation;
    }

    .banner-content-wrapper {
        width: 100%;
        height: 100%;
        overflow: hidden;
        padding-right: 34px;
        display: flex;
        align-items: center;
    }

    .banner-ticker {
        display: inline-flex;
        align-items: center;
        height: 100%;
        white-space: nowrap;
        will-change: transform;
        animation: banner-news-ticker 28s linear infinite;
    }

    .banner-item {
        display: inline-block !important;
        line-height: 1;
        margin-right: 36px;
        color: inherit;
    }

    @keyframes banner-news-ticker {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    /* Main Navigation */
    .ascolour-dark-nav {
        background: transparent;
        border-bottom: 0;
        position: relative;
        z-index: 10000 !important;
    }

    .ascolour-nav-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .ascolour-logo {
        color: #fff;
        font-size: 18px;
        font-weight: 300;
        text-decoration: none;
        letter-spacing: 0.5px;
        padding: 16px 0;
    }

    .ascolour-logo:hover {
        color: #fff;
        text-decoration: none;
    }

    /* Center Navigation */
    .ascolour-main-nav {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        flex: 1;
        justify-content: center;
    }

    .ascolour-nav-item {
        position: relative;
    }

    .ascolour-nav-item > a {
        display: block;
        padding: 18px 20px;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 400;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        transition: color 0.2s ease;
        position: relative;
    }

    .ascolour-nav-item > a:hover,
    .ascolour-nav-item.active > a {
        color: #b8860b;
        text-decoration: none;
    }

    .ascolour-nav-item > a:hover::after,
    .ascolour-nav-item.active > a::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 20px;
        right: 20px;
        height: 2px;
        background: #b8860b;
    }

    /* Utility Navigation */
    .ascolour-utility-nav {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        gap: 24px;
    }

    .ascolour-utility-nav a {
        color: #000000;
        text-decoration: none;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: color 0.2s ease;
    }

    .ascolour-utility-nav a:hover {
        color: #b8860b;
        text-decoration: none;
    }

    /* User Dropdown */
    .ascolour-user-dropdown {
        position: relative;
    }

    .ascolour-user-dropdown > a {
        cursor: pointer;
    }

    .ascolour-user-menu {
        position: absolute;
        top: 100%;
        right: 0;
        min-width: 220px;
        background: #fff;
        border: 1px solid #e5e5e5;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: all 0.3s ease;
        z-index: 10001 !important;
        margin-top: 10px;
    }

    /* Invisible hover-bridge: fills the 10px gap between the trigger and the menu
       so moving the cursor down to the menu does not drop the :hover and close it. */
    .ascolour-user-menu::before {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: -12px;
        height: 12px;
        background: transparent;
    }

    .ascolour-user-dropdown:hover .ascolour-user-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .ascolour-user-menu ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .ascolour-user-menu li {
        border-bottom: 1px solid #f0f0f0;
    }

    .ascolour-user-menu li:last-child {
        border-bottom: none;
    }

    .ascolour-user-menu li.border-top {
        border-top: 1px solid #e5e5e5;
        margin-top: 5px;
        padding-top: 5px;
    }

    .ascolour-user-menu a {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        color: #333;
        text-decoration: none;
        font-size: 14px;
        text-transform: none;
        letter-spacing: normal;
        transition: background 0.2s ease;
    }

    .ascolour-user-menu a:hover {
        background: #f8f9fa;
        color: #333;
    }

    .ascolour-user-menu a.text-danger:hover {
        background: #fff5f5;
        color: #d43533;
    }

    .ascolour-user-menu svg {
        margin-right: 10px;
        flex-shrink: 0;
    }

    /* Mega Menu */
    .ascolour-mega-menu {
        position: fixed;
        top: auto;
        left: 0;
        right: 0;
        width: 100vw;
        background: #2b2b2b;
        border: 1px solid #404040;
        border-top: 3px solid #b8860b;
        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s ease;
        z-index: 9999 !important;
        margin-top: 0;
        pointer-events: none;
    }

    .ascolour-mega-menu.show {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .ascolour-mega-wrapper {
        max-width: 1400px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .ascolour-mega-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 35px 45px;
        max-height: 600px;
        overflow-y: auto;
    }

    .ascolour-category-item {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .ascolour-category-item > a {
        text-decoration: none;
        color: inherit;
    }

    .ascolour-parent-category {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #404040;
        margin-bottom: 8px;
    }

    .ascolour-category-image-small {
        width: 45px;
        height: 45px;
        object-fit: cover;
        border-radius: 4px;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        transition: transform 0.2s ease;
    }

    .ascolour-parent-category:hover .ascolour-category-image-small {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(184, 134, 11, 0.4);
    }

    .ascolour-child-category-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px 8px;
        border-radius: 3px;
        transition: all 0.2s ease;
        margin-left: 10px;
        text-decoration: none;
        color: #999;
    }

    .ascolour-child-category-item:hover {
        background: rgba(64, 64, 64, 0.3);
        padding-left: 12px;
        text-decoration: none;
    }

    .ascolour-child-category-item:hover span {
        color: #fff !important;
    }

    .ascolour-child-category-item:hover .ascolour-child-category-image {
        transform: scale(1.05);
        box-shadow: 0 2px 8px rgba(184, 134, 11, 0.4);
    }

    .ascolour-child-category-image {
        width: 32px;
        height: 32px;
        object-fit: cover;
        border-radius: 3px;
        flex-shrink: 0;
        box-shadow: 0 1px 4px rgba(0,0,0,0.2);
        transition: all 0.2s ease;
    }

    /* Custom Scrollbar for Mega Menu */
    .ascolour-mega-content::-webkit-scrollbar {
        width: 8px;
    }

    .ascolour-mega-content::-webkit-scrollbar-track {
        background: #1a1a1a;
        border-radius: 4px;
    }

    .ascolour-mega-content::-webkit-scrollbar-thumb {
        background: #404040;
        border-radius: 4px;
    }

    .ascolour-mega-content::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    .ascolour-mega-column {
        min-width: 0;
    }

    .ascolour-column-title {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #fff;
        margin-bottom: 20px;
        transition: color 0.2s ease;
    }

    .ascolour-parent-category:hover .ascolour-column-title {
        color: #b8860b;
    }

    .ascolour-column-title a {
        color: #fff;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .ascolour-column-title a:hover {
        color: #b8860b;
    }

    .ascolour-mega-column .ascolour-column-title::after {
        content: '.';
        color: #b8860b;
    }

    .ascolour-column-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .ascolour-column-links li {
        margin-bottom: 10px;
    }

    .ascolour-column-links a {
        color: #999;
        text-decoration: none;
        font-size: 14px;
        display: block;
        padding: 4px 0;
        transition: all 0.2s ease;
    }

    .ascolour-column-links a:hover {
        color: #fff;
        padding-left: 8px;
        text-decoration: none;
    }

    .ascolour-column-links a.text-warning {
        color: #b8860b !important;
        font-weight: 600;
    }

    .ascolour-column-links a.text-warning:hover {
        color: #d4a574 !important;
        padding-left: 12px;
    }

    /* Subcategory List Styles */
    .ascolour-subcategory-list {
        padding-left: 0;
        margin-top: 8px;
    }

    .ascolour-subcategory-list li {
        margin-bottom: 8px;
    }

    .ascolour-subcategory-list a {
        color: #999;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.2s ease;
        display: inline-block;
        padding: 2px 0;
    }

    .ascolour-subcategory-list a:hover {
        color: #b8860b;
        padding-left: 8px;
        text-decoration: none;
    }

    .ascolour-subcategory-list a.animate-underline-primary::after {
        background-color: #b8860b;
    }

    /* Nested Subcategory List Styles */
    .ascolour-subcategory-list ul {
        padding-left: 15px;
        margin-top: 8px;
        border-left: 1px solid #404040;
        padding-top: 4px;
    }

    .ascolour-subcategory-list ul li a {
        color: #999;
        font-size: 13px;
        transition: all 0.2s ease;
    }

    .ascolour-subcategory-list ul li a:hover {
        color: #b8860b;
        padding-left: 6px;
    }

    .ascolour-subcategory-list > li > a {
        font-weight: 700;
        color: #ccc;
        font-size: 14px;
    }

    .ascolour-subcategory-list > li > a:hover {
        color: #b8860b;
    }

    /* Backdrop */
    /* .ascolour-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        z-index: 9998 !important;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.4s ease, visibility 0.4s ease;
        pointer-events: none;
    }

    .ascolour-backdrop.show {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    } */

    /* Search Modal */
    .ascolour-search-modal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 10002 !important;
    }

    .ascolour-search-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.9);
        backdrop-filter: blur(5px);
    }

    .ascolour-search-content {
        position: relative;
        max-width: 800px;
        margin: 100px auto;
        padding: 20px;
        z-index: 10003 !important;
    }

    .ascolour-search-close {
        position: absolute;
        top: -50px;
        right: 0;
        background: none;
        border: none;
        color: #fff;
        font-size: 40px;
        cursor: pointer;
        padding: 0;
        width: 40px;
        height: 40px;
        line-height: 1;
        opacity: 0.7;
        transition: opacity 0.2s ease;
    }

    .ascolour-search-close:hover {
        opacity: 1;
    }

    .ascolour-search-box {
        background: #fff;
        border-radius: 4px;
        overflow: hidden;
    }

    .ascolour-search-box form {
        display: flex;
        align-items: center;
    }

    .ascolour-search-box input {
        flex: 1;
        padding: 20px 30px;
        border: none;
        font-size: 18px;
        outline: none;
        background: transparent;
    }

    .ascolour-search-box button {
        padding: 20px 30px;
        background: #2b2b2b;
        border: none;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .ascolour-search-box button:hover {
        background: #1a1a1a;
    }

    .ascolour-search-box button svg {
        display: block;
    }

    .logo-bar-area {
        display: none !important;
    }

    /* Responsive */
    @media (min-width: 992px) and (max-width: 1200px) {
        .ascolour-nav-item > a {
            padding: 18px 15px;
            font-size: 12px;
        }

        .ascolour-mega-wrapper {
            padding: 30px 15px;
        }

        .ascolour-mega-content {
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 30px 35px;
        }

        .ascolour-category-image-small {
            width: 40px;
            height: 40px;
        }

        .ascolour-child-category-image {
            width: 28px;
            height: 28px;
        }
    }

    @media (max-width: 991px) {
        .ascolour-mega-content {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px 30px;
        }

        .ascolour-category-image-small {
            width: 38px;
            height: 38px;
        }

        .ascolour-child-category-image {
            width: 26px;
            height: 26px;
        }

        .ascolour-column-title {
            font-size: 12px;
        }

        .ascolour-child-category-item span {
            font-size: 13px !important;
        }
    }

    @media (max-width: 575px) {
        .ascolour-top-banner {
            height: 32px;
        }
        .banner-item {
            font-size: 11px;
            margin-right: 28px;
        }
        .ascolour-search-content {
            margin: 50px 20px;
            padding: 10px;
        }

        .ascolour-search-box input {
            padding: 15px 20px;
            font-size: 16px;
        }

        .ascolour-search-box button {
            padding: 15px 20px;
        }
    }

    /* Utility Nav Icon Hover Effects */
    .utility-nav-icon {
        transition: all 0.2s ease;
    }

    .utility-nav-icon:hover .utility-icon-svg path,
    .utility-nav-icon:hover .utility-icon-svg {
        fill: #b8860b !important;
        transition: fill 0.2s ease;
    }

    .utility-nav-icon:hover {
        color: #b8860b !important;
    }

    /* For cart icon which uses currentColor */
    .utility-nav-icon:hover svg {
        color: #b8860b !important;
    }

    /* Header redesign: left menu, centered logo, right actions */
    .ascolour-header-wrapper {
        position: relative;
        z-index: 30;
    }
    .ascolour-top-banner {
        position: relative;
        z-index: 42;
    }
    .ascolour-dark-nav {
        position: relative;
        z-index: 30;
        margin-bottom: -72px;
        background: rgba(255, 255, 255, 0.9) !important;
        backdrop-filter: blur(6px);

    }
    /* Desktop specific nav background */
    @media (min-width: 992px) {
        .ascolour-dark-nav {
            background: rgba(255, 255, 255, 0.9) !important;
        }
    }
    .ascolour-nav-container {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        grid-template-areas: "left center right";
        align-items: center;
        column-gap: 12px;
        min-height: 72px;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .ascolour-nav-brand {
        grid-area: center;
        justify-self: center;
        padding: 0 6px;
    }
    .ascolour-main-nav {
        grid-area: left;
        justify-content: flex-start;
        align-items: center;
        min-width: 0;
    }
    .ascolour-main-nav .ascolour-nav-item:not(.ascolour-all-categories-item) {
        display: none;
    }
    .ascolour-main-nav .ascolour-all-categories-item > a {
        color: #fdfdfd !important;
        font-weight: 700;
        letter-spacing: 0.06em;
    }
    .ascolour-main-nav .ascolour-all-categories-item > a::after {
        display: none !important;
    }
    .ascolour-utility-nav {
        grid-area: right;
        justify-content: flex-end;
        align-items: center;
        gap: 18px;
    }
    .ascolour-utility-nav a {
        color: #000000 !important;
    }
    /* Ensure Sign In and Create Account text stays black */
    .ascolour-utility-nav li > a {
        color: #000000 !important;
    }
    .ascolour-utility-nav .utility-icon-svg path,
    .ascolour-utility-nav .utility-icon-svg {
        fill: #ffffff !important;
    }
    .ascolour-utility-nav .nav-cart-box,
    .ascolour-utility-nav .nav-cart-box a,
    .ascolour-utility-nav .nav-cart-box svg,
    .ascolour-utility-nav .nav-cart-box i {
        color: #111 !important;
    }

    .ascolour-header-hero {
        position: relative;
        width: 100%;
        height: clamp(420px, 56vw, 760px);
        overflow: hidden;
        background: #e8e8e8;
        margin-top: 0;
    }
    .ascolour-header-hero-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.45s ease;
    }
    .ascolour-header-hero-slide.is-active {
        opacity: 1;
        pointer-events: auto;
    }
    .ascolour-header-hero-link {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center top;
        background-repeat: no-repeat;
        background-attachment: scroll;
    }
    .ascolour-header-hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.55) 0%, rgba(0,0,0,0.12) 55%, rgba(0,0,0,0.06) 100%);
    }
    .ascolour-header-hero-content {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        bottom: clamp(42px, 8vw, 110px);
        z-index: 2;
        color: #fff;
        max-width: min(760px, 90vw);
        padding: 0;
        background: transparent;
        border: 0;
        border-radius: 0;
        backdrop-filter: none;
        text-align: center;
    }
    .ascolour-header-hero-eyebrow {
        display: block;
        font-size: 14px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 8px;
        opacity: 0.92;
    }
    .ascolour-header-hero-title {
        margin: 0;
        font-size: clamp(30px, 4.2vw, 54px);
        font-weight: 400;
        line-height: 1.08;
        letter-spacing: 0;
        text-transform: none;
        text-wrap: balance;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.35);
        font-family: 'Great Vibes', cursive;
        font-style: normal;
    }
    .ascolour-header-hero-title-link {
        color: inherit;
        text-decoration: none;
        display: inline-block;
        transition: opacity 0.25s ease;
    }
    .ascolour-header-hero-title-link:hover {
        opacity: 0.85;
    }
    .ascolour-header-hero-title-underlined {
        text-decoration: underline;
        text-decoration-thickness: 1.5px;
        text-underline-offset: 5px;
    }
    .ascolour-header-hero-actions {
        margin-top: 14px;
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .ascolour-header-hero-actions a {
        color: #fff;
        font-size: 28px;
        font-size: clamp(16px, 1.5vw, 32px);
        text-decoration: underline;
        text-underline-offset: 3px;
    }
    .ascolour-header-hero-dots {
        position: absolute;
        left: 50%;
        bottom: 18px;
        transform: translateX(-50%);
        display: flex;
        gap: 8px;
        z-index: 3;
    }
    .ascolour-header-hero-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: rgba(255,255,255,0.5);
        border: 0;
        padding: 0;
    }
    .ascolour-header-hero-dot.is-active {
        background: #fff;
    }

    /* ===== Cinematic hero layer — motion + grade only, design unchanged ===== */
    .ascolour-header-hero-link {
        transform: scale(1.001);
        transform-origin: 50% 45%;
        will-change: transform;
        filter: contrast(1.05) saturate(1.06);
    }
    /* Ken Burns — slow cinematic push-in on whichever slide is showing */
    .ascolour-header-hero-slide.is-active .ascolour-header-hero-link {
        animation: ascHeroKenBurns 9s ease-out both;
    }
    @keyframes ascHeroKenBurns {
        from { transform: scale(1.001); }
        to   { transform: scale(1.09); }
    }
    /* Subtle cinematic vignette — sits over the image, below the title & dots */
    .ascolour-header-hero::after {
        content: '';
        position: absolute;
        inset: 0;
        z-index: 1;
        pointer-events: none;
        background: radial-gradient(125% 115% at 50% 32%, rgba(0,0,0,0) 56%, rgba(0,0,0,0.34) 100%);
    }
    /* Fine drifting film grain for a filmic texture */
    .ascolour-header-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        z-index: 1;
        pointer-events: none;
        opacity: 0.06;
        mix-blend-mode: overlay;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        background-size: 190px 190px;
        animation: ascHeroGrain 0.7s steps(3) infinite;
    }
    @keyframes ascHeroGrain {
        0%   { transform: translate(0, 0); }
        33%  { transform: translate(-3%, 2%); }
        66%  { transform: translate(2%, -2%); }
        100% { transform: translate(0, 0); }
    }
    @media (prefers-reduced-motion: reduce) {
        .ascolour-header-hero-slide.is-active .ascolour-header-hero-link { animation: none; transform: scale(1.03); }
        .ascolour-header-hero::before { animation: none; }
    }

    .ascolour-header-hero-utility-overlay {
        display: none;
        position: absolute;
        top: 45px;
        left: 0;
        right: 0;
        z-index: 20;
        padding: 0 20px;
    }
    
    .ascolour-header-hero-utility-overlay .utility-nav-wrapper {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        column-gap: 12px;
    }

    .ascolour-header-hero-utility-overlay .utility-nav-left,
    .ascolour-header-hero-utility-overlay .utility-nav-right {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .ascolour-header-hero-utility-overlay .utility-nav-left {
        justify-content: flex-start;
    }

    .ascolour-header-hero-utility-overlay .utility-nav-right {
        justify-content: flex-end;
    }

    .ascolour-header-hero-utility-overlay .utility-nav-center {
        justify-self: center;
    }

    .ascolour-header-hero-utility-overlay .utility-nav-center img {
        height: 30px;
        width: auto;
        max-width: 140px;
        display: block;
    }
    
    .ascolour-header-hero-utility-overlay .utility-nav-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .ascolour-header-hero-utility-overlay a {
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        text-shadow: 0 1px 4px rgba(0,0,0,0.5);
        transition: all 0.2s ease;
    }
    
    .ascolour-header-hero-utility-overlay a:hover {
        color: #b8860b;
        text-shadow: 0 2px 6px rgba(0,0,0,0.7);
    }
    
    .ascolour-header-hero-utility-overlay svg,
    .ascolour-header-hero-utility-overlay i {
        filter: drop-shadow(0 1px 3px rgba(0,0,0,0.5));
    }
    
    .ascolour-header-hero-utility-overlay .utility-icon-svg path {
        fill: #fff;
    }
    
    .ascolour-header-hero-utility-overlay .nav-user-img {
        width: 32px;
        height: 32px;
        border: 2px solid rgba(255,255,255,0.8);
        box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }

    .ascolour-header-hero-utility-overlay .mobile-user-dropdown {
        position: relative;
    }

    .ascolour-header-hero-utility-overlay .mobile-user-dropdown-toggle {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        margin: 0;
        border: 0;
        background: transparent;
        cursor: pointer;
    }

    .ascolour-header-hero-utility-overlay .mobile-user-dropdown-menu {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        min-width: 150px;
        background: #000000;
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
        border: 1px solid #353030;
        overflow: hidden;
        display: none;
        z-index: 30;
    }

    .ascolour-header-hero-utility-overlay .mobile-user-dropdown-menu.show {
        display: block;
    }

    .ascolour-header-hero-utility-overlay .mobile-user-dropdown-menu a {
        display: block;
        padding: 10px 14px;
        color: #ffffff;
        font-size: 10px;
        text-decoration: none;
        text-shadow: none;
    }

    .ascolour-header-hero-utility-overlay .mobile-user-dropdown-menu a + a {
        border-top: 1px solid #efefef;
    }

    .ascolour-header-hero-utility-overlay .mobile-user-dropdown-menu a:hover {
        background: #f7f7f7;
        color: #111;
    }

    @media (min-width: 992px) {
        .ascolour-header-wrapper {
            margin-bottom: 0;
        }
        .ascolour-top-banner {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 45;
            background: rgb(0, 0, 0) !important;
            color: #ffffff !important;
            border-bottom: 0;
        }
        .ascolour-top-banner .custom-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .ascolour-top-banner .banner-item {
            color: #ffffff !important;
            font-weight: 700;
            opacity: 0.9;
        }
        .ascolour-top-banner .banner-close {
            color: #ffffff !important;
        }
        .ascolour-dark-nav {
            position: absolute;
            top: 35px;
            left: 0;
            right: 0;
            z-index: 44;
            margin-bottom: 0;
            background: rgba(0, 0, 0, 0.05) !important;
            backdrop-filter: blur(2px);

        }
        .ascolour-nav-container {
            min-height: 74px;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .ascolour-main-nav .ascolour-all-categories-item > a {
            color: #ffffff !important;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-shadow: 0 1px 3px rgba(0,0,0,0.3);
        }
        .ascolour-utility-nav a,
        .ascolour-utility-nav svg,
        .ascolour-utility-nav i {
            color: #000000 !important;
        }
        /* Ensure Sign In and Create Account text stays black on desktop */
        .ascolour-utility-nav {
            color: #ffffff !important;
        }
        .ascolour-utility-nav li > a {
            color: #ffffff !important;
        }
        .ascolour-utility-nav .utility-icon-svg path,
        .ascolour-utility-nav .utility-icon-svg {
            fill: #ffffff !important;
        }
        .ascolour-utility-nav .nav-cart-box,
        .ascolour-utility-nav .nav-cart-box a,
        .ascolour-utility-nav .nav-cart-box svg,
        .ascolour-utility-nav .nav-cart-box i {
            color: #ffffff !important;
        }
        .ascolour-utility-nav .nav-user-info h4 {
            color: #ffffff !important;
        }
        /* Dropdown menu links should remain black */
        .ascolour-utility-nav .ascolour-user-dropdown .ascolour-user-menu a {
            color: #000000 !important;
        }
        .ascolour-utility-nav .ascolour-user-dropdown .ascolour-user-menu a:hover {
            color: #000000 !important;
        }
        .ascolour-header-hero {
            height: clamp(500px, 65vw, 1000px);
            
        }
        .ascolour-header-hero-content {
            bottom: clamp(32px, 6vw, 72px);
        }
    }

    @media (max-width: 991px) {
        .ascolour-header-wrapper {
            margin-top: 0 !important;
            margin-bottom: -48px !important;
            position: relative;
            padding-top: 30px;
        }
        .ascolour-top-banner {
            position: fixed !important;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100000;
            height: 30px !important;
            background: rgb(0, 0, 0) !important;
            color: #ffffff !important;
            border-bottom: 0;
            padding: 0 12px !important;
        }
        .ascolour-top-banner .custom-container {
            max-width: 100%;
            padding: 0 !important;
        }
        .ascolour-top-banner .banner-item {
            color: #ffffff !important;
            font-weight: 700;
            opacity: 0.9;
            font-size: 10px !important;
        }
        .ascolour-top-banner .banner-close {
            color: #ffffff !important;
        }
        .ascolour-dark-nav {
            position: relative !important;
            top: auto !important;
            margin-bottom: 0 !important;
            background: rgba(255, 255, 255, 0.92) !important;
            backdrop-filter: blur(4px) !important;
            z-index: 44;
        }
        .ascolour-nav-container {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
            grid-template-areas: "left center right";
            align-items: center;
            position: relative;
            min-height: 50px !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 12px !important;
        }
        .ascolour-nav-brand {
            display: flex !important;
            grid-area: center;
            justify-self: center;
            align-items: center;
            padding: 0 !important;
            min-width: 0;
            position: absolute !important;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            z-index: 5;
        }
        .ascolour-nav-brand a {
            display: flex !important;
            align-items: center;
            justify-content: center;
        }
        .ascolour-nav-brand img {
            height: 30px !important;
            width: auto;
            max-width: 140px;
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
        #header-logo-preview {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
        .ascolour-main-nav {
            grid-area: left;
            display: flex !important;
            justify-content: flex-start;
            margin: 0 !important;
            padding: 0 !important;
            min-width: 0;
        }
        .ascolour-main-nav .ascolour-nav-item:not(.ascolour-all-categories-item) {
            display: none !important;
        }
        .ascolour-main-nav .ascolour-all-categories-item {
            margin: 0 !important;
        }
        .ascolour-main-nav .ascolour-all-categories-item > a {
            color: #ffffff !important;
            font-weight: 700;
            text-shadow: none;
            padding: 8px 6px !important;
            font-size: 12px !important;
            display: flex !important;
            align-items: center;
            gap: 3px;
            letter-spacing: 0.02em;
        }
        .ascolour-utility-nav {
            grid-area: right;
            display: flex !important;
            justify-content: flex-end;
            gap: 8px;
            margin: 0 !important;
            padding: 0 !important;
            min-width: 30px !important;
        }
        .ascolour-utility-nav .utility-nav-icon:not(:first-child),
        .ascolour-utility-nav .nav-cart-box,
        .ascolour-utility-nav .ascolour-user-dropdown {
            display: none !important;
        }
        .ascolour-utility-nav a,
        .ascolour-utility-nav svg,
        .ascolour-utility-nav i {
            color: #000000 !important;
        }
        .ascolour-utility-nav .utility-icon-svg path,
        .ascolour-utility-nav .utility-icon-svg {
            fill: #ffffff !important;
        }
        .ascolour-utility-nav .utility-nav-icon {
            padding: 8px 6px !important;
        }
        .ascolour-utility-nav li > a {
            font-size: 12px;
            white-space: nowrap;
        }
        .ascolour-header-hero {
            height: clamp(660px, 140vw, 1200px) !important;
            position: relative;
        }
        .ascolour-header-hero-content {
            left: 50%;
            transform: translateX(-50%);
            bottom: 56px;
            max-width: 92%;
            padding: 0;
            border-radius: 0;
            text-align: center;
        }
        .ascolour-header-hero-title {
            font-size: clamp(24px, 8vw, 34px);
            line-height: 1.08;
        }
        .ascolour-header-hero-utility-overlay {
            display: block !important;
            top: 5px;
            padding: 0 12px;
        }
        .ascolour-utility-nav {
            display: none !important;
        }
    }



    @media (max-width: 768px) {
        .ascolour-header-wrapper {
            margin-bottom: -46px !important;
        }
    }

    @media (max-width: 575px) {
        .ascolour-header-wrapper {
            margin-bottom: -46px !important;
        }
    }


</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const navItems = document.querySelectorAll('.ascolour-nav-item');
    const navBar = document.querySelector('.ascolour-dark-nav');
    const bannerClose = document.querySelector('.banner-close');

    let showTimeout;
    let hideTimeout;
    let currentMegaMenu = null;

    // Function to position mega menu
    function positionMegaMenu(megaMenu) {
        if (navBar) {
            const navRect = navBar.getBoundingClientRect();
            megaMenu.style.top = (navRect.bottom) + 'px';
        }
    }

    // Mega menu hover with smooth transitions
    navItems.forEach(item => {
        const megaMenu = item.querySelector('.ascolour-mega-menu');

        if (megaMenu) {
            // Show mega menu on nav item hover (desktop)
            item.addEventListener('mouseenter', function() {
                // Clear any pending hide
                clearTimeout(hideTimeout);

                // Hide any other open menu immediately
                if (currentMegaMenu && currentMegaMenu !== megaMenu) {
                    currentMegaMenu.classList.remove('show');
                }

                // Position the menu
                positionMegaMenu(megaMenu);

                // Show with slight delay
                clearTimeout(showTimeout);
                showTimeout = setTimeout(() => {
                    megaMenu.classList.add('show');
                    currentMegaMenu = megaMenu;
                }, 100);
            });

            // Hide mega menu when leaving nav item (desktop)
            item.addEventListener('mouseleave', function(e) {
                clearTimeout(showTimeout);

                // Check if mouse is moving to the mega menu
                const rect = megaMenu.getBoundingClientRect();
                const isMovingToMenu = (
                    e.clientY >= rect.top &&
                    e.clientY <= rect.bottom &&
                    e.clientX >= rect.left &&
                    e.clientX <= rect.right
                );

                if (!isMovingToMenu) {
                    hideTimeout = setTimeout(() => {
                        megaMenu.classList.remove('show');
                        currentMegaMenu = null;
                    }, 200);
                }
            });

            // Keep menu open when hovering the menu itself
            megaMenu.addEventListener('mouseenter', function() {
                clearTimeout(hideTimeout);
                clearTimeout(showTimeout);
                this.classList.add('show');
            });

            // Hide when leaving the mega menu
            megaMenu.addEventListener('mouseleave', function() {
                clearTimeout(showTimeout);
                hideTimeout = setTimeout(() => {
                    this.classList.remove('show');
                    currentMegaMenu = null;
                }, 200);
            });
        }
    });

    // Mobile: tap-to-open mega menu
    if (window.matchMedia('(max-width: 991px)').matches) {
        navItems.forEach(item => {
            const megaMenu = item.querySelector('.ascolour-mega-menu');
            const link = item.querySelector(':scope > a');
            if (megaMenu && link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    clearTimeout(hideTimeout);

                    if (currentMegaMenu && currentMegaMenu !== megaMenu) {
                        currentMegaMenu.classList.remove('show');
                    }
                    positionMegaMenu(megaMenu);

                    if (megaMenu.classList.contains('show')) {
                        megaMenu.classList.remove('show');
                        currentMegaMenu = null;
                    } else {
                        megaMenu.classList.add('show');
                        currentMegaMenu = megaMenu;
                    }
                });
            }
        });

        // Close mega menu when tapping outside
        document.addEventListener('click', function(e) {
            if (currentMegaMenu) {
                const insideNavItem = e.target.closest('.ascolour-nav-item');
                const insideMenu = e.target.closest('.ascolour-mega-menu');
                if (!insideNavItem && !insideMenu) {
                    currentMegaMenu.classList.remove('show');
                    currentMegaMenu = null;
                }
            }
        });
    }

    // Reposition on scroll/resize
    window.addEventListener('scroll', function() {
        if (currentMegaMenu) {
            positionMegaMenu(currentMegaMenu);
        }
    });

    window.addEventListener('resize', function() {
        if (currentMegaMenu) {
            positionMegaMenu(currentMegaMenu);
        }
    });

    // Close banner (force hide for mobile + desktop)
    function hideAllTopBanners() {
        document.querySelectorAll('.ascolour-top-banner').forEach(function(el) {
            el.classList.add('banner-hidden');
            el.style.setProperty('display', 'none', 'important');
        });
    }

    if (bannerClose) {
        bannerClose.addEventListener('click', hideAllTopBanners);
        bannerClose.addEventListener('touchstart', hideAllTopBanners, { passive: true });
    }
});
</script>


<header
    class="z-1020 middle-background-color-visibility stikcy-header-visibility"
    style="background-color: {{ get_setting('middle_header_bg_color') }}">
    <!-- Search Bar -->
    <div class="position-relative logo-bar-area border-bottom border-md-nonea z-1025 d-md-none">
        <div class="custom-container">
            <div class="d-flex align-items-center position-relative">
                <!-- top menu sidebar button -->
                <button type="button" class="btn d-lg-none mr-3 mr-sm-4 p-0 active" data-toggle="class-toggle"
                    data-target=".aiz-top-menu-sidebar">
                    <svg id="Component_43_1" data-name="Component 43 – 1" xmlns="http://www.w3.org/2000/svg" width="16"
                        height="16" viewBox="0 0 16 16">
                        <rect id="Rectangle_19062" data-name="Rectangle 19062" width="16" height="2"
                            transform="translate(0 7)" fill="#919199" />
                        <rect id="Rectangle_19063" data-name="Rectangle 19063" width="16" height="2" fill="#919199" />
                        <rect id="Rectangle_19064" data-name="Rectangle 19064" width="16" height="2"
                            transform="translate(0 14)" fill="#919199" />
                    </svg>

                </button>
                <!-- Header Logo - Mobile View (White Logo) - Centered -->
                <div class="position-absolute d-md-none" style="left: 50%; transform: translateX(-50%);">
                    <a class="d-block py-20px" href="{{ route('home') }}">
                        @php
                            $system_logo_white = get_setting('system_logo_white');
                        @endphp
                        @if ($system_logo_white != null)
                            <img id="header-logo-preview-mobile" src="{{ uploaded_asset($system_logo_white) }}" alt="{{ env('APP_NAME') }}"
                                class="mw-100 h-30px h-md-40px" height="40">
                        @else
                            <img id="header-logo-preview-mobile" src="{{ static_asset('assets/img/logo.png') }}" alt="{{ env('APP_NAME') }}"
                                class="mw-100 h-30px h-md-40px" height="40">
                        @endif
                    </a>
                </div>
                <!-- Search Icon for small device -->
                <div class="d-lg-none ml-auto mr-0">
                    <a class="p-2 d-block text-reset" href="javascript:void(0);" data-toggle="class-toggle"
                        data-target=".front-header-search">
                        <i class="las la-search la-flip-horizontal la-2x"></i>
                    </a>
                </div>
                <!-- Search field -->
                <div class="flex-grow-1 front-header-search d-flex align-items-center bg-white mx-xl-5">
                    <div class="position-relative flex-grow-1 px-3 px-lg-0">
                        <form action="{{ route('search') }}" method="GET" class="stop-propagation">
                            <div class="d-flex position-relative align-items-center">
                                <div class="d-lg-none" data-toggle="class-toggle" data-target=".front-header-search">
                                    <button class="btn px-2" type="button"><i
                                            class="la la-2x la-long-arrow-left"></i></button>
                                </div>
                                <div class="search-input-box">
                                    <input type="text"
                                        class="border border-soft-light form-control fs-14 hov-animate-outline"
                                        id="search" name="keyword" @isset($query) value="{{ $query }}" @endisset
                                        placeholder="{{ translate('I am shopping for...') }}" autocomplete="off">

                                    <svg id="Group_723" data-name="Group 723" xmlns="http://www.w3.org/2000/svg"
                                        width="20.001" height="20" viewBox="0 0 20.001 20">
                                        <path id="Path_3090" data-name="Path 3090"
                                            d="M9.847,17.839a7.993,7.993,0,1,1,7.993-7.993A8,8,0,0,1,9.847,17.839Zm0-14.387a6.394,6.394,0,1,0,6.394,6.394A6.4,6.4,0,0,0,9.847,3.453Z"
                                            transform="translate(-1.854 -1.854)" fill="#b5b5bf" />
                                        <path id="Path_3091" data-name="Path 3091"
                                            d="M24.4,25.2a.8.8,0,0,1-.565-.234l-6.15-6.15a.8.8,0,0,1,1.13-1.13l6.15,6.15A.8.8,0,0,1,24.4,25.2Z"
                                            transform="translate(-5.2 -5.2)" fill="#b5b5bf" />
                                    </svg>
                                </div>
                            </div>
                        </form>
                        <div class="typed-search-box stop-propagation document-click-d-none d-none bg-white rounded shadow-lg position-absolute left-0 top-100 w-100"
                            style="min-height: 200px">
                            <div class="search-preloader absolute-top-center">
                                <div class="dot-loader">
                                    <div></div>
                                    <div></div>
                                    <div></div>
                                </div>
                            </div>
                            <div class="search-nothing d-none p-3 text-center fs-16">

                            </div>
                            <div id="search-content" class="text-left">

                            </div>
                        </div>
                    </div>
                </div>
                <!-- Search box -->
                <div class="d-none d-lg-none ml-3 mr-0">
                    <div class="nav-search-box">
                        <a href="#" class="nav-box-link">
                            <i class="la la-search la-flip-horizontal d-inline-block nav-box-icon"></i>
                        </a>
                    </div>
                </div>

                @if (Auth::check() && auth()->user()->user_type == 'customer')
                    <!-- Compare -->
                    <div class="d-none d-lg-block ml-3 mr-0">
                        <div class="" id="compare">
                            @include('frontend.partials.compare')
                        </div>
                    </div>
                    <!-- Wishlist -->
                    <div class="d-none d-lg-block mr-3" style="margin-left: 36px;">
                        <div class="" id="wishlist">
                            @include('frontend.partials.wishlist')
                        </div>
                    </div>
                    <!-- Notifications -->
                    @auth
                    <ul class="list-inline mb-0 h-100 d-none d-xl-flex justify-content-end align-items-center">
                        <li class="list-inline-item ml-3 mr-3 pr-3 pl-0 dropdown" id="notification-dropdown">
                            <a class="dropdown-toggle no-arrow text-secondary fs-12" data-toggle="dropdown"
                                href="javascript:void(0);" role="button" aria-haspopup="false" aria-expanded="false">
                                <span class="position-relative d-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14.668" height="16"
                                        viewBox="0 0 14.668 16">
                                        <path id="_26._Notification" data-name="26. Notification"
                                            d="M8.333,16A3.34,3.34,0,0,0,11,14.667H5.666A3.34,3.34,0,0,0,8.333,16ZM15.06,9.78a2.457,2.457,0,0,1-.727-1.747V6a6,6,0,1,0-12,0V8.033A2.457,2.457,0,0,1,1.606,9.78,2.083,2.083,0,0,0,3.08,13.333H13.586A2.083,2.083,0,0,0,15.06,9.78Z"
                                            transform="translate(-0.999)" fill="#91919b" />
                                    </svg>
                                    @if (Auth::check() && count($user->unreadNotifications) > 0)
                                        <span
                                            class="badge badge-primary badge-inline badge-pill absolute-top-right--10px unread-notification-count">{{ count($user->unreadNotifications) }}</span>
                                    @endif
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg py-0 rounded-0">
                                <div class="p-3 bg-light border-bottom">
                                    <h6 class="mb-0">{{ translate('Notifications') }}</h6>
                                </div>
                                <div class="c-scrollbar-light overflow-auto" style="max-height:300px;">
                                    <ul class="list-group list-group-flush">
                                        @forelse($user->unreadNotifications as $notification)
                                            @php
                                                $showNotification = true;
                                                if (
                                                    $notification->type ==
                                                    'App\Notifications\PreorderNotification' &&
                                                    !addon_is_activated('preorder')
                                                ) {
                                                    $showNotification = false;
                                                }
                                            @endphp
                                            @if ($showNotification)
                                                @php
                                                    $isLinkable = true;
                                                    $notificationType = get_notification_type(
                                                        $notification->notification_type_id,
                                                        'id',
                                                    );
                                                    $notifyContent = $notificationType->getTranslation(
                                                        'default_text',
                                                    );
                                                    $notificationShowDesign = get_setting(
                                                        'notification_show_type',
                                                    );
                                                    if (
                                                        $notification->type ==
                                                        'App\Notifications\customNotification' &&
                                                        $notification->data['link'] == null
                                                    ) {
                                                        $isLinkable = false;
                                                    }
                                                @endphp
                                                <li class="list-group-item">
                                                    <div class="d-flex">
                                                        @if ($notificationShowDesign != 'only_text')
                                                            <div class="size-35px mr-2">
                                                                @php
                                                                    $notifyImageDesign = '';
                                                                    if ($notificationShowDesign == 'design_2') {
                                                                        $notifyImageDesign = 'rounded-1';
                                                                    } elseif (
                                                                        $notificationShowDesign == 'design_3'
                                                                    ) {
                                                                        $notifyImageDesign = 'rounded-circle';
                                                                    }
                                                                @endphp
                                                                <img src="{{ uploaded_asset($notificationType->image) }}"
                                                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/notification.png') }}';"
                                                                    class="img-fit h-100 {{ $notifyImageDesign }}">
                                                            </div>
                                                        @endif
                                                        <div>
                                                            @if ($notification->type == 'App\Notifications\OrderNotification')
                                                                @php
                                                                    $orderCode =
                                                                        $notification->data['order_code'];
                                                                    $route = route(
                                                                        'purchase_history.details',
                                                                        encrypt(
                                                                            $notification->data['order_id'],
                                                                        ),
                                                                    );
                                                                    $orderCode =
                                                                        "<span class='text-blue'>" .
                                                                        $orderCode .
                                                                        '</span>';
                                                                    $notifyContent = str_replace(
                                                                        '[[order_code]]',
                                                                        $orderCode,
                                                                        $notifyContent,
                                                                    );
                                                                @endphp
                                                            @elseif($notification->type == 'App\Notifications\PreorderNotification')
                                                                @php
                                                                    $orderCode =
                                                                        $notification->data['order_code'];
                                                                    $route = route(
                                                                        'preorder.order_details',
                                                                        encrypt(
                                                                            $notification->data['preorder_id'],
                                                                        ),
                                                                    );
                                                                    $orderCode =
                                                                        "<span class='text-blue'>" .
                                                                        $orderCode .
                                                                        '</span>';
                                                                    $notifyContent = str_replace(
                                                                        '[[order_code]]',
                                                                        $orderCode,
                                                                        $notifyContent,
                                                                    );
                                                                @endphp
                                                            @endif

                                                            @if ($isLinkable = true)
                                                                <a
                                                                    href="{{ route('notification.read-and-redirect', encrypt($notification->id)) }}">
                                                            @endif
                                                                <span
                                                                    class="fs-12 text-dark text-truncate-2">{!! $notifyContent !!}</span>
                                                                @if ($isLinkable = true)
                                                                    </a>
                                                                @endif
                                                        </div>
                                                    </div>
                                                </li>
                                            @endif
                                        @empty
                                            <li class="list-group-item">
                                                <div class="py-4 text-center fs-16">
                                                    {{ translate('No notification found') }}
                                                </div>
                                            </li>
                                        @endforelse
                                    </ul>
                                </div>
                                <div class="text-center border-top">
                                    <a href="{{ route('customer.all-notifications') }}"
                                        class="text-secondary fs-12 d-block py-2">
                                        {{ translate('View All Notifications') }}
                                    </a>
                                </div>
                            </div>
                        </li>
                    </ul>
                    @endauth
                @endif

                <div class="d-none d-xl-block ml-auto mr-0">
                    @auth
                        <span class="d-flex align-items-center nav-user-info py-20px @if (isAdmin()) ml-5 @endif"
                            id="nav-user-info">
                            <!-- Image -->
                            <span class="size-40px rounded-circle overflow-hidden border border-transparent nav-user-img">
                                @if ($user->avatar_original != null)
                                    <img src="{{ uploaded_asset(Auth::user()->avatar_original) }}" class="img-fit h-100" alt="{{ translate('avatar') }}"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                                @else
                                    <img src="{{ static_asset('assets/img/avatar-place.png') }}" class="image"
                                        alt="{{ translate('avatar') }}"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                                @endif
                            </span>
                            <!-- Name -->
                            <h4 class="h5 fs-14 fw-700 ml-2 mb-0 middle-text-color-visibility" style="color: {{ $middleHeaderTextColor }}">{{ $user->name }}</h4>
                        </span>
                    @else
                        <!--Login & Registration -->
                        <span class="d-flex align-items-center nav-user-info ml-3">
                            <!-- Image -->
                            <span
                                class="size-40px rounded-circle overflow-hidden border d-flex align-items-center justify-content-center nav-user-img middle-text-color-visibility" style="color: {{ $middleHeaderTextColor }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="19.902" height="20.012"
                                    viewBox="0 0 19.902 20.012">
                                    <path id="fe2df171891038b33e9624c27e96e367"
                                        d="M15.71,12.71a6,6,0,1,0-7.42,0,10,10,0,0,0-6.22,8.18,1.006,1.006,0,1,0,2,.22,8,8,0,0,1,15.9,0,1,1,0,0,0,1,.89h.11a1,1,0,0,0,.88-1.1,10,10,0,0,0-6.25-8.19ZM12,12a4,4,0,1,1,4-4A4,4,0,0,1,12,12Z"
                                        transform="translate(-2.064 -1.995)" fill="currentColor"/>
                                </svg>
                            </span>
                            <a href="{{ route('user.login') }}"
                                class="opacity-60 hov-opacity-100 fs-12 d-inline-block border-right border-soft-light border-width-2 pr-2 ml-3 middle-text-color-visibility" style="color: {{ $middleHeaderTextColor }}">{{ translate('Login') }}</a>
                            <a href="{{ route(get_setting('customer_registration_verify') === '1' ? 'registration.verification' : 'user.registration') }}"
                                {{-- <a href="{{ route('user.registration') }}" --}}
                                class="opacity-60 hov-opacity-100 fs-12 d-inline-block py-2 pl-2 middle-text-color-visibility" style="color: {{ $middleHeaderTextColor }}">{{ translate('Registration') }}</a>
                        </span>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Loged in user Menus -->
        <div class="hover-user-top-menu position-absolute top-100 left-0 right-0 z-3">
            <div class="custom-container">
                <div class="position-static float-right">
                    <div class="aiz-user-top-menu bg-white rounded-0 border-top shadow-sm" style="width:220px;">
                        <ul class="list-unstyled no-scrollbar mb-0 text-left">
                            @if (isAdmin())
                                <li class="user-top-nav-element border border-top-0" data-id="1">
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="text-truncate text-dark px-4 fs-14 d-flex align-items-center hov-column-gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                            <path id="Path_2916" data-name="Path 2916"
                                                d="M15.3,5.4,9.561.481A2,2,0,0,0,8.26,0H7.74a2,2,0,0,0-1.3.481L.7,5.4A2,2,0,0,0,0,6.92V14a2,2,0,0,0,2,2H14a2,2,0,0,0,2-2V6.92A2,2,0,0,0,15.3,5.4M10,15H6V9A1,1,0,0,1,7,8H9a1,1,0,0,1,1,1Zm5-1a1,1,0,0,1-1,1H11V9A2,2,0,0,0,9,7H7A2,2,0,0,0,5,9v6H2a1,1,0,0,1-1-1V6.92a1,1,0,0,1,.349-.76l5.74-4.92A1,1,0,0,1,7.74,1h.52a1,1,0,0,1,.651.24l5.74,4.92A1,1,0,0,1,15,6.92Z"
                                                fill="#b5b5c0" />
                                        </svg>
                                        <span
                                            class="user-top-menu-name has-transition ml-3">{{ translate('Dashboard') }}</span>
                                    </a>
                                </li>
                            @else
                                <li class="user-top-nav-element border border-top-0" data-id="1">
                                    <a href="{{ route('dashboard') }}"
                                        class="text-truncate text-dark px-4 fs-14 d-flex align-items-center hov-column-gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                            <path id="Path_2916" data-name="Path 2916"
                                                d="M15.3,5.4,9.561.481A2,2,0,0,0,8.26,0H7.74a2,2,0,0,0-1.3.481L.7,5.4A2,2,0,0,0,0,6.92V14a2,2,0,0,0,2,2H14a2,2,0,0,0,2-2V6.92A2,2,0,0,0,15.3,5.4M10,15H6V9A1,1,0,0,1,7,8H9a1,1,0,0,1,1,1Zm5-1a1,1,0,0,1-1,1H11V9A2,2,0,0,0,9,7H7A2,2,0,0,0,5,9v6H2a1,1,0,0,1-1-1V6.92a1,1,0,0,1,.349-.76l5.74-4.92A1,1,0,0,1,7.74,1h.52a1,1,0,0,1,.651.24l5.74,4.92A1,1,0,0,1,15,6.92Z"
                                                fill="#b5b5c0" />
                                        </svg>
                                        <span
                                            class="user-top-menu-name has-transition ml-3">{{ translate('Dashboard') }}</span>
                                    </a>
                                </li>
                            @endif

                            @if (isCustomer())
                                <li class="user-top-nav-element border border-top-0" data-id="1">
                                    <a href="{{ route('purchase_history.index') }}"
                                        class="text-truncate text-dark px-4 fs-14 d-flex align-items-center hov-column-gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                            <g id="Group_25261" data-name="Group 25261"
                                                transform="translate(-27.466 -542.963)">
                                                <path id="Path_2953" data-name="Path 2953"
                                                    d="M14.5,5.963h-4a1.5,1.5,0,0,0,0,3h4a1.5,1.5,0,0,0,0-3m0,2h-4a.5.5,0,0,1,0-1h4a.5.5,0,0,1,0,1"
                                                    transform="translate(22.966 537)" fill="#b5b5bf" />
                                                <path id="Path_2954" data-name="Path 2954"
                                                    d="M12.991,8.963a.5.5,0,0,1,0-1H13.5a2.5,2.5,0,0,1,2.5,2.5v10a2.5,2.5,0,0,1-2.5,2.5H2.5a2.5,2.5,0,0,1-2.5-2.5v-10a2.5,2.5,0,0,1,2.5-2.5h.509a.5.5,0,0,1,0,1H2.5a1.5,1.5,0,0,0-1.5,1.5v10a1.5,1.5,0,0,0,1.5,1.5h11a1.5,1.5,0,0,0,1.5-1.5v-10a1.5,1.5,0,0,0-1.5-1.5Z"
                                                    transform="translate(27.466 536)" fill="#b5b5bf" />
                                                <path id="Path_2955" data-name="Path 2955"
                                                    d="M7.5,15.963h1a.5.5,0,0,1,.5.5v1a.5.5,0,0,1-.5.5h-1a.5.5,0,0,1-.5-.5v-1a.5.5,0,0,1,.5-.5"
                                                    transform="translate(23.966 532)" fill="#b5b5bf" />
                                                <path id="Path_2956" data-name="Path 2956"
                                                    d="M7.5,21.963h1a.5.5,0,0,1,.5.5v1a.5.5,0,0,1-.5.5h-1a.5.5,0,0,1-.5-.5v-1a.5.5,0,0,1,.5-.5"
                                                    transform="translate(23.966 529)" fill="#b5b5bf" />
                                                <path id="Path_2957" data-name="Path 2957"
                                                    d="M7.5,27.963h1a.5.5,0,0,1,.5.5v1a.5.5,0,0,1-.5.5h-1a.5.5,0,0,1-.5-.5v-1a.5.5,0,0,1,.5-.5"
                                                    transform="translate(23.966 526)" fill="#b5b5bf" />
                                                <path id="Path_2958" data-name="Path 2958"
                                                    d="M13.5,16.963h5a.5.5,0,0,1,0,1h-5a.5.5,0,0,1,0-1"
                                                    transform="translate(20.966 531.5)" fill="#b5b5bf" />
                                                <path id="Path_2959" data-name="Path 2959"
                                                    d="M13.5,22.963h5a.5.5,0,0,1,0,1h-5a.5.5,0,0,1,0-1"
                                                    transform="translate(20.966 528.5)" fill="#b5b5bf" />
                                                <path id="Path_2960" data-name="Path 2960"
                                                    d="M13.5,28.963h5a.5.5,0,0,1,0,1h-5a.5.5,0,0,1,0-1"
                                                    transform="translate(20.966 525.5)" fill="#b5b5bf" />
                                            </g>
                                        </svg>
                                        <span
                                            class="user-top-menu-name has-transition ml-3">{{ translate('Purchase History') }}</span>
                                    </a>
                                </li>

                                @if (addon_is_activated('preorder'))
                                    <li class="user-top-nav-element border border-top-0" data-id="1">
                                        <a href="{{ route('preorder.order_list') }}"
                                            class="text-truncate text-dark px-4 fs-14 d-flex align-items-center hov-column-gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16.002"
                                                viewBox="0 0 16 16.002">
                                                <path id="Union_63" data-name="Union 63"
                                                    d="M14072,894a8,8,0,1,1,8,8A8.011,8.011,0,0,1,14072,894Zm1,0a7,7,0,1,0,7-7A7.007,7.007,0,0,0,14073,894Zm10.652,3.674-3.2-2.781a1,1,0,0,1-.953-1.756V889.5a.5.5,0,1,1,1,0v3.634a1,1,0,0,1,.5.863c0,.015,0,.029,0,.044l3.311,2.876a.5.5,0,0,1,.05.7.5.5,0,0,1-.708.049Z"
                                                    transform="translate(-14072 -885.998)" fill="#b5b5bf" />
                                            </svg>
                                            <span
                                                class="user-top-menu-name has-transition ml-3">{{ translate('Preorder List') }}</span>
                                        </a>
                                    </li>
                                @endif

                                <li class="user-top-nav-element border border-top-0" data-id="1">
                                    <a href="{{ route('digital_purchase_history.index') }}"
                                        class="text-truncate text-dark px-4 fs-14 d-flex align-items-center hov-column-gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16.001" height="16"
                                            viewBox="0 0 16.001 16">
                                            <g id="Group_25262" data-name="Group 25262"
                                                transform="translate(-1388.154 -562.604)">
                                                <path id="Path_2963" data-name="Path 2963"
                                                    d="M77.864,98.69V92.1a.5.5,0,1,0-1,0V98.69l-1.437-1.437a.5.5,0,0,0-.707.707l1.851,1.852a1,1,0,0,0,.707.293h.172a1,1,0,0,0,.707-.293l1.851-1.852a.5.5,0,0,0-.7-.713Z"
                                                    transform="translate(1318.79 478.5)" fill="#b5b5bf" />
                                                <path id="Path_2964" data-name="Path 2964"
                                                    d="M67.155,88.6a3,3,0,0,1-.474-5.963q-.009-.089-.015-.179a5.5,5.5,0,0,1,10.977-.718,3.5,3.5,0,0,1-.989,6.859h-1.5a.5.5,0,0,1,0-1l1.5,0a2.5,2.5,0,0,0,.417-4.967.5.5,0,0,1-.417-.5,4.5,4.5,0,1,0-8.908.866.512.512,0,0,1,.009.121.5.5,0,0,1-.52.479,2,2,0,1,0-.162,4l.081,0h2a.5.5,0,0,1,0,1Z"
                                                    transform="translate(1324 486)" fill="#b5b5bf" />
                                            </g>
                                        </svg>
                                        <span
                                            class="user-top-menu-name has-transition ml-3">{{ translate('Downloads') }}</span>
                                    </a>
                                </li>
                                @if (get_setting('conversation_system') == 1)
                                    <li class="user-top-nav-element border border-top-0" data-id="1">
                                        <a href="{{ route('conversations.index') }}"
                                            class="text-truncate text-dark px-4 fs-14 d-flex align-items-center hov-column-gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                                <g id="Group_25263" data-name="Group 25263"
                                                    transform="translate(1053.151 256.688)">
                                                    <path id="Path_3012" data-name="Path 3012"
                                                        d="M134.849,88.312h-8a2,2,0,0,0-2,2v5a2,2,0,0,0,2,2v3l2.4-3h5.6a2,2,0,0,0,2-2v-5a2,2,0,0,0-2-2m1,7a1,1,0,0,1-1,1h-8a1,1,0,0,1-1-1v-5a1,1,0,0,1,1-1h8a1,1,0,0,1,1,1Z"
                                                        transform="translate(-1178 -341)" fill="#b5b5bf" />
                                                    <path id="Path_3013" data-name="Path 3013"
                                                        d="M134.849,81.312h8a1,1,0,0,1,1,1v5a1,1,0,0,1-1,1h-.5a.5.5,0,0,0,0,1h.5a2,2,0,0,0,2-2v-5a2,2,0,0,0-2-2h-8a2,2,0,0,0-2,2v.5a.5.5,0,0,0,1,0v-.5a1,1,0,0,1,1-1"
                                                        transform="translate(-1182 -337)" fill="#b5b5bf" />
                                                    <path id="Path_3014" data-name="Path 3014"
                                                        d="M131.349,93.312h5a.5.5,0,0,1,0,1h-5a.5.5,0,0,1,0-1"
                                                        transform="translate(-1181 -343.5)" fill="#b5b5bf" />
                                                    <path id="Path_3015" data-name="Path 3015"
                                                        d="M131.349,99.312h5a.5.5,0,1,1,0,1h-5a.5.5,0,1,1,0-1"
                                                        transform="translate(-1181 -346.5)" fill="#b5b5bf" />
                                                </g>
                                            </svg>
                                            <span
                                                class="user-top-menu-name has-transition ml-3">{{ translate('Conversations') }}</span>
                                        </a>
                                    </li>
                                @endif

                                @if (get_setting('wallet_system') == 1)
                                    <li class="user-top-nav-element border border-top-0" data-id="1">
                                        <a href="{{ route('wallet.index') }}"
                                            class="text-truncate text-dark px-4 fs-14 d-flex align-items-center hov-column-gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                                width="16" height="16" viewBox="0 0 16 16">
                                                <defs>
                                                    <clipPath id="clip-path1">
                                                        <rect id="Rectangle_1386" data-name="Rectangle 1386" width="16"
                                                            height="16" fill="#b5b5bf" />
                                                    </clipPath>
                                                </defs>
                                                <g id="Group_8102" data-name="Group 8102" clip-path="url(#clip-path1)">
                                                    <path id="Path_2936" data-name="Path 2936"
                                                        d="M13.5,4H13V2.5A2.5,2.5,0,0,0,10.5,0h-8A2.5,2.5,0,0,0,0,2.5v11A2.5,2.5,0,0,0,2.5,16h11A2.5,2.5,0,0,0,16,13.5v-7A2.5,2.5,0,0,0,13.5,4M2.5,1h8A1.5,1.5,0,0,1,12,2.5V4H2.5a1.5,1.5,0,0,1,0-3M15,11H10a1,1,0,0,1,0-2h5Zm0-3H10a2,2,0,0,0,0,4h5v1.5A1.5,1.5,0,0,1,13.5,15H2.5A1.5,1.5,0,0,1,1,13.5v-9A2.5,2.5,0,0,0,2.5,5h11A1.5,1.5,0,0,1,15,6.5Z"
                                                        fill="#b5b5bf" />
                                                </g>
                                            </svg>
                                            <span
                                                class="user-top-menu-name has-transition ml-3">{{ translate('My Wallet') }}</span>
                                        </a>
                                    </li>
                                @endif
                                <li class="user-top-nav-element border border-top-0" data-id="1">
                                    <a href="{{ route('support_ticket.index') }}"
                                        class="text-truncate text-dark px-4 fs-14 d-flex align-items-center hov-column-gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16.001"
                                            viewBox="0 0 16 16.001">
                                            <g id="Group_25259" data-name="Group 25259" transform="translate(-316 -1066)">
                                                <path id="Subtraction_184" data-name="Subtraction 184"
                                                    d="M16427.109,902H16420a8.015,8.015,0,1,1,8-8,8.278,8.278,0,0,1-1.422,4.535l1.244,2.132a.81.81,0,0,1,0,.891A.791.791,0,0,1,16427.109,902ZM16420,887a7,7,0,1,0,0,14h6.283c.275,0,.414,0,.549-.111s-.209-.574-.34-.748l0,0-.018-.022-1.064-1.6A6.829,6.829,0,0,0,16427,894a6.964,6.964,0,0,0-7-7Z"
                                                    transform="translate(-16096 180)" fill="#b5b5bf" />
                                                <path id="Union_12" data-name="Union 12"
                                                    d="M16414,895a1,1,0,1,1,1,1A1,1,0,0,1,16414,895Zm.5-2.5V891h.5a2,2,0,1,0-2-2h-1a3,3,0,1,1,3.5,2.958v.54a.5.5,0,1,1-1,0Zm-2.5-3.5h1a.5.5,0,1,1-1,0Z"
                                                    transform="translate(-16090.998 183.001)" fill="#b5b5bf" />
                                            </g>
                                        </svg>
                                        <span
                                            class="user-top-menu-name has-transition ml-3">{{ translate('Support Ticket') }}</span>
                                    </a>
                                </li>
                            @endif
                            <li class="user-top-nav-element border border-top-0" data-id="1">
                                <a href="{{ route('logout') }}"
                                    class="text-truncate px-4 fs-14 d-flex align-items-center hov-column-gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="15.999"
                                        viewBox="0 0 16 15.999">
                                        <g id="Group_25503" data-name="Group 25503" transform="translate(-24.002 -377)">
                                            <g id="Group_25265" data-name="Group 25265"
                                                transform="translate(-216.534 -160)">
                                                <path id="Subtraction_192" data-name="Subtraction 192"
                                                    d="M12052.535,2920a8,8,0,0,1-4.569-14.567l.721.72a7,7,0,1,0,7.7,0l.721-.72a8,8,0,0,1-4.567,14.567Z"
                                                    transform="translate(-11803.999 -2367)" fill="#d43533" />
                                            </g>
                                            <rect id="Rectangle_19022" data-name="Rectangle 19022" width="1" height="8"
                                                rx="0.5" transform="translate(31.5 377)" fill="#d43533" />
                                        </g>
                                    </svg>
                                    <span
                                        class="user-top-menu-name has-transition ml-3 text-dark">{{ translate('Logout') }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Bar -->
    <div class="d-none  position-relative h-50px bottom-background-color-visibility" style="background-color: {{ get_setting('bottom_header_bg_color') }}">
        <div class="custom-container h-100">
            <div class="d-flex h-100">
                <!-- Categoty Menu Button -->
                <div class="d-none d-xl-block all-category has-transition bg-black-10" id="category-menu-bar">
                    <div class="px-3 h-100"
                        style="padding-top: 12px;padding-bottom: 12px; width:270px; cursor: pointer;">
                        <div class="d-flex align-items-center justify-content-between bottom-text-color-visibility" style="color: {{ $bottomHeaderTextColor }}">
                            <div>
                                <span class="fw-700 fs-16 mr-3">{{ translate('Categories') }}</span>
                                <a href="{{ route('categories.all') }}" class="text-reset categoriesAll">
                                    <span
                                        class="d-none d-lg-inline-block animate-underline-white">({{ translate('See All') }})</span>
                                </a>
                            </div>
                            <i class="las la-angle-down has-transition" id="category-menu-bar-icon"
                                style="font-size: 1.2rem !important"></i>
                        </div>
                    </div>
                </div>
                <!-- Header Menus -->
                <div class="ml-xl-4 w-100 overflow-hidden">
                    <div class="d-flex align-items-center justify-content-center justify-content-xl-start h-100">
                        <ul class="list-inline mb-0 pl-0 hor-swipe c-scrollbar-light">
                            @if (get_setting('header_menu_labels') != null)
                                @foreach (json_decode(get_setting('header_menu_labels'), true) as $key => $value)
                                    <li class="list-inline-item mr-0 animate-underline-white">
                                        <a href="{{ json_decode(get_setting('header_menu_links'), true)[$key] }}"
                                            class="fs-13 px-3 py-3 d-inline-block fw-700 header_menu_links hov-bg-black-10 bottom-text-color-visibility
                                                                    @if (url()->current() == json_decode(get_setting('header_menu_links'), true)[$key]) active @endif" style="color: {{ $bottomHeaderTextColor }}">
                                            {{ translate($value) }}
                                        </a>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                </div>
                <!-- Cart -->
                <div class="d-none d-xl-block align-self-stretch ml-5 mr-0 has-transition"
                    data-hover="dropdown">
                    <div class="nav-cart-box dropdown h-100" id="cart_items" style="width: max-content;">
                        @include('frontend.partials.cart.cart')
                    </div>
                </div>
            </div>
        </div>
        <!-- Categoty Menus -->
        <div class="hover-category-menu position-absolute w-100 top-100 left-0 right-0 z-3 d-none"
            id="click-category-menu">
            <div class="custom-container">
                <div class="d-flex position-relative">
                    <div class="position-static">
                        @include('frontend.' . get_setting('homepage_select') . '.partials.category_menu')
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Banner (Dynamic) -->
    @php
        $showTopBanner = get_setting('top_banner_visibility') == '1';
        $topBanners = \App\Models\TopBanner::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();
    @endphp
    @if($showTopBanner && $topBanners->count() > 0)
    <style>
        /* Force top banner to show on mobile/tablet */
        @media (max-width: 991px) {
            .ascolour-top-banner { display: flex !important; visibility: visible !important; }
        }
        @media (max-width: 575px) {
            .ascolour-top-banner { display: flex !important; visibility: visible !important; }
            .ascolour-top-banner .banner-item { font-size: 11px; }
        }
    </style>
    <div class="top-navbar z-1035 h-35px h-sm-auto top-background-color-visibility ascolour-top-banner"
        style=" display: block;">
        <div class="custom-container">
            <div class="d-flex align-items-center justify-content-center w-100 banner-content-wrapper">
                <div class="flex-grow-1 d-flex justify-content-center">
                    <div class="banner-ticker text-center">
                        @foreach($topBanners as $banner)
                            <span class="banner-item">{{ $banner->content }}</span>
                        @endforeach
                        @foreach($topBanners as $banner)
                            <span class="banner-item" aria-hidden="true">{{ $banner->content }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="ascolour-header-wrapper">
    <!-- Main Navigation Bar -->
    <nav class="ascolour-dark-nav bottom-background-color-visibility smart-hide smart-scroll @if (get_setting('header_stikcy') == 'on') sticky-top @endif">
        <div class="ascolour-nav-container" >
            <!-- Logo -->
            <!-- <a href="{{ route('home') }}" class="ascolour-logo">
                {{ strtolower(get_setting('site_name', 'ascolour')) }}.
            </a> -->
            <!-- Logo - Desktop View (Regular Logo) -->
            <div class="col-auto pl-0 pr-3 d-flex align-items-center ascolour-nav-brand">
                    <a class="d-block py-20px" href="{{ route('home') }}">
                        @php
                            $header_logo = get_setting('header_logo');
                        @endphp
                        @if ($header_logo != null)
                            <img id="header-logo-preview" src="{{ uploaded_asset($header_logo) }}" alt="{{ env('APP_NAME') }}"
                                class="mw-75 h-30px h-md-40px" height="40">
                        @else
                            <img id="header-logo-preview" src="{{ static_asset('assets/img/logo.png') }}" alt="{{ env('APP_NAME') }}"
                                class="mw-75 h-30px h-md-40px" height="40">
                        @endif
                    </a>
                </div>

            <!-- Center Navigation -->
            <ul class="ascolour-main-nav aiz-category-menu">
                @php
                    $selectedCategoryIds = json_decode(get_setting('header_selected_categories', '[]'), true) ?? [];
                    if (!empty($selectedCategoryIds) && count($selectedCategoryIds) > 0) {
                        $categories = \App\Models\Category::with(['childrenCategories.childrenCategories'])
                            ->where('level', 0)
                            ->whereIn('id', $selectedCategoryIds)
                            ->get();

                        // Sort by the order they were selected
                        $mainCategories = $categories->sortBy(function($category) use ($selectedCategoryIds) {
                            return array_search($category->id, $selectedCategoryIds);
                        })->values();
                    } else {
                        // Fallback to first 2 categories if none selected
                        $mainCategories = \App\Models\Category::with(['childrenCategories.childrenCategories'])
                            ->where('level', 0)
                            ->orderBy('order_level', 'desc')
                            ->take(2)
                            ->get();
                    }
                @endphp

                <li class="ascolour-nav-item">
                    <a href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                @foreach ($mainCategories as $category)
                    <li class="ascolour-nav-item">
                        <a href="{{ route('products.category', $category->slug) }}">
                            {{ $category->getTranslation('name') }}
                        </a>

                        <!-- Mega Menu Dropdown -->
                        @php
                            $categoryChildren = $category->childrenCategories ?? collect();
                        @endphp
                        @if ($categoryChildren->count() > 0)
                            <div class="ascolour-mega-menu">
                                <div class="ascolour-mega-wrapper">
                                    <div class="ascolour-mega-content">
                                        @foreach($categoryChildren as $childCategory)
                                            <div class="ascolour-category-item">
                                                <!-- Parent Category with Image -->
                                                <a href="{{ route('products.category', $childCategory->slug) }}" class="ascolour-parent-category">
                                                    @if($childCategory->banner)
                                                        <img src="{{ uploaded_asset($childCategory->banner) }}"
                                                             alt="{{ $childCategory->getTranslation('name') }}"
                                                             class="ascolour-category-image-small"
                                                             onerror="this.src='{{ static_asset('assets/img/placeholder.jpg') }}'">
                                                    @else
                                                        <div class="ascolour-category-image-small" style="background: linear-gradient(135deg, #404040 0%, #2b2b2b 100%); display: flex; align-items: center; justify-content: center; color: #b8860b; font-size: 20px; font-weight: bold;">
                                                            {{ substr($childCategory->getTranslation('name'), 0, 1) }}
                                                        </div>
                                                    @endif
                                                    <h3 class="ascolour-column-title" style="margin: 0;">
                                                        {{ $childCategory->getTranslation('name') }}
                                                    </h3>
                                                </a>

                                                <!-- Child Categories with Images -->
                                                @php
                                                    $subCategoryChildren = $childCategory->childrenCategories ?? collect();
                                                @endphp
                                                @if ($subCategoryChildren->count() > 0)
                                                    <div>
                                                        @foreach($subCategoryChildren->take(6) as $subCategory)
                                                            <a href="{{ route('products.category', $subCategory->slug) }}" class="ascolour-child-category-item">
                                                                @if($subCategory->banner)
                                                                    <img src="{{ uploaded_asset($subCategory->banner) }}"
                                                                         alt="{{ $subCategory->getTranslation('name') }}"
                                                                         class="ascolour-child-category-image"
                                                                         onerror="this.src='{{ static_asset('assets/img/placeholder.jpg') }}'">
                                                                @else
                                                                    <div class="ascolour-child-category-image" style="background: linear-gradient(135deg, #555 0%, #404040 100%); display: flex; align-items: center; justify-content: center; color: #b8860b; font-size: 14px; font-weight: bold;">
                                                                        {{ substr($subCategory->getTranslation('name'), 0, 1) }}
                                                                    </div>
                                                                @endif
                                                                <span style="color: #999; font-size: 14px;">
                                                                    {{ $subCategory->getTranslation('name') }}
                                                                </span>
                                                            </a>
                                                        @endforeach
                                                        @if($subCategoryChildren->count() > 6)
                                                            <a href="{{ route('products.category', $childCategory->slug) }}" class="ascolour-child-category-item" style="color: #b8860b;">
                                                                <span style="margin-left: 42px; font-weight: 600;">
                                                                    {{ translate('View All') }} ({{ $subCategoryChildren->count() }}) →
                                                                </span>
                                                            </a>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </li>
                @endforeach



                <!-- Additional Menu Items -->
                @if (get_setting('header_menu_labels') != null)
                    @foreach (json_decode(get_setting('header_menu_labels'), true) as $key => $value)
                        <li class="ascolour-nav-item">
                            <a href="{{ json_decode(get_setting('header_menu_links'), true)[$key] }}"
                               class="@if (strtolower($value) == 'outlet') text-warning @endif">
                                {{ translate($value) }}
                            </a>
                        </li>
                    @endforeach
                @endif

                <li class="ascolour-nav-item ascolour-all-categories-item">
                    <a href="{{ route('categories.all') }}">
                        {{ translate('All Categories') }}
                    </a>

                    <!-- All Categories Mega Menu -->
                    <div class="ascolour-mega-menu">
                        <div class="ascolour-mega-wrapper">
                            <div class="ascolour-mega-content">
                                @php
                                    $allCategories = \App\Models\Category::with(['childrenCategories.childrenCategories'])->where('parent_id', 0)->orderBy('order_level', 'desc')->get();
                                @endphp

                                @foreach($allCategories as $mainCategory)
                                    <div class="ascolour-category-item">
                                        <!-- Parent Category with Image -->
                                        <a href="{{ route('products.category', $mainCategory->slug) }}" class="ascolour-parent-category">
                                            @if($mainCategory->banner)
                                                <img src="{{ uploaded_asset($mainCategory->banner) }}"
                                                     alt="{{ $mainCategory->getTranslation('name') }}"
                                                     class="ascolour-category-image-small"
                                                     onerror="this.src='{{ static_asset('assets/img/placeholder.jpg') }}'">
                                            @else
                                                <div class="ascolour-category-image-small" style="background: linear-gradient(135deg, #404040 0%, #2b2b2b 100%); display: flex; align-items: center; justify-content: center; color: #b8860b; font-size: 20px; font-weight: bold;">
                                                    {{ substr($mainCategory->getTranslation('name'), 0, 1) }}
                                                </div>
                                            @endif
                                            <h3 class="ascolour-column-title" style="margin: 0;">
                                                {{ $mainCategory->getTranslation('name') }}
                                            </h3>
                                        </a>

                                        <!-- Child Categories with Images -->
                                        @php
                                            $mainCategoryChildren = $mainCategory->childrenCategories ?? collect();
                                        @endphp
                                        @if ($mainCategoryChildren->count() > 0)
                                            <div>
                                                @foreach($mainCategoryChildren->take(6) as $childCategory)
                                                    <a href="{{ route('products.category', $childCategory->slug) }}" class="ascolour-child-category-item">
                                                        @if($childCategory->banner)
                                                            <img src="{{ uploaded_asset($childCategory->banner) }}"
                                                                 alt="{{ $childCategory->getTranslation('name') }}"
                                                                 class="ascolour-child-category-image"
                                                                 onerror="this.src='{{ static_asset('assets/img/placeholder.jpg') }}'">
                                                        @else
                                                            <div class="ascolour-child-category-image" style="background: linear-gradient(135deg, #555 0%, #404040 100%); display: flex; align-items: center; justify-content: center; color: #b8860b; font-size: 14px; font-weight: bold;">
                                                                {{ substr($childCategory->getTranslation('name'), 0, 1) }}
                                                            </div>
                                                        @endif
                                                        <span style="color: #999; font-size: 14px;">
                                                            {{ $childCategory->getTranslation('name') }}
                                                        </span>
                                                    </a>
                                                @endforeach
                                                @if($mainCategoryChildren->count() > 6)
                                                    <a href="{{ route('products.category', $mainCategory->slug) }}" class="ascolour-child-category-item" style="color: #b8860b;">
                                                        <span style="margin-left: 42px; font-weight: 600;">
                                                            {{ translate('View All') }} ({{ $mainCategoryChildren->count() }}) →
                                                        </span>
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </li>


                <li class="ascolour-nav-item">
                    <a href="#">
                        {{ translate('About') }}
                    </a>

                    <!-- About Mega Menu Dropdown -->
                    <div class="ascolour-mega-menu">
                        <div class="ascolour-mega-wrapper">
                            <div class="ascolour-mega-content">
                                <!-- Contact Us Section -->
                                <div class="ascolour-category-item">
                                    <h3 class="ascolour-column-title" style="margin: 0 0 15px 0; padding-bottom: 10px; border-bottom: 1px solid #404040; color: #b8860b; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
                                        {{ translate('Contact Us') }}
                                    </h3>
                                    <a href="{{ route('contact') }}" class="ascolour-child-category-item">
                                        <div class="ascolour-child-category-image" style="background: linear-gradient(135deg, #555 0%, #404040 100%); display: flex; align-items: center; justify-content: center; color: #b8860b; font-size: 14px; font-weight: bold;">
                                            <i class="las la-envelope"></i>
                                        </div>
                                        <span style="color: #999; font-size: 14px;">
                                            {{ translate('Contact Us') }}
                                        </span>
                                    </a>
                                </div>

                                <!-- About Us Section -->
                                <div class="ascolour-category-item">
                                    <h3 class="ascolour-column-title" style="margin: 0 0 15px 0; padding-bottom: 10px; border-bottom: 1px solid #404040; color: #b8860b; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
                                        {{ translate('About Us') }}
                                    </h3>
                                    <div>
                                        <a href="{{ route('about') }}" class="ascolour-child-category-item">
                                            <div class="ascolour-child-category-image" style="background: linear-gradient(135deg, #555 0%, #404040 100%); display: flex; align-items: center; justify-content: center; color: #b8860b; font-size: 14px; font-weight: bold;">
                                                <i class="las la-info-circle"></i>
                                            </div>
                                            <span style="color: #999; font-size: 14px;">
                                                {{ translate('About Us') }}
                                            </span>
                                        </a>
                                        <a href="{{ route('terms') }}" class="ascolour-child-category-item">
                                            <div class="ascolour-child-category-image" style="background: linear-gradient(135deg, #555 0%, #404040 100%); display: flex; align-items: center; justify-content: center; color: #b8860b; font-size: 14px; font-weight: bold;">
                                                <i class="las la-file-contract"></i>
                                            </div>
                                            <span style="color: #999; font-size: 14px;">
                                                {{ translate('Terms & Conditions') }}
                                            </span>
                                        </a>
                                        <a href="{{ route('returnpolicy') }}" class="ascolour-child-category-item">
                                            <div class="ascolour-child-category-image" style="background: linear-gradient(135deg, #555 0%, #404040 100%); display: flex; align-items: center; justify-content: center; color: #b8860b; font-size: 14px; font-weight: bold;">
                                                <i class="las la-undo"></i>
                                            </div>
                                            <span style="color: #999; font-size: 14px;">
                                                {{ translate('Return Policy') }}
                                            </span>
                                        </a>
                                        <a href="{{ route('supportpolicy') }}" class="ascolour-child-category-item">
                                            <div class="ascolour-child-category-image" style="background: linear-gradient(135deg, #555 0%, #404040 100%); display: flex; align-items: center; justify-content: center; color: #b8860b; font-size: 14px; font-weight: bold;">
                                                <i class="las la-headset"></i>
                                            </div>
                                            <span style="color: #999; font-size: 14px;">
                                                {{ translate('Support Policy') }}
                                            </span>
                                        </a>
                                        <a href="{{ route('privacypolicy') }}" class="ascolour-child-category-item">
                                            <div class="ascolour-child-category-image" style="background: linear-gradient(135deg, #555 0%, #404040 100%); display: flex; align-items: center; justify-content: center; color: #b8860b; font-size: 14px; font-weight: bold;">
                                                <i class="las la-shield-alt"></i>
                                            </div>
                                            <span style="color: #999; font-size: 14px;">
                                                {{ translate('Privacy Policy') }}
                                            </span>
                                        </a>
                                    </div>
                                </div>

                                <!-- Social Section -->
                                <div class="ascolour-category-item">
                                    <h3 class="ascolour-column-title" style="margin: 0 0 15px 0; padding-bottom: 10px; border-bottom: 1px solid #404040; color: #b8860b; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
                                        {{ translate('Social') }}
                                    </h3>
                                    <div>
                                        @if ( get_setting('show_social_links') )
                                            @if (!empty(get_setting('instagram_link')))
                                                <a href="{{ get_setting('instagram_link') }}" target="_blank" class="ascolour-child-category-item">
                                                    <div class="ascolour-child-category-image" style="background: linear-gradient(135deg, #555 0%, #404040 100%); display: flex; align-items: center; justify-content: center; color: #b8860b; font-size: 14px; font-weight: bold;">
                                                        <i class="lab la-instagram"></i>
                                                    </div>
                                                    <span style="color: #999; font-size: 14px;">
                                                        {{ translate('Instagram') }}
                                                    </span>
                                                </a>
                                            @endif
                                            @if (!empty(get_setting('facebook_link')))
                                                <a href="{{ get_setting('facebook_link') }}" target="_blank" class="ascolour-child-category-item">
                                                    <div class="ascolour-child-category-image" style="background: linear-gradient(135deg, #555 0%, #404040 100%); display: flex; align-items: center; justify-content: center; color: #b8860b; font-size: 14px; font-weight: bold;">
                                                        <i class="lab la-facebook-f"></i>
                                                    </div>
                                                    <span style="color: #999; font-size: 14px;">
                                                        {{ translate('Facebook') }}
                                                    </span>
                                                </a>
                                            @endif
                                            @if (!empty(get_setting('twitter_link')))
                                                <a href="{{ get_setting('twitter_link') }}" target="_blank" class="ascolour-child-category-item">
                                                    <div class="ascolour-child-category-image" style="background: linear-gradient(135deg, #555 0%, #404040 100%); display: flex; align-items: center; justify-content: center; color: #b8860b; font-size: 14px; font-weight: bold;">
                                                        <i class="lab la-twitter"></i>
                                                    </div>
                                                    <span style="color: #999; font-size: 14px;">
                                                        {{ translate('Twitter') }}
                                                    </span>
                                                </a>
                                            @endif
                                            @if (!empty(get_setting('youtube_link')))
                                                <a href="{{ get_setting('youtube_link') }}" target="_blank" class="ascolour-child-category-item">
                                                    <div class="ascolour-child-category-image" style="background: linear-gradient(135deg, #555 0%, #404040 100%); display: flex; align-items: center; justify-content: center; color: #b8860b; font-size: 14px; font-weight: bold;">
                                                        <i class="lab la-youtube"></i>
                                                    </div>
                                                    <span style="color: #999; font-size: 14px;">
                                                        {{ translate('YouTube') }}
                                                    </span>
                                                </a>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

            </ul>

            <!-- Right Utility Nav -->
            <ul class="ascolour-utility-nav">
                <li><a href="#" onclick="toggleSearch(); return false;" class="utility-nav-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" class="utility-icon-svg">
                        <path d="M9.847,17.839a7.993,7.993,0,1,1,7.993-7.993A8,8,0,0,1,9.847,17.839Zm0-14.387a6.394,6.394,0,1,0,6.394,6.394A6.4,6.4,0,0,0,9.847,3.453Z" transform="translate(-1.854 -1.854)" fill="#fff"/>
                        <path d="M24.4,25.2a.8.8,0,0,1-.565-.234l-6.15-6.15a.8.8,0,0,1,1.13-1.13l6.15,6.15A.8.8,0,0,1,24.4,25.2Z" transform="translate(-5.2 -5.2)" fill="#fff"/>
                    </svg></a></li>

                 <!-- Notifications -->
                 @auth
                 <ul class="list-inline mb-0 h-100 d-none d-xl-flex justify-content-end align-items-center">
                        <li class="list-inline-item ml-0 mr-0 pr-0 pl-0 dropdown" id="notification-dropdown-utility">
                            <a class="dropdown-toggle no-arrow text-secondary fs-12 utility-nav-icon" data-toggle="dropdown"
                                href="javascript:void(0);" role="button" aria-haspopup="false" aria-expanded="false">
                                <span class="position-relative d-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14.668" height="16"
                                        viewBox="0 0 14.668 16" class="utility-icon-svg">
                                        <path id="_26._Notification" data-name="26. Notification"
                                            d="M8.333,16A3.34,3.34,0,0,0,11,14.667H5.666A3.34,3.34,0,0,0,8.333,16ZM15.06,9.78a2.457,2.457,0,0,1-.727-1.747V6a6,6,0,1,0-12,0V8.033A2.457,2.457,0,0,1,1.606,9.78,2.083,2.083,0,0,0,3.08,13.333H13.586A2.083,2.083,0,0,0,15.06,9.78Z"
                                            transform="translate(-0.999)" fill="#91919b" />
                                    </svg>
                                    @if (Auth::check() && count($user->unreadNotifications) > 0)
                                        <span
                                            class="badge badge-primary badge-inline badge-pill absolute-top-right--10px unread-notification-count">{{ count($user->unreadNotifications) }}</span>
                                    @endif
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg py-0 rounded-0">
                                <div class="p-3 bg-light border-bottom">
                                    <h6 class="mb-0">{{ translate('Notifications') }}</h6>
                                </div>
                                <div class="c-scrollbar-light overflow-auto" style="max-height:300px;">
                                    <ul class="list-group list-group-flush">
                                        @forelse($user->unreadNotifications as $notification)
                                            @php
                                                $showNotification = true;
                                                if (
                                                    $notification->type ==
                                                    'App\Notifications\PreorderNotification' &&
                                                    !addon_is_activated('preorder')
                                                ) {
                                                    $showNotification = false;
                                                }
                                            @endphp
                                            @if ($showNotification)
                                                @php
                                                    $isLinkable = true;
                                                    $notificationType = get_notification_type(
                                                        $notification->notification_type_id,
                                                        'id',
                                                    );
                                                    $notifyContent = $notificationType->getTranslation(
                                                        'default_text',
                                                    );
                                                    $notificationShowDesign = get_setting(
                                                        'notification_show_type',
                                                    );
                                                    if (
                                                        $notification->type ==
                                                        'App\Notifications\customNotification' &&
                                                        $notification->data['link'] == null
                                                    ) {
                                                        $isLinkable = false;
                                                    }
                                                @endphp
                                                <li class="list-group-item">
                                                    <div class="d-flex">
                                                        @if ($notificationShowDesign != 'only_text')
                                                            <div class="size-35px mr-2">
                                                                @php
                                                                    $notifyImageDesign = '';
                                                                    if ($notificationShowDesign == 'design_2') {
                                                                        $notifyImageDesign = 'rounded-1';
                                                                    } elseif (
                                                                        $notificationShowDesign == 'design_3'
                                                                    ) {
                                                                        $notifyImageDesign = 'rounded-circle';
                                                                    }
                                                                @endphp
                                                                <img src="{{ uploaded_asset($notificationType->image) }}"
                                                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/notification.png') }}';"
                                                                    class="img-fit h-100 {{ $notifyImageDesign }}">
                                                            </div>
                                                        @endif
                                                        <div>
                                                            @if ($notification->type == 'App\Notifications\OrderNotification')
                                                                @php
                                                                    $orderCode =
                                                                        $notification->data['order_code'];
                                                                    $route = route(
                                                                        'purchase_history.details',
                                                                        encrypt(
                                                                            $notification->data['order_id'],
                                                                        ),
                                                                    );
                                                                    $orderCode =
                                                                        "<span class='text-blue'>" .
                                                                        $orderCode .
                                                                        '</span>';
                                                                    $notifyContent = str_replace(
                                                                        '[[order_code]]',
                                                                        $orderCode,
                                                                        $notifyContent,
                                                                    );
                                                                @endphp
                                                            @elseif($notification->type == 'App\Notifications\PreorderNotification')
                                                                @php
                                                                    $orderCode =
                                                                        $notification->data['order_code'];
                                                                    $route = route(
                                                                        'preorder.order_details',
                                                                        encrypt(
                                                                            $notification->data['preorder_id'],
                                                                        ),
                                                                    );
                                                                    $orderCode =
                                                                        "<span class='text-blue'>" .
                                                                        $orderCode .
                                                                        '</span>';
                                                                    $notifyContent = str_replace(
                                                                        '[[order_code]]',
                                                                        $orderCode,
                                                                        $notifyContent,
                                                                    );
                                                                @endphp
                                                            @endif

                                                            @if ($isLinkable = true)
                                                                <a
                                                                    href="{{ route('notification.read-and-redirect', encrypt($notification->id)) }}">
                                                            @endif
                                                                <span
                                                                    class="fs-12 text-dark text-truncate-2">{!! $notifyContent !!}</span>
                                                                @if ($isLinkable = true)
                                                                    </a>
                                                                @endif
                                                        </div>
                                                    </div>
                                                </li>
                                            @endif
                                        @empty
                                            <li class="list-group-item">
                                                <div class="py-4 text-center fs-16">
                                                    {{ translate('No notification found') }}
                                                </div>
                                            </li>
                                        @endforelse
                                    </ul>
                                </div>
                                <div class="text-center border-top">
                                    <a href="{{ route('customer.all-notifications') }}"
                                        class="text-secondary fs-12 d-block py-2">
                                        {{ translate('View All Notifications') }}
                                    </a>
                                </div>
                            </div>
                        </li>
                    </ul>
                    @endauth


                <li><!-- Cart -->
                <div class="d-none d-xl-block align-self-stretch ml-0 mr-0 has-transition"
                    data-hover="dropdown">
                    <div class="nav-cart-box dropdown p-0" id="cart_items" style="width: max-content;">
                        @include('frontend.partials.cart.cart')
                    </div>
                </div></li>
                <!-- <li><a href="{{ route('cart') }}">Cart</a></li> -->
                @auth
                    <li class="ascolour-user-dropdown position-relative">

                        <a href="javascript:void(0);" class="d-flex align-items-center utility-nav-icon">
                        <span class="d-flex align-items-center nav-user-info py-20px @if (isAdmin()) ml-0 @endif"
                            id="nav-user-info">
                            <!-- Image -->
                            <span class="size-40px rounded-circle overflow-hidden border border-transparent nav-user-img">
                                @if ($user->avatar_original != null)
                                    <img src="{{ uploaded_asset(Auth::user()->avatar_original) }}" class="img-fit h-100" alt="{{ translate('avatar') }}"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                                @else
                                    <img src="{{ static_asset('assets/img/avatar-place.png') }}" class="image"
                                        alt="{{ translate('avatar') }}"
                                        onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                                @endif
                            </span>
                            <!-- Name -->
                            <h4 class="h5 fs-14 fw-700 ml-2 mb-0 middle-text-color-visibility" style="color: {{ $middleHeaderTextColor }}">{{ $user->name }}</h4>
                        </span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" class="ml-2 utility-icon-svg">
                                <path d="M6,8L0,0H12Z" fill="#fff"/>
                            </svg>
                        </a>

                        <!-- User Dropdown Menu -->
                        <div class="ascolour-user-menu">
                            <ul>
                                @if(isAdmin())
                                    <li>
                                        <a href="{{ route('admin.dashboard') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                                <path d="M15.3,5.4,9.561.481A2,2,0,0,0,8.26,0H7.74a2,2,0,0,0-1.3.481L.7,5.4A2,2,0,0,0,0,6.92V14a2,2,0,0,0,2,2H14a2,2,0,0,0,2-2V6.92A2,2,0,0,0,15.3,5.4M10,15H6V9A1,1,0,0,1,7,8H9a1,1,0,0,1,1,1Zm5-1a1,1,0,0,1-1,1H11V9A2,2,0,0,0,9,7H7A2,2,0,0,0,5,9v6H2a1,1,0,0,1-1-1V6.92a1,1,0,0,1,.349-.76l5.74-4.92A1,1,0,0,1,7.74,1h.52a1,1,0,0,1,.651.24l5.74,4.92A1,1,0,0,1,15,6.92Z" fill="#333"/>
                                            </svg>
                                            {{ translate('Dashboard') }}
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ route('dashboard') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                                <path d="M15.3,5.4,9.561.481A2,2,0,0,0,8.26,0H7.74a2,2,0,0,0-1.3.481L.7,5.4A2,2,0,0,0,0,6.92V14a2,2,0,0,0,2,2H14a2,2,0,0,0,2-2V6.92A2,2,0,0,0,15.3,5.4M10,15H6V9A1,1,0,0,1,7,8H9a1,1,0,0,1,1,1Zm5-1a1,1,0,0,1-1,1H11V9A2,2,0,0,0,9,7H7A2,2,0,0,0,5,9v6H2a1,1,0,0,1-1-1V6.92a1,1,0,0,1,.349-.76l5.74-4.92A1,1,0,0,1,7.74,1h.52a1,1,0,0,1,.651.24l5.74,4.92A1,1,0,0,1,15,6.92Z" fill="#333"/>
                                            </svg>
                                            {{ translate('Dashboard') }}
                                        </a>
                                    </li>
                                @endif
                                @if(isCustomer())
                                    <li>
                                        <a href="{{ route('purchase_history.index') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                                <g transform="translate(-27.466 -542.963)">
                                                    <path d="M14.5,5.963h-4a1.5,1.5,0,0,0,0,3h4a1.5,1.5,0,0,0,0-3m0,2h-4a.5.5,0,0,1,0-1h4a.5.5,0,0,1,0,1" transform="translate(22.966 537)" fill="#333"/>
                                                </g>
                                            </svg>
                                            {{ translate('Orders') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('wishlists.index') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                                <path d="M8,16l-1.1-1C2.8,11.2,0,8.7,0,5.5A4.482,4.482,0,0,1,4.5,1,4.888,4.888,0,0,1,8,2.6,4.888,4.888,0,0,1,11.5,1,4.482,4.482,0,0,1,16,5.5c0,3.2-2.8,5.7-6.9,9.5Z" fill="#333"/>
                                            </svg>
                                            {{ translate('Wishlist') }}
                                        </a>
                                    </li>
                                    <li class="user-top-nav-element border border-top-0" data-id="1">
                                    <a href="{{ route('purchase_history.index') }}"
                                        class="text-truncate text-dark px-4 fs-14 d-flex align-items-center hov-column-gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                            <g id="Group_25261" data-name="Group 25261"
                                                transform="translate(-27.466 -542.963)">
                                                <path id="Path_2953" data-name="Path 2953"
                                                    d="M14.5,5.963h-4a1.5,1.5,0,0,0,0,3h4a1.5,1.5,0,0,0,0-3m0,2h-4a.5.5,0,0,1,0-1h4a.5.5,0,0,1,0,1"
                                                    transform="translate(22.966 537)" fill="#b5b5bf" />
                                                <path id="Path_2954" data-name="Path 2954"
                                                    d="M12.991,8.963a.5.5,0,0,1,0-1H13.5a2.5,2.5,0,0,1,2.5,2.5v10a2.5,2.5,0,0,1-2.5,2.5H2.5a2.5,2.5,0,0,1-2.5-2.5v-10a2.5,2.5,0,0,1,2.5-2.5h.509a.5.5,0,0,1,0,1H2.5a1.5,1.5,0,0,0-1.5,1.5v10a1.5,1.5,0,0,0,1.5,1.5h11a1.5,1.5,0,0,0,1.5-1.5v-10a1.5,1.5,0,0,0-1.5-1.5Z"
                                                    transform="translate(27.466 536)" fill="#b5b5bf" />
                                                <path id="Path_2955" data-name="Path 2955"
                                                    d="M7.5,15.963h1a.5.5,0,0,1,.5.5v1a.5.5,0,0,1-.5.5h-1a.5.5,0,0,1-.5-.5v-1a.5.5,0,0,1,.5-.5"
                                                    transform="translate(23.966 532)" fill="#b5b5bf" />
                                                <path id="Path_2956" data-name="Path 2956"
                                                    d="M7.5,21.963h1a.5.5,0,0,1,.5.5v1a.5.5,0,0,1-.5.5h-1a.5.5,0,0,1-.5-.5v-1a.5.5,0,0,1,.5-.5"
                                                    transform="translate(23.966 529)" fill="#b5b5bf" />
                                                <path id="Path_2957" data-name="Path 2957"
                                                    d="M7.5,27.963h1a.5.5,0,0,1,.5.5v1a.5.5,0,0,1-.5.5h-1a.5.5,0,0,1-.5-.5v-1a.5.5,0,0,1,.5-.5"
                                                    transform="translate(23.966 526)" fill="#b5b5bf" />
                                                <path id="Path_2958" data-name="Path 2958"
                                                    d="M13.5,16.963h5a.5.5,0,0,1,0,1h-5a.5.5,0,0,1,0-1"
                                                    transform="translate(20.966 531.5)" fill="#b5b5bf" />
                                                <path id="Path_2959" data-name="Path 2959"
                                                    d="M13.5,22.963h5a.5.5,0,0,1,0,1h-5a.5.5,0,0,1,0-1"
                                                    transform="translate(20.966 528.5)" fill="#b5b5bf" />
                                                <path id="Path_2960" data-name="Path 2960"
                                                    d="M13.5,28.963h5a.5.5,0,0,1,0,1h-5a.5.5,0,0,1,0-1"
                                                    transform="translate(20.966 525.5)" fill="#b5b5bf" />
                                            </g>
                                        </svg>
                                        <span
                                            class="user-top-menu-name has-transition ml-3">{{ translate('Purchase History') }}</span>
                                    </a>
                                </li>

                                @if (addon_is_activated('preorder'))
                                    <li class="user-top-nav-element border border-top-0" data-id="1">
                                        <a href="{{ route('preorder.order_list') }}"
                                            class="text-truncate text-dark px-4 fs-14 d-flex align-items-center hov-column-gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16.002"
                                                viewBox="0 0 16 16.002">
                                                <path id="Union_63" data-name="Union 63"
                                                    d="M14072,894a8,8,0,1,1,8,8A8.011,8.011,0,0,1,14072,894Zm1,0a7,7,0,1,0,7-7A7.007,7.007,0,0,0,14073,894Zm10.652,3.674-3.2-2.781a1,1,0,0,1-.953-1.756V889.5a.5.5,0,1,1,1,0v3.634a1,1,0,0,1,.5.863c0,.015,0,.029,0,.044l3.311,2.876a.5.5,0,0,1,.05.7.5.5,0,0,1-.708.049Z"
                                                    transform="translate(-14072 -885.998)" fill="#b5b5bf" />
                                            </svg>
                                            <span
                                                class="user-top-menu-name has-transition ml-3">{{ translate('Preorder List') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (get_setting('wallet_system') == 1)
                                    <li class="user-top-nav-element border border-top-0" data-id="1">
                                        <a href="{{ route('wallet.index') }}"
                                            class="text-truncate text-dark px-4 fs-14 d-flex align-items-center hov-column-gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                                width="16" height="16" viewBox="0 0 16 16">
                                                <defs>
                                                    <clipPath id="clip-path1">
                                                        <rect id="Rectangle_1386" data-name="Rectangle 1386" width="16"
                                                            height="16" fill="#b5b5bf" />
                                                    </clipPath>
                                                </defs>
                                                <g id="Group_8102" data-name="Group 8102" clip-path="url(#clip-path1)">
                                                    <path id="Path_2936" data-name="Path 2936"
                                                        d="M13.5,4H13V2.5A2.5,2.5,0,0,0,10.5,0h-8A2.5,2.5,0,0,0,0,2.5v11A2.5,2.5,0,0,0,2.5,16h11A2.5,2.5,0,0,0,16,13.5v-7A2.5,2.5,0,0,0,13.5,4M2.5,1h8A1.5,1.5,0,0,1,12,2.5V4H2.5a1.5,1.5,0,0,1,0-3M15,11H10a1,1,0,0,1,0-2h5Zm0-3H10a2,2,0,0,0,0,4h5v1.5A1.5,1.5,0,0,1,13.5,15H2.5A1.5,1.5,0,0,1,1,13.5v-9A2.5,2.5,0,0,0,2.5,5h11A1.5,1.5,0,0,1,15,6.5Z"
                                                        fill="#b5b5bf" />
                                                </g>
                                            </svg>
                                            <span
                                                class="user-top-menu-name has-transition ml-3">{{ translate('My Wallet') }}</span>
                                        </a>
                                    </li>
                                @endif
                                <li class="user-top-nav-element border border-top-0" data-id="1">
                                    <a href="{{ route('support_ticket.index') }}"
                                        class="text-truncate text-dark px-4 fs-14 d-flex align-items-center hov-column-gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16.001"
                                            viewBox="0 0 16 16.001">
                                            <g id="Group_25259" data-name="Group 25259" transform="translate(-316 -1066)">
                                                <path id="Subtraction_184" data-name="Subtraction 184"
                                                    d="M16427.109,902H16420a8.015,8.015,0,1,1,8-8,8.278,8.278,0,0,1-1.422,4.535l1.244,2.132a.81.81,0,0,1,0,.891A.791.791,0,0,1,16427.109,902ZM16420,887a7,7,0,1,0,0,14h6.283c.275,0,.414,0,.549-.111s-.209-.574-.34-.748l0,0-.018-.022-1.064-1.6A6.829,6.829,0,0,0,16427,894a6.964,6.964,0,0,0-7-7Z"
                                                    transform="translate(-16096 180)" fill="#b5b5bf" />
                                                <path id="Union_12" data-name="Union 12"
                                                    d="M16414,895a1,1,0,1,1,1,1A1,1,0,0,1,16414,895Zm.5-2.5V891h.5a2,2,0,1,0-2-2h-1a3,3,0,1,1,3.5,2.958v.54a.5.5,0,1,1-1,0Zm-2.5-3.5h1a.5.5,0,1,1-1,0Z"
                                                    transform="translate(-16090.998 183.001)" fill="#b5b5bf" />
                                            </g>
                                        </svg>
                                        <span
                                            class="user-top-menu-name has-transition ml-3">{{ translate('Support Ticket') }}</span>
                                    </a>
                                </li>
                                @endif
                                <li class="border-top">
                                    <a href="{{ route('logout') }}" class="text-danger">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                            <g transform="translate(-24.002 -377)">
                                                <path d="M12052.535,2920a8,8,0,0,1-4.569-14.567l.721.72a7,7,0,1,0,7.7,0l.721-.72a8,8,0,0,1-4.567,14.567Z" transform="translate(-11803.999 -2367)" fill="#d43533"/>
                                                <rect width="1" height="8" rx="0.5" transform="translate(31.5 377)" fill="#d43533"/>
                                            </g>
                                        </svg>
                                        {{ translate('Logout') }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @else
                    <li><a href="{{ route('user.login') }}">Sign In</a></li>
                    <li><a href="{{ route(get_setting('customer_registration_verify') === '1' ? 'registration.verification' : 'user.registration') }}">Create Account</a></li>
                @endauth
            </ul>
        </div>
    </nav>

    @php
        $selectedCategoryIds = json_decode(get_setting('header_selected_categories', '[]'), true) ?? [];
        if (!empty($selectedCategoryIds) && count($selectedCategoryIds) > 0) {
            $heroCategories = \App\Models\Category::where('level', 0)
                ->whereIn('id', $selectedCategoryIds)
                ->get()
                ->sortBy(function ($category) use ($selectedCategoryIds) {
                    return array_search($category->id, $selectedCategoryIds);
                })
                ->values();
        } else {
            $heroCategories = get_level_zero_categories()->take(2);
        }
        $isHomePage = Route::currentRouteName() == 'home';
    @endphp
    @if ($heroCategories->count())
        <section class="ascolour-header-hero" id="ascolourHeaderHero">
            <!-- Utility Nav Overlay for Mobile -->
            <div class="ascolour-header-hero-utility-overlay">
                <div class="utility-nav-wrapper">
                    <div class="utility-nav-left">
                        <div class="d-flex align-items-center justify-content-start position-relative" style="z-index: 1050; height: 56px;">
                            <button type="button" class="btn bg-transparent border-0 d-lg-none mr-3 mr-sm-4 p-2 active"
                                style="box-shadow: none;" data-toggle="class-toggle" data-target=".aiz-top-menu-sidebar">
                                <svg id="Component_43_1" data-name="Component 43 – 1" xmlns="http://www.w3.org/2000/svg" width="16"
                                    height="16" viewBox="0 0 16 16">
                                    <rect id="Rectangle_19062" data-name="Rectangle 19062" width="16" height="2"
                                        transform="translate(0 7)" fill="#ffffff" />
                                    <rect id="Rectangle_19063" data-name="Rectangle 19063" width="16" height="2" fill="#ffffff" />
                                    <rect id="Rectangle_19064" data-name="Rectangle 19064" width="16" height="2"
                                        transform="translate(0 14)" fill="#ffffff" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="utility-nav-center">
                        <a href="{{ route('home') }}" aria-label="{{ env('APP_NAME') }}">
                            @php
                                $header_logo_overlay = get_setting('header_logo');
                            @endphp
                            @if ($header_logo_overlay != null)
                                <img src="{{ uploaded_asset($header_logo_overlay) }}" alt="{{ env('APP_NAME') }}">
                            @else
                                <img src="{{ static_asset('assets/img/logo.png') }}" alt="{{ env('APP_NAME') }}">
                            @endif
                        </a>
                    </div>

                    <div class="utility-nav-right">

                        <div class="utility-nav-item">
                            <a href="#" onclick="toggleSearch(); return false;" style="display: flex; align-items: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" class="utility-icon-svg" style="display: block;">
                                    <path d="M9.847,17.839a7.993,7.993,0,1,1,7.993-7.993A8,8,0,0,1,9.847,17.839Zm0-14.387a6.394,6.394,0,1,0,6.394,6.394A6.4,6.4,0,0,0,9.847,3.453Z" transform="translate(-1.854 -1.854)" fill="#fff"/>
                                    <path d="M24.4,25.2a.8.8,0,0,1-.565-.234l-6.15-6.15a.8.8,0,0,1,1.13-1.13l6.15,6.15A.8.8,0,0,1,24.4,25.2Z" transform="translate(-5.2 -5.2)" fill="#fff"/>
                                </svg>
                            </a>
                        </div>
                    
                    @auth
                        <!-- Cart -->
                        <div class="utility-nav-item">
                            <a href="{{ route('cart') }}" style="display: flex; align-items: center; position: relative;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 16 16" class="utility-icon-svg" style="display: block;">
                                    <path d="M.5,1A.5.5,0,0,1,0,.5.5.5,0,0,1,.5,0H1.778a2,2,0,0,1,1.929,1.474L4.23,3.486A.251.251,0,0,0,4.47,3.5h9.112a1.5,1.5,0,0,1,1.434,1.938l-1.2,4A1.5,1.5,0,0,1,12.382,10.5H6.118a1.5,1.5,0,0,1-1.434-1.062L2.176,1.586A1,1,0,0,0,1.222,1H.5ZM14,13a1.5,1.5,0,1,1-1.5-1.5A1.5,1.5,0,0,1,14,13Zm-9,0A1.5,1.5,0,1,1,3.5,11.5,1.5,1.5,0,0,1,5,13Z" fill="#fff"/>
                                </svg>
                                @php
                                    $cartCount = count(Session::get('cart', []));
                                @endphp
                                @if($cartCount > 0)
                                    <span style="position: absolute; top: -8px; right: -8px; background: #b8860b; color: #fff; border-radius: 50%; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 700;">{{ $cartCount }}</span>
                                @endif
                            </a>
                        </div>
                        
                        <!-- User Profile -->
                        <div class="utility-nav-item mobile-user-dropdown">
                            <button type="button" class="mobile-user-dropdown-toggle" id="mobileUserMenuToggle" aria-expanded="false" aria-label="{{ translate('User menu') }}">
                                <span class="nav-user-img" style="display: block; border-radius: 50%; overflow: hidden; width: 32px; height: 32px;">
                                    @if ($user->avatar_original != null)
                                        <img src="{{ uploaded_asset(Auth::user()->avatar_original) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ translate('avatar') }}" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}'">
                                    @else
                                        <img src="{{ static_asset('assets/img/avatar-place.png') }}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ translate('avatar') }}">
                                    @endif
                                </span>
                            </button>
                            <div class="mobile-user-dropdown-menu" id="mobileUserMenu">
                                <a href="{{ isAdmin() ? route('admin.dashboard') : route('dashboard') }}">{{ translate('Profile') }}</a>
                                <a href="{{ route('logout') }}">{{ translate('Logout') }}</a>
                            </div>
                        </div>
                    @else
                        <!-- Sign In -->
                        <div class="utility-nav-item">
                            <a href="{{ route('user.login') }}" aria-label="Sign In" style="display: flex; align-items: center; justify-content: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                    <circle cx="11" cy="11" r="10" stroke="#fff" stroke-width="2"/>
                                    <path d="M11 11C12.6569 11 14 9.65685 14 8C14 6.34315 12.6569 5 11 5C9.34315 5 8 6.34315 8 8C8 9.65685 9.34315 11 11 11Z" stroke="#fff" stroke-width="1.5"/>
                                    <path d="M5.5 17C5.5 14.5147 8.13401 13 11 13C13.866 13 16.5 14.5147 16.5 17" stroke="#fff" stroke-width="1.5"/>
                                </svg>
                            </a>
                        </div>
                        
                        <!-- Create Account
                        <div class="utility-nav-item">
                            <a href="{{ route(get_setting('customer_registration_verify') === '1' ? 'registration.verification' : 'user.registration') }}">{{ translate('Join') }}</a>
                        </div>
                         -->
                    @endauth
                    </div>
                </div>
            </div>
            
            @foreach ($heroCategories as $index => $category)
                @php
                    $heroBannerImage = $category->banner ? uploaded_asset($category->banner) : static_asset('assets/img/placeholder-rect.jpg');
                    $heroCategoryUrl = route('products.category', $category->slug);
                    $heroCategoryName = mb_strtolower(trim($category->getTranslation('name')));
                    $isGenderCategory = in_array($heroCategoryName, ['men', 'women']);
                    $heroDisplayTitle = $heroCategoryName === 'men'
                        ? 'For Him'
                        : ($heroCategoryName === 'women' ? 'For Her' : $category->getTranslation('name'));
                @endphp
                <div class="ascolour-header-hero-slide {{ $index === 0 ? 'is-active' : '' }}" data-header-hero-slide="{{ $index }}">
                    <a href="{{ $heroCategoryUrl }}" class="ascolour-header-hero-link" style="background-image: url('{{ $heroBannerImage }}');"></a>
                    <div class="ascolour-header-hero-overlay"></div>
                    <div class="ascolour-header-hero-content">
                        <a href="{{ $heroCategoryUrl }}" class="ascolour-header-hero-title-link">
                            <h2 class="ascolour-header-hero-title {{ $isGenderCategory ? 'ascolour-header-hero-title-underlined' : '' }}">{{ $heroDisplayTitle }}</h2>
                        </a>
                    </div>
                </div>
            @endforeach

            @if ($heroCategories->count() > 1)
                <div class="ascolour-header-hero-dots">
                    @foreach ($heroCategories as $index => $category)
                        <button type="button" class="ascolour-header-hero-dot {{ $index === 0 ? 'is-active' : '' }}" data-header-hero-dot="{{ $index }}" aria-label="Slide {{ $index + 1 }}"></button>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
        </div>

        <style>
            .column-title {
                font-size: 12px;
                font-weight: 700;
                margin-bottom: 10px;
                text-transform: uppercase;
                color: #111;
                font-family: sans-serif;
            }
            .navbar.sticky-top {
                position: fixed;
                top: 0;
                width: 100%;
                z-index: 1000;
            }

            .site-header {
                margin-top: 0;
            }
            .smart-scroll {
                position: fixed;
                top: 0;
                right: 0;
                left: 0;
                z-index: 1030;
                transition: transform 0.3s ease-in-out;
                background: transparent;
            }

            .smart-hide {
                transition: opacity 0.4s ease, transform 0.4s ease, visibility 0.4s;
            }

            .nav-hidden {
                opacity: 0;
                visibility: hidden;
                transform: translateY(-20px);
            }
            /* Sticky nav adjustments: remove blur and offset downward to reveal hero/slider */
            .ascolour-dark-nav.sticky-top {
                backdrop-filter: none !important;
                background:transparent !important;
                top: 36px !important;
            }
            /* On small screens keep sticky nav at top */
            @media (max-width: 991px) {
                .ascolour-dark-nav.sticky-top {
                    top: 30px !important;
                }
            }
        </style>

        <script>
            window.addEventListener('scroll', function () {
                const nav = document.querySelector('.smart-hide');
                if (!nav) return;
                if (window.scrollY > 50) {
                    nav.classList.add('nav-hidden');
                } else {
                    nav.classList.remove('nav-hidden');
                }
            });
        </script>

        <script>
document.addEventListener('DOMContentLoaded', function() {
            const mobileUserMenuToggle = document.getElementById('mobileUserMenuToggle');
            const mobileUserMenu = document.getElementById('mobileUserMenu');

            if (mobileUserMenuToggle && mobileUserMenu) {
                mobileUserMenuToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    mobileUserMenu.classList.toggle('show');
                    this.setAttribute('aria-expanded', mobileUserMenu.classList.contains('show') ? 'true' : 'false');
                });

                document.addEventListener('click', function(e) {
                    if (!mobileUserMenu.contains(e.target) && !mobileUserMenuToggle.contains(e.target)) {
                        mobileUserMenu.classList.remove('show');
                        mobileUserMenuToggle.setAttribute('aria-expanded', 'false');
                    }
                });
            }

    const heroSection = document.getElementById('ascolourHeaderHero');
    if (!heroSection) return;

    const slides = heroSection.querySelectorAll('[data-header-hero-slide]');
    const dots = heroSection.querySelectorAll('[data-header-hero-dot]');
    if (!slides.length) return;

    let current = 0;
    let timer = null;

    function showSlide(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach(function(slide, i) {
            slide.classList.toggle('is-active', i === current);
        });
        dots.forEach(function(dot, i) {
            dot.classList.toggle('is-active', i === current);
        });
    }

    function startAuto() {
        if (slides.length <= 1) return;
        if (timer) clearInterval(timer);
        timer = setInterval(function() {
            showSlide(current + 1);
        }, 5000);
    }

    dots.forEach(function(dot, index) {
        dot.addEventListener('click', function() {
            showSlide(index);
            startAuto();
        });
    });

    showSlide(0);
    startAuto();
});
</script>
</header>

<script>
    // Handle notification dropdown - call nonLinkableNotificationRead when dropdown is shown
    // NOTE: jQuery (vendors.js) is loaded near the bottom of the page, and Laravel
    // Debugbar runs jQuery.noConflict(true) which strips the global `$` mid-page. This
    // script lives in the header, so `$` is not available yet when it parses. Wait for
    // jQuery before binding to avoid "Uncaught TypeError: $ is not a function".
    (function () {
        function bind(jq) {
            jq(function () {
                // Handle both notification dropdowns
                jq('#notification-dropdown, #notification-dropdown-utility').on('show.bs.dropdown', function(e) {
                    if (typeof nonLinkableNotificationRead === 'function') {
                        try {
                            nonLinkableNotificationRead();
                        } catch(error) {
                            console.error('Error calling nonLinkableNotificationRead:', error);
                        }
                    }
                });

                // Banner close button (desktop + mobile touch)
                jq(document)
                    .off('click.bannerClose touchstart.bannerClose touchend.bannerClose', '.banner-close')
                    .on('click.bannerClose touchstart.bannerClose touchend.bannerClose', '.banner-close', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        jq('.ascolour-top-banner').each(function() {
                            this.classList.add('banner-hidden');
                            this.style.setProperty('display', 'none', 'important');
                        });
                    });
            });
        }
        (function wait() {
            if (window.jQuery) { bind(window.jQuery); }
            else { setTimeout(wait, 50); }
        })();
    })();
</script>
