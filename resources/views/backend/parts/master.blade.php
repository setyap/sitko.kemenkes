<!DOCTYPE html>
<!--
Author: Keenthemes
Product Name: Metronic | Bootstrap HTML, VueJS, React, Angular, Asp.Net Core, Blazor, Django, Flask & Laravel Admin Dashboard Theme
Purchase: https://1.envato.market/EA4JP
Website: http://www.keenthemes.com
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Dribbble: www.dribbble.com/keenthemes
Like: www.facebook.com/keenthemes
License: For each use you must have a valid license purchased only from above link in order to legally use the theme for your project.
-->
<html lang="en">
<!--begin::Head-->

<head>
    <base href="" />
    <title>@yield('app.title') - {{ config('app.name') }}</title>
    <meta charset="utf-8" />
    <meta name="description"
        content="The most advanced Bootstrap Admin Theme on Themeforest trusted by 100,000 beginners and professionals. Multi-demo, Dark Mode, RTL support and complete React, Angular, Vue, Asp.Net Core, Blazor, Django, Flask & Laravel versions. Grab your copy now and get life-time updates for free." />
    <meta name="keywords"
        content="metronic, bootstrap, bootstrap 5, angular, VueJs, React, Asp.Net Core, Blazor, Django, Flask & Laravel starter kits, admin themes, web design, figma, web development, free templates, free admin themes, bootstrap theme, bootstrap template, bootstrap dashboard, bootstrap dak mode, bootstrap button, bootstrap datepicker, bootstrap timepicker, fullcalendar, datatables, flaticon" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title"
        content="Metronic | Bootstrap HTML, VueJS, React, Angular, Asp.Net Core, Blazor, Django, Flask & Laravel Admin Dashboard Theme" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta property="og:url" content="https://keenthemes.com/metronic" />
    <meta property="og:site_name" content="Keenthemes | Metronic" />
    <link rel="canonical" href="https://preview.keenthemes.com/metronic8" />
    <link rel="shortcut icon" href="{{ asset('assets/backend') }}/media/logos/favicon.ico" />
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Vendor Stylesheets(used by this page)-->
    <link href="{{ asset('assets/backend') }}/plugins/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/backend') }}/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet"
        type="text/css" />
    <!--end::Vendor Stylesheets-->
    <!--begin::Global Stylesheets Bundle(used by all pages)-->
    <link href="{{ asset('assets/backend') }}/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/backend') }}/css/style.bundle.css" rel="stylesheet" type="text/css" />
    <!--end::Global Stylesheets Bundle-->

    @yield('css.file.private')
    @yield('css.code.private')

</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_app_body" data-kt-app-page-loading-enabled="true" data-kt-app-page-loading="on"
    data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true" data-kt-app-sidebar-enabled="true"
    data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true" data-kt-app-sidebar-push-header="true"
    data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" class="app-default">

    @include('backend.parts.partials.theme-mode._init')
    @include('backend.parts.layout.partials._page-loader')
    @include('backend.parts.layout.default')
    @include('backend.parts.partials._scrolltop')



    {{-- <!--begin::Modals-->
    @include('backend.parts.partials.modals._upgrade-plan')
    @include('backend.parts.partials.modals._view-users')
    @include('backend.parts.partials.modals.users-search._main')
    @include('backend.parts.partials.modals._invite-friends')
    <!--end::Modals--> --}}
    @include('backend.parts.partials.modals._account_setting')

</body>
<!--end::Body-->

</html>


<!--begin::Javascript-->
<script>
    var hostUrl = "{{ asset('assets/backend') }}/";
</script>
<!--begin::Global Javascript Bundle(used by all pages)-->
<script src="{{ asset('assets/backend') }}/plugins/global/plugins.bundle.js"></script>
<script src="{{ asset('assets/backend') }}/js/scripts.bundle.js"></script>
<!--end::Global Javascript Bundle-->
<!--begin::Vendors Javascript(used by this page)-->
<script src="{{ asset('assets/backend') }}/plugins/custom/fullcalendar/fullcalendar.bundle.js"></script>
<script src="https://cdn.amcharts.com/lib/5/index.js"></script>
<script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
<script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
<script src="https://cdn.amcharts.com/lib/5/radar.js"></script>
<script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
<script src="https://cdn.amcharts.com/lib/5/map.js"></script>
<script src="https://cdn.amcharts.com/lib/5/geodata/worldLow.js"></script>
<script src="https://cdn.amcharts.com/lib/5/geodata/continentsLow.js"></script>
<script src="https://cdn.amcharts.com/lib/5/geodata/usaLow.js"></script>
<script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZonesLow.js"></script>
<script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZoneAreasLow.js"></script>
<script src="{{ asset('assets/backend') }}/plugins/custom/datatables/datatables.bundle.js"></script>
<!--end::Vendors Javascript-->
<!--begin::Custom Javascript(used by this page)-->
<script src="{{ asset('assets/backend') }}/js/widgets.bundle.js"></script>
<script src="{{ asset('assets/backend') }}/js/custom/widgets.js"></script>
<script src="{{ asset('assets/backend') }}/js/custom/apps/chat/chat.js"></script>
<script src="{{ asset('assets/backend') }}/js/custom/utilities/modals/upgrade-plan.js"></script>
<script src="{{ asset('assets/backend') }}/js/custom/utilities/modals/users-search.js"></script>
<!--end::Custom Javascript-->
<script>
    $(document).ready(function() {
        $('#frm_chg_pass').hide();
        $('#btn_pass').hide();

        $('#btn_change_pass').click(function() {
            $('#frm_chg_pass').show();
            $('#btn_pass').show();
            $('#btn_acc').hide();
            $('#frm_acc_setting').hide();
        })

        $('#btn_cancel_pass').click(function() {
            $('#frm_chg_pass').hide();
            $('#btn_pass').hide();
            $('#btn_acc').show();
            $('#frm_acc_setting').show();

            $('#frm_chg_pass').hide();
            $('[name="curr_password"]').val('');
            $('[name="new_password"]').val('');
            $('[name="conf_password"]').val('');
        })
    });

    function upd_account() {
        var form = $('#frm_acc_setting');
        var data = form.serializeArray();
        // console.log(data);
        var formHtml = form[0];
        var NewData = new FormData(formHtml);

        $.ajax({
            url: '{{ route('auth.update_account') }}',
            type: "POST",
            data: NewData,
            dataType: "JSON",
            contentType: false,
            cache: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        }).done(function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.msg,
                });
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: response.msg,
                });
            }
        });
    }

    function chg_pass(){
        var form = $('#frm_chg_pass');
        var data = form.serializeArray();
        // console.log(data);
        var formHtml = form[0];
        var NewData = new FormData(formHtml);

        if ($('[name="curr_password"]').val() == null || $('[name="new_password"]').val() == null || $('[name="conf_password"]').val()==null) {
            var is_valid = false;
        } else{
            var is_valid = true;
        }

        // console.log($('[name="curr_password"]').val());
        if (is_valid) {
            $.ajax({
                url: '{{ route('auth.update_password') }}',
                type: "POST",
                data: NewData,
                dataType: "JSON",
                contentType: false,
                cache: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
            }).done(function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.msg,
                    });
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            });
        }else{
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Pastikan form sudah terisi',
            });
        }
    }
</script>
<!--end::Javascript-->
@yield('js.file.private')
@yield('js.code.private')
