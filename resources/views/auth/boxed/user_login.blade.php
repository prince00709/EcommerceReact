@extends('frontend.layouts.app')

@section('content')
<div class="aiz-main-wrapper d-flex flex-column justify-content-md-center bg-white">
    <section class="bg-white overflow-hidden position-relative">
        <div class="row">
            <div class="col-xxl-6 col-xl-9 col-lg-10 col-md-7 mx-auto py-lg-4">
                <div class="card shadow-none rounded-0 border-0">
                    <div class="row no-gutters">

                        <!-- Left Side Image -->
                        <div class="col-lg-6 position-relative">
                            <img src="{{ uploaded_asset(get_setting('customer_login_page_image')) }}" 
                                 alt="{{ translate('Customer Login Page Image') }}" 
                                 class="img-fit login-left-image">

                            <!-- Fun Scroll Arrow (Mobile Only) -->
                            <div class="scroll-to-form-arrow d-block d-lg-none">
                                <i class="las la-arrow-down"></i>
                            </div>
                        </div>

                        <!-- Right Side Form -->
                        <div class="col-lg-6 p-4 p-lg-5 d-flex flex-column justify-content-center right-content" id="welcome-back-section">
                            
                            <!-- Site Icon -->
                            <div class="size-48px mb-3 mx-auto mx-lg-0">
                                <img src="{{ uploaded_asset(get_setting('site_icon')) }}" alt="{{ translate('Site Icon')}}" class="img-fit h-100">
                            </div>

                            <!-- Titles -->
                            <div class="text-center text-lg-left">
                                <h1 class="fs-20 fs-md-24 fw-700 text-primary" style="text-transform: uppercase;">{{ translate('Welcome Back !')}}</h1>
                                <h5 class="fs-14 fw-400 text-dark">{{ translate('Login to your account')}}</h5>
                            </div>

                            <!-- Login form -->
                            <div class="pt-3">
                                <form class="form-default loginForm" id="user-login-form" role="form" action="{{ route('login') }}" method="POST">
                                    @csrf
                                    <!-- Email / Phone -->
                                    @if (addon_is_activated('otp_system'))
                                        <div class="form-group phone-form-group mb-1">
                                            <label for="phone" class="fs-12 fw-700 text-soft-dark">{{ translate('Phone') }}</label>
                                            <input type="tel" id="phone-code" class="form-control rounded-0" value="{{ old('phone') }}" name="phone" autocomplete="off">
                                        </div>
                                        <input type="hidden" name="country_code" value="">
                                        <div class="form-group email-form-group mb-1 d-none">
                                            <label for="email" class="fs-12 fw-700 text-soft-dark">{{ translate('Email') }}</label>
                                            <input type="email" class="form-control rounded-0" value="{{ old('email') }}" name="email" id="email" autocomplete="off">
                                        </div>
                                        <div class="form-group text-right">
                                            <button class="btn btn-link p-0 text-primary fs-12 fw-400" type="button" onclick="toggleEmailPhone(this)"><i>*{{ translate('Use Email Instead') }}</i></button>
                                        </div>
                                    @else
                                        <div class="form-group">
                                            <label for="email" class="fs-12 fw-700 text-soft-dark">{{ translate('Email') }}</label>
                                            <input type="email" class="form-control rounded-0" value="{{ old('email') }}" name="email" id="email" autocomplete="off">
                                        </div>
                                    @endif

                                    <!-- Password -->
                                    <div class="password-login-block">
                                        <div class="form-group">
                                            <label for="password" class="fs-12 fw-700 text-soft-dark">{{ translate('Password') }}</label>
                                            <div class="position-relative">
                                                <input type="password" class="form-control rounded-0" placeholder="{{ translate('Password')}}" name="password" id="password">
                                                <i class="password-toggle las la-2x la-eye"></i>
                                            </div>
                                        </div>

                                        <!-- Remember / Forgot -->
                                        <div class="row mb-2">
                                            <div class="col-5">
                                                <label class="aiz-checkbox">
                                                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                                    <span class="fs-12 fw-400 text-gray-dark hov-text-primary">{{ translate('Remember Me') }}</span>
                                                    <span class="aiz-square-check"></span>
                                                </label>
                                            </div>
                                            <div class="col-7 text-right">
                                                @if(get_setting('login_with_otp'))
                                                    <a href="javascript:void(0);" class="text-reset fs-12 fw-400 text-gray-dark hov-text-primary toggle-login-with-otp" onclick="toggleLoginPassOTP(this)">{{ translate('Login With OTP') }} / </a>
                                                @endif
                                                <a href="{{ route('password.request') }}" class="text-reset fs-12 fw-400 text-gray-dark hov-text-primary"><u>{{ translate('Forgot password?')}}</u></a>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="mb-4 mt-4">
                                        <button type="submit" class="btn btn-primary btn-block fw-700 fs-14 rounded-0 submit-button">{{ translate('Login') }}</button>
                                    </div>
                                </form>

                                <!-- Register -->
                                <p class="fs-12 text-gray mb-0">
                                    {{ translate('Dont have an account?')}}
                                    <a href="{{ route(get_setting('customer_registration_verify') === '1' ? 'registration.verification' : 'user.registration') }}" class="ml-2 fs-14 fw-700 animate-underline-primary">{{ translate('Register Now')}}</a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Back Button -->
                    <div class="mt-3 mr-4 mr-md-0">
                        <a href="{{ url()->previous() }}" class="ml-auto fs-14 fw-700 d-flex align-items-center text-primary" style="max-width: fit-content;">
                            <i class="las la-arrow-left fs-20 mr-1"></i>
                            {{ translate('Back to Previous Page')}}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('script')
<script>
    function autoFillCustomer(){
        $('#email').val('customer@example.com');
        $('#password').val('123456');
    }

    // Scroll arrow trigger
    document.addEventListener('DOMContentLoaded', function() {
        const arrow = document.querySelector('.scroll-to-form-arrow');
        const targetSection = document.getElementById('welcome-back-section');
        if(arrow && targetSection) {
            arrow.addEventListener('click', function() {
                targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }
    });
</script>

@if(get_setting('google_recaptcha') == 1 && get_setting('recaptcha_customer_login') == 1)
<script src="https://www.google.com/recaptcha/api.js?render={{ env('CAPTCHA_KEY') }}"></script>
<script type="text/javascript">
document.getElementById('user-login-form').addEventListener('submit', function(e) {
    e.preventDefault();
    grecaptcha.ready(function() {
        grecaptcha.execute(`{{ env('CAPTCHA_KEY') }}`, {action: 'register'}).then(function(token) {
            var input = document.createElement('input');
            input.setAttribute('type', 'hidden');
            input.setAttribute('name', 'g-recaptcha-response');
            input.setAttribute('value', token);
            e.target.appendChild(input);

            var actionInput = document.createElement('input');
            actionInput.setAttribute('type', 'hidden');
            actionInput.setAttribute('name', 'recaptcha_action');
            actionInput.setAttribute('value', 'recaptcha_customer_login');
            e.target.appendChild(actionInput);
            
            e.target.submit();
        });
    });
});
</script>
@endif

<style>
/* ========================= */
/* Login Page Responsive Fix  */
/* ========================= */
.login-left-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

@media (max-width: 991px) {
    .login-left-image {
        height: auto;
        max-width: 100%;
        margin-bottom: 1rem;
    }
    .right-content {
        padding-top: 1rem !important;
        padding-bottom: 1rem !important;
    }
}

/* ========================= */
/* Fun Scroll Arrow          */
/* ========================= */
.scroll-to-form-arrow {
    position: absolute;
    bottom: 75px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 3rem;
    font-weight: bold;
    color: #007bff;
    animation: bounce 1.5s infinite;
    cursor: pointer;
    z-index: 10;
    transition: color 0.3s ease;
}
.scroll-to-form-arrow:hover {
    color: #0056b3;
}
@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
    40% { transform: translateX(-50%) translateY(-15px); }
    60% { transform: translateX(-50%) translateY(-7px); }
}
</style>
@endsection