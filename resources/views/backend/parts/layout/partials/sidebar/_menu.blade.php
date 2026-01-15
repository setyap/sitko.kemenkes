<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
    <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" data-kt-scroll="true"
        data-kt-scroll-activate="true" data-kt-scroll-height="auto"
        data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
        data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
        <div class="menu menu-column menu-rounded menu-sub-indention px-3" id="#kt_app_sidebar_menu" data-kt-menu="true"
            data-kt-menu-expand="false">

            <?php
            if (Auth::user()->scope=='puskesmas') {
                // scope puskesmas
            ?>

            <div class="menu-item">
                <a class="menu-link" href="{{ route('pkm.index') }}">
                    <span class="menu-icon">
                        <i class="bi bi-speedometer2 fs-3"></i>
                    </span>
                    <span class="menu-title">Dashboard</span>
                </a>
            </div>

            <div class="menu-item">
                <a class="menu-link" href="{{ route('pkm.profile') }}">
                    <span class="menu-icon">
                        <i class="bi bi-hospital fs-3"></i>
                    </span>
                    <span class="menu-title">Profile Puskesmas</span>
                </a>
            </div>

            {{-- <div class="menu-item">
                <a class="menu-link" href="{{ route('pkm.entry_data') }}">
                    <span class="menu-icon">
                        <i class="bi bi-pencil-square fs-3"></i>
                    </span>
                    <span class="menu-title">Entry Data</span>
                </a>
            </div> --}}

            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                <span class="menu-link">
                    <span class="menu-icon">
                        <i class="bi bi-pencil-square fs-3"></i>
                    </span>
                    <span class="menu-title">Entry Data</span>
                    <span class="menu-arrow"></span>
                </span>

                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('pkm.entry_data') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Kesehatan Kerja dan Olahraga</span>
                        </a>
                        <a class="menu-link " href="{{ route('pkm.skrining_kesehatan') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Skrining Kesehatan</span>
                        </a>
                    </div>
                </div>
            </div>

            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                <span class="menu-link">
                    <span class="menu-icon">
                        <i class="bi bi-clipboard2-data-fill fs-3"></i>
                    </span>
                    <span class="menu-title">Laporan</span>
                    <span class="menu-arrow"></span>
                </span>

                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('pkm.laporan') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Rekapitulasi Data</span>
                        </a>
                    </div>
                </div>
            </div>



            <?php
            } else if (Auth::user()->scope=='kotkab') {
                // scope kotkab
            ?>

            <div class="menu-item">
                <a class="menu-link" href="{{ route('kotkab.index') }}">
                    <span class="menu-icon">
                        <i class="bi bi-speedometer2 fs-3"></i>
                    </span>
                    <span class="menu-title">Dashboard</span>
                </a>
            </div>

            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                <span class="menu-link">
                    <span class="menu-icon">
                        <i class="bi bi-pencil-square fs-3"></i>
                    </span>
                    <span class="menu-title">Entry Data</span>
                    <span class="menu-arrow"></span>
                </span>

                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('kotkab.entry_data') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Skrining Kesehatan Pekerja</span>
                        </a>
                        <a class="menu-link " href="{{ route('kotkab.skrining_kesehatan_pasien') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Skrining Kesehatan Pasien</span>
                        </a>
                    </div>
                </div>
            </div>

            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                <span class="menu-link">
                    <span class="menu-icon">
                        <i class="bi bi-clipboard2-data-fill fs-3"></i>
                    </span>
                    <span class="menu-title">Laporan</span>
                    <span class="menu-arrow"></span>
                </span>

                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('kotkab.laporan') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Rekapitulasi Data</span>
                        </a>
                    </div>
                </div>
            </div>

            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                <span class="menu-link">
                    <span class="menu-icon">
                        <i class="bi bi-people-fill fs-3"></i>
                    </span>
                    <span class="menu-title">Managemen Data</span>
                    <span class="menu-arrow"></span>
                </span>

                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('kotkab.data_puskesmas') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Data Puskesmas</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('kotkab.data_user') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Data User</span>
                        </a>
                    </div>
                </div>
            </div>

            <?php
            }else if (Auth::user()->scope=='provinsi') {
                // scope provinsi
            ?>

            <div class="menu-item">
                <a class="menu-link" href="{{ route('provinsi.index') }}">
                    <span class="menu-icon">
                        <i class="bi bi-speedometer2 fs-3"></i>
                    </span>
                    <span class="menu-title">Dashboard</span>
                </a>
            </div>

            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                <span class="menu-link">
                    <span class="menu-icon">
                        <i class="bi bi-pencil-square fs-3"></i>
                    </span>
                    <span class="menu-title">Entry Data</span>
                    <span class="menu-arrow"></span>
                </span>

                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('provinsi.entry_data') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Skrining Kesehatan Pekerja</span>
                        </a>
                        <a class="menu-link " href="{{ route('provinsi.skrining_kesehatan_pasien') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Skrining Kesehatan Pasien</span>
                        </a>
                    </div>
                </div>
            </div>

            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                <span class="menu-link">
                    <span class="menu-icon">
                        <i class="bi bi-clipboard2-data-fill fs-3"></i>
                    </span>
                    <span class="menu-title">Laporan</span>
                    <span class="menu-arrow"></span>
                </span>

                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('provinsi.laporan') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Rekapitulasi Data</span>
                        </a>
                    </div>
                </div>
            </div>

            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                <span class="menu-link">
                    <span class="menu-icon">
                        <i class="bi bi-people-fill fs-3"></i>
                    </span>
                    <span class="menu-title">Managemen Data</span>
                    <span class="menu-arrow"></span>
                </span>

                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('provinsi.data_kabupaten') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Data Kabupaten</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('provinsi.data_puskesmas') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Data Puskesmas</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('provinsi.data_user') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Data User</span>
                        </a>
                    </div>
                </div>
            </div>

            <?php
            }else if (Auth::user()->scope=='nasional') {
                // scope nasional
            ?>

            <div class="menu-item">
                <a class="menu-link" href="{{ route('pusat.index') }}">
                    <span class="menu-icon">
                        <i class="bi bi-speedometer2 fs-3"></i>
                    </span>
                    <span class="menu-title">Dashboard</span>
                </a>
            </div>

            <div class="menu-item">
                <a class="menu-link" href="{{ route('pusat.entry_data') }}">
                    <span class="menu-icon">
                        <i class="bi bi-pencil-square fs-3"></i>
                    </span>
                    <span class="menu-title">Entry Data</span>
                </a>
            </div>

            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                <span class="menu-link">
                    <span class="menu-icon">
                        <i class="bi bi-clipboard2-data-fill fs-3"></i>
                    </span>
                    <span class="menu-title">Laporan</span>
                    <span class="menu-arrow"></span>
                </span>

                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('pusat.laporan') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Rekapitulasi Data</span>
                        </a>
                    </div>
                </div>
            </div>

            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                <span class="menu-link">
                    <span class="menu-icon">
                        <i class="bi bi-people-fill fs-3"></i>
                    </span>
                    <span class="menu-title">Managemen Data</span>
                    <span class="menu-arrow"></span>
                </span>

                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('pusat.data_provinsi') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Data Provinsi</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('pusat.data_kabupaten') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Data Kabupaten</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('pusat.data_puskesmas') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Data Puskesmas</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link " href="{{ route('pusat.data_user') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Data User</span>
                        </a>
                    </div>
                </div>
            </div>

            <?php
            }
            ?>

            <div class="menu-item">
                <a class="menu-link" href="">
                    <span class="menu-icon">
                        <i class="bi bi-file-earmark-arrow-down-fill fs-3 text-warning"></i>
                    </span>
                    <span class="menu-title text-warning">Download Panduan</span>
                </a>
            </div>

            {{-- <div class="menu-item pt-5">
                <div class="menu-content">
                    <span class="menu-heading fw-bold text-uppercase fs-7">Apps</span>
                </div>
            </div>

            <div class="menu-item">
                <a class="menu-link" href="/">
                    <span class="menu-icon">
                        <i class="fa-sharp fa-solid fa-users"></i>
                    </span>
                    <span class="menu-title">Pengelolaan Pengguna</span>
                </a>
            </div>

            <div class="menu-item">
                <a class="menu-link" href="/">
                    <span class="menu-icon">
                        <i class="fa-sharp fa-solid fa-briefcase"></i>
                    </span>
                    <span class="menu-title">Kesehatan Kerja</span>
                </a>
            </div>

            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                <span class="menu-link">
                    <span class="menu-icon">
                        <i class="fa-sharp fa-solid fa-person-walking"></i>
                    </span>
                    <span class="menu-title">Kesehatan Olahraga</span>
                    <span class="menu-arrow"></span>
                </span>
                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link " href="master/a">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Kesehatan Olahraga Internal</span>
                        </a>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="bullet bullet-dot"></i>
                                </span>
                                <span class="menu-title">Kesehatan Olahraga Eksternal</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link " href="master/a">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Kesehatan Haji</span>
                                    </a>
                                    <a class="menu-link " href="master/a">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Kesehatan ASN</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                <span class="menu-link">
                    <span class="menu-icon">
                        <i class="fa-sharp fa-solid fa-database"></i>
                    </span>
                    <span class="menu-title">Pengelolaan Data</span>
                    <span class="menu-arrow"></span>
                </span>
                <div class="menu-sub menu-sub-accordion">
                    <div class="menu-item">
                        <a class="menu-link " href="master/a">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Data Pos UKK</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link " href="master/a">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Pemeriksaan Kesehatan Pengemudi</span>
                        </a>
                    </div>
                </div>
            </div>


            <div class="menu-item">
                <a class="menu-link" href="/kegiatan">
                    <span class="menu-icon">
                        <i class="bi bi-calendar3-event fs-3"></i>
                    </span>
                    <span class="menu-title">Agenda Kegiatan</span>
                </a>
            </div>


            <div class="menu-item">
                <a class="menu-link" href="/forum">
                    <span class="menu-icon">
                        <i class="bi bi-chat-left-text fs-3"></i>
                    </span>
                    <span class="menu-title">Forum Interaksi</span>
                </a>
            </div> --}}

        </div>
    </div>
</div>
<!--end::sidebar menu-->
