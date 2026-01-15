<!DOCTYPE html>

<html lang="en">

<!-- begin::Head -->

<head>
    <meta charset="utf-8" />
    <title>Login - {{ config('app.name') }}</title>
    <meta name="description" content="Sistem Informasi Terpadu Kesehatan Kerja dan Olahraga">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">

    <!-- <script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous"></script> -->

        <script src="{{ asset('assets/vendor/js/app.js') }}"></script>

        <!--begin::Web font -->
        <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.16/webfont.js"></script>
        <script>
            WebFont.load({
                google: {
                    "families": ["Poppins:300,400,500,600,700", "Roboto:300,400,500,600,700"]
                },
                active: function() {
                    sessionStorage.fonts = true;
                }
            });
        </script>

        <!--end::Web font -->

        <!--begin::Global Theme Styles -->
        <link href="{{ asset('assets/vendor/redprintUnity/css/vendors.bundle.css') }}" rel="stylesheet" type="text/css" />

        <!--RTL version:<link href="../../../assets/vendors/base/vendors.bundle.rtl.css" rel="stylesheet" type="text/css" />-->
        <link href="{{ asset('assets/vendor/redprintUnity/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />

        <link href="{{ asset('assets/vendor/redprintUnity/css/customs.css') }}" rel="stylesheet" type="text/css" />

        <link href="https://stijnvc.github.io/subtle-slideshow.js/subtle-slideshow.css" rel="stylesheet" type="text/css" />


        <!--RTL version:<link href="../../../assets/demo/default/base/style.bundle.rtl.css" rel="stylesheet" type="text/css" />-->

        <!--end::Global Theme Styles -->
        <link rel="shortcut icon" href="{{ asset('assets/vendor/redprintUnity/img/favicon.ico') }}" />
    </head>

    <!-- end::Head -->

    <!-- begin::Body -->

    <body
    class="m--skin- m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default">
    <!-- begin:: Page -->
    <div></div>
    <div id="slides">
        <a class="slide" href="#">
            <span class="animate in"
            style="background-image: url({{ asset('assets/vendor/redprintUnity/img/slider/sitko-bg1.jpg') }})"></span>
        </a>
        <a class="slide" href="#">
            <span class="animate out"
            style="background-image: url({{ asset('assets/vendor/redprintUnity/img/slider/sitko-bg10.jpg') }})"></span>
        </a>
        <a class="slide" href="#">
            <span class="animate down"
            style="background-image: url({{ asset('assets/vendor/redprintUnity/img/slider/sitko-bg4.jpg') }})"></span>
        </a>
        <a class="slide" href="#">
            <span class="animate in"
            style="background-image: url({{ asset('assets/vendor/redprintUnity/img/slider/sitko-bg11.jpg') }})"></span>
        </a>
        <a class="slide" href="#">
            <span class="animate out"
            style="background-image: url({{ asset('assets/vendor/redprintUnity/img/slider/sitko-bg12.jpg') }})"></span>
        </a>
        <a class="slide" href="#">
            <span class="animate down"
            style="background-image: url({{ asset('assets/vendor/redprintUnity/img/slider/sitko-bg13.jpg') }})"></span>
        </a>
    </div>

    <div class="m-grid m-grid--hor m-grid--root m-page">
        <div class="m-grid__item m-grid__item--fluid m-grid m-grid--hor m-login m-login--signin m-login--2 m-login-2--skin-2"
        id="m_login">
        <div class="m-grid__item m-grid__item--fluid m-login__wrapper position-relative">
            <div class="m-login__container">
                <div class="m-portlet m-portlet--mobile mb-0">
                    <div class="m-login__logo">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <img alt="Kementerian Kesehatan Republik Indonesia"
                                src="{{ asset('assets/vendor/redprintUnity/img/logo_kementeriankesehatan.png') }}"
                                title="Kementerian Kesehatan Republik Indonesia" class="img-fluid">
                            </div>
                            <div class="col-6">
                                <img alt="Germas Gerakan Masyarakat Hidup Sehat"
                                src="{{ asset('assets/vendor/redprintUnity/img/logo_germas.png') }}"
                                title="Germas Gerakan Masyarakat Hidup Sehat" class="img-fluid">
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__body mb-0 pt-0">
                        <div class="m-login__head">
                            <h3 class="m-login__title m--font-info m--font-boldest">SITKO</h3>
                            <h5 class="text-center m--font-boldest">Sistem Informasi Terpadu Kesehatan Kerja dan
                                Olahraga</h5>
                                <p class="text-center">
                                    <!-- {{ Session::get('error') }} -->
                                </p>
                                @if ($message = Session::get('error'))
                                <div class="alert alert-danger">
                                    <strong>Danger!</strong> {{ $message }}
                                </div>
                                @endif
                                <!-- @if (Session::has('ckemail')) <p>{!! session('ckemail') !!}</p> @endif -->
                                    <?php Session::forget('ckemail'); ?>
                                </div>
                                <div class="m-login__body">
                                    <div class="m-login__signin">
                                        <form class="m-login__form m-form mb-0 mt-4"
                                        action="{{ route('auth.login.post') }}" method="POST">
                                        {{ csrf_field() }}
                                        <div class="form-group m-form__group">
                                            <input type="text"
                                            class="form-control m-input border-bottom border-primary rounded-0"
                                            placeholder="Email" aria-label="email" aria-describedby="email"
                                            name="email">
                                        </div>
                                        <div class="form-group m-form__group mt-2">
                                            <div class="m-input-icon m-input-icon--right">
                                                <input id="password-field" type="password"
                                                class="form-control m-input border-bottom border-primary rounded-0"
                                                placeholder="Password" aria-label="Password"
                                                aria-describedby="password" name="password">
                                                <span toggle="#password-field"
                                                class="m-input-icon__icon m-input-icon__icon--right la la-eye toggle-password"></span>
                                            </div>
                                            <!--<input type="password" class="form-control m-input m-login__form-input--last" placeholder="Password" aria-label="Password" aria-describedby="password" name="password">-->
                                        </div>
                                        <div class="row m-login__form-sub">
                                            <div class="col m--align-right">
                                                <a href="javascript:;" id="m_login_forget_password"
                                                class="m-link text-dark">Lupa Password ?</a>
                                            </div>
                                        </div>
                                        <div class="m-login__form-action">
                                            @section('lost_password')
                                            @show
                                            <button type="submit"
                                            class="btn btn-primary m-btn m-btn--pill m-btn--custom m-btn--air m-login__btn btn-block m-btn--gradient-from-primary m-btn--gradient-to-info mt-5">Masuk</button>
                                        </div>
                                        <!-- <div class="mt-4"> @section('signup') @show </div> -->
                                    </form>
                                </div>
                            </div>
                            <!--body-->

                            <div class="m-login__forget-password">
                                <div class="m-login__head mt-5">
                                    <h3 class="text-dark text-center">Lupa Password ?</h3>
                                    <div class="m-login__desc text-dark mt-2">Masukkan email anda untuk mereset
                                        password :</div>
                                    </div>
                                    <form class="m-login__form m-form mb-0 mt-2" action="{{ route('auth.reset') }}"
                                    method="POST">
                                    {{ csrf_field() }}
                                    <div class="form-group m-form__group">
                                        <input class="form-control m-input border-bottom border-primary rounded-0"
                                        type="text" placeholder="Email" name="email" id="m_email"
                                        autocomplete="off" required>
                                    </div>
                                    <div class="m-login__form-action">
                                        <button id="m_login_forget_password_cancel"
                                        class="btn btn-outline-primary m-btn m-btn--pill m-login__btn">Batal</button>
                                        <button id="m_login_forget_password_submit11"
                                        class="btn btn-primary m-btn m-btn--pill m-btn--gradient-from-primary m-btn--gradient-to-info m-login__btn"
                                        type="submit">Kirim</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end:: Page -->


    <!--begin::Page Scripts -->
    <script src="{{ asset('assets/vendor/redprintUnity/js/login.js') }}" type="text/javascript"></script>

    <script src="https://stijnvc.github.io/subtle-slideshow.js/jquery.subtle-slideshow.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#slides').slideshow();

            $(".toggle-password").click(function() {

                $(this).toggleClass("la-eye la-eye-slash");
                var input = $($(this).attr("toggle"));
                if (input.attr("type") == "password") {
                    input.attr("type", "text");
                } else {
                    input.attr("type", "password");
                }
            });
        });
    </script>
    <!--end::Page Scripts -->
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-151967293-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-151967293-1');
    </script>

    <!-- Smartsupp Live Chat script -->
    <script type="text/javascript">
        var _smartsupp = _smartsupp || {};
        _smartsupp.key = 'ac06fddf46ef41bbaae15179ed457ceaf647b00e';
        window.smartsupp || (function(d) {
            var s, c, o = smartsupp = function() {
                o._.push(arguments)
            };
            o._ = [];
            s = d.getElementsByTagName('script')[0];
            c = d.createElement('script');
            c.type = 'text/javascript';
            c.charset = 'utf-8';
            c.async = true;
            c.src = 'https://www.smartsuppchat.com/loader.js?';
            s.parentNode.insertBefore(c, s);
        })(document);
    </script>
</body>

<!-- end::Body -->

</html>
