@extends('backend.parts.master')

@section('app.title', Str::title($pkm->nama_fasyankes))



@section('content')

    <div class="card card-flush shadow-sm">
        <div class="card-header">
            <h3 class="card-title">Selamat Datang {{ Str::title($pkm->nama_fasyankes) }}</h3>
        </div>
    </div>

    <br>

    {{-- Leveling --}}
    <div class="row g-5">

        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="fs-2hx fw-bold text-dark text-xxl-center lh-xxl ls-n2">{{ $dashboard['kesja']['level'] }}
                    </div>
                    <div class="fw-bolder text-gray-700 text-xxl-center fs-5">Leveling Kesehatan Kerja</div>
                </div>
            </div>
        </div>


        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="fs-2hx fw-bold text-dark text-xxl-center lh-xxl ls-n2">{{ $dashboard['kesjor']['level'] }}
                    </div>
                    <div class="fw-bolder text-gray-700 text-xxl-center fs-5">Leveling Kesehatan Olahraga</div>
                </div>
            </div>
        </div>

    </div>

    <br>

    <div class="card shadow-sm mb-4">
        <div class="card-body row">
            <div class="col-sm-5">
                <select name="tahun" id="tahun" class="form-select">
                    <option value="2022">2022</option>
                    <option value="2021">2021</option>
                    <option value="2020">2020</option>
                    <option value="2019">2019</option>
                    <option value="2018">2018</option>
                    <option value="2017">2017</option>
                </select>
            </div>
            <div class="col-sm-5">
                <select name="bulan" id="bulan" class="form-select">
                    <option value="1">Januari</option>
                    <option value="2">Pebruari</option>
                    <option value="3">Maret</option>
                    <option value="4">April</option>
                    <option value="5">Mei</option>
                    <option value="6">Juni</option>
                    <option value="7">Juli</option>
                    <option value="8">Agustus</option>
                    <option value="9">September</option>
                    <option value="10" selected>Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select>
            </div>
            <div class="col-sm-2">
                <button type="submit" class="btn btn-primary me-5" style="width: 100%;">Cari</button>
            </div>
        </div>
    </div>

    {{-- Variable --}}

    <div class="row mb-4">

        {{-- Kesja --}}
        <div class="col-md-6">
            <div class="mt-4 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="card-title d-flex flex-column">
                            <div class="d-flex align-items-center">
                                <span class="fs-5 fw-bold text-dark lh-1 ls-2">Tahunan</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="card-table table table-borderless perencanaan_table">
                            <thead>
                                <tr class="fw-bold fs-5 text-dark">
                                    <th>Variable</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Perencanaan</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#perencanaanModal">
                                            <u>{{ $dashboard['kesja']['perencanaan'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pengelola program kesehatan kerja</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal"
                                            data-bs-target="#pengelola_prog_kes_kerjaModal">
                                            <u>{{ $dashboard['kesja']['pengelola_program'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Jabfung pembimbing kesehatan kerja</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#jabfungModal">
                                            <u>{{ $dashboard['kesja']['jabfung'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>SOP</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#sopModal">
                                            <u>{{ $dashboard['kesja']['sop'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Peta identifikasi bahaya dan risiko di
                                        Puskesmas</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#peta_risikoModal">
                                            <u>{{ $dashboard['kesja']['peta_identifikasi'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Jalur dan tanda evakuasi</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#jalur_evakuasiModal">
                                            <u>{{ $dashboard['kesja']['jalur_tanda_evakuasi'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Ketersediaan APAR</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#ketersediaan_aparModal">
                                            <u>{{ $dashboard['kesja']['ketersediaan_apar'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="card-title d-flex flex-column">
                            <div class="d-flex align-items-center">
                                <span class="fs-5 fw-bold text-dark lh-1 ls-2">Bulanan</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="card-table table table-borderless perencanaan_table">
                            <thead>
                                <tr class="fw-bold fs-5 text-dark">
                                    <th>Variable</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Pelayanan Penyakit Akibat Kerja </td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#pelayanan_pakModal">
                                            <u>{{ $dashboard['kesja']['pelayanan_penyakit_akibat_kerja'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Deteksi dini Penyakit Tidak Menular dan
                                        pencegahan Penyakit Menular pada petugas</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#deteksi_dini_ptmModal">
                                            <u>{{ $dashboard['kesja']['deteksi_dini_penyakit'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pembentukan Pos UKK</td>
                                    <td>
                                        <a href="{{ route('pkm.pembentukan_ukk') }}">
                                            <u>{{ $dashboard['kesja']['pembentukan_ukk'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pembinaan Pos UKK</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#pembinaan_ukkModal">
                                            <u>{{ $dashboard['kesja']['pembinaan_ukk'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pendataan Perusahaan</td>
                                    <td>
                                        <a href="{{ route('pkm.pendataan_perusahaan') }}">
                                            <u>{{ $dashboard['kesja']['pendataan_perusahaan'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pembinaan Perusahaan</td>
                                    <td>
                                        <a href="{{ route('pkm.pembinaan_perusahaan') }}">
                                            <u>{{ $dashboard['kesja']['pembinaan_perusahaan'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kesjor --}}
        <div class="col-md-6">
            <div class="mt-4 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="card-title d-flex flex-column">
                            <div class="d-flex align-items-center">
                                <span class="fs-5 fw-bold text-dark lh-1 ls-2">Tahunan</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="card-table table table-borderless perencanaan_table">
                            <thead>
                                <tr class="fw-bold fs-5 text-dark">
                                    <th>Variable</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Perencanaan</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal"
                                            data-bs-target="#perencanaan_kesjorModal">
                                            <u>{{ $dashboard['kesjaor']['perencanaan'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="card-title d-flex flex-column">
                            <div class="d-flex align-items-center">
                                <span class="fs-5 fw-bold text-dark lh-1 ls-2">Bulanan</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="card-table table table-borderless perencanaan_table">
                            <thead>
                                <tr class="fw-bold fs-5 text-dark">
                                    <th>Variable</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Kegiatan Peningkatan Aktifitas Fisik di Puskesmas</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#fisik_puskesmasModal">
                                            <u>{{ $dashboard['kesjaor']['kegiatan_peningkatan_fisik'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pembinaan Kebugaran Jasmani</td>
                                    <td>
                                        <a href="{{ route('pkm.pembinaan_kebugaran_jasmani') }}">
                                            <u>{{ $dashboard['kesjaor']['pembinaan_kebugaran_jasmani'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pembinaan Kelompok Olahraga</td>
                                    <td>
                                        <a href="{{ route('pkm.pembinaan_kelompok_olahraga') }}">
                                            <u>{{ $dashboard['kesjaor']['pembinaan_kelompok_olahraga'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pelayanan Kesehatan Olahraga</td>
                                    <td>
                                        <a href="#">
                                            <u>{{ $dashboard['kesjaor']['pelayanan_kesehatan_olahraga'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kesja --}}
        {{-- <div class="col-md-6">
            <div class="mt-4 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="card-title d-flex flex-column">
                            <div class="d-flex align-items-center">
                                <span class="fs-5 fw-bold text-dark lh-1 ls-2">Perencanaan (Tahunan)</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="card-table table table-borderless perencanaan_table">
                            <thead>
                                <tr class="fw-bold fs-5 text-dark">
                                    <th>Variable</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Perencanaan</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#perencanaanModal">
                                            <u>{{ $dashboard['kesja']['perencanaan'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pengelola program kesehatan kerja</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal"
                                            data-bs-target="#pengelola_prog_kes_kerjaModal">
                                            <u>{{ $dashboard['kesja']['Pengelola_program_kesehatan_kerja'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Jabfung pembimbing kesehatan kerja</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#jabfungModal">
                                            <u>{{ $dashboard['kesja']['jabfung'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="card-title d-flex flex-column">
                            <div class="d-flex align-items-center">
                                <span class="fs-5 fw-bold text-dark lh-1 ls-2">K3 Internal (Tahunan)</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="card-table table table-borderless perencanaan_table">
                            <thead>
                                <tr class="fw-bold fs-5 text-dark">
                                    <th>Variable</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>SOP</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#sopModal">
                                            <u>{{ $dashboard['kesja']['SOP'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Peta identifikasi bahaya dan risiko di
                                        Puskesmas</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#peta_risikoModal">
                                            <u>{{ $dashboard['kesja']['peta_identifikasi'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Jalur dan tanda evakuasi</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#jalur_evakuasiModal">
                                            <u>{{ $dashboard['kesja']['jalur_tanda_evakuasi'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Ketersediaan APAR</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal"
                                            data-bs-target="#ketersediaan_aparModal">
                                            <u>{{ $dashboard['kesja']['ketersediaan_apar'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Simulasi APAR</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#simulasi_aparModal">
                                            <u>{{ $dashboard['kesja']['simulasi_apar'] }}</u>
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Pelayanan Penyakit Akibat Kerja </td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#pelayanan_pakModal">
                                            <u>{{ $dashboard['kesja']['pelayanan_penyakit_kerja'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pelayanan Penyakit Akibat Kerja Bagi Petugas </td>
                                    <td>
                                        <a href="" data-bs-toggle="modal"
                                            data-bs-target="#pelayanan_pak_petugasModal">
                                            <u>{{ $dashboard['kesja']['pelayanan_penyakit_kerja_petugas'] }}</u>
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Deteksi dini Penyakit Tidak Menular dan
                                        pencegahan Penyakit Menular pada petugas</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#deteksi_dini_ptmModal">
                                            <u>{{ $dashboard['kesja']['deteksi_dini_penyakit'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="card-title d-flex flex-column">
                            <div class="d-flex align-items-center">
                                <span class="fs-5 fw-bold text-dark lh-1 ls-2">K3 Eksternal (Tahunan)</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="card-table table table-borderless perencanaan_table">
                            <thead>
                                <tr class="fw-bold fs-5 text-dark">
                                    <th>Variable</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Pembentukan Pos UKK</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#pembentukan_ukkModal">
                                            <u>{{ $dashboard['kesja']['pembentukan_ukk'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pembinaan Pos UKK</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#pembinaan_ukkModal">
                                            <u>{{ $dashboard['kesja']['pembinaan_ukk'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pendataan perusahaan</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal"
                                            data-bs-target="#pendataan_perusahaanModal">
                                            <u>{{ $dashboard['kesja']['pendataan_perusahaan'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>pembinaan perusahaan</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal"
                                            data-bs-target="#pembinaan_perusahaanModal">
                                            <u>{{ $dashboard['kesja']['pembinaan_perusahaan'] }}</u>
                                        </a>
                                    </td>
                                </tr>


                                <tr>
                                    <td>Peta wilayah kerja Puskesmas</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal"
                                            data-bs-target="#peta_wilayah_puskesmasModal">
                                            <u>{{ $dashboard['kesja']['peta_wilayah_kerja'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Peta distribusi dan sebaran penyakit pada
                                        masyarakat dan peta potensi risiko
                                        kesehatan kerjadi wilayah kerja Puskesmas</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#peta_distribusiModal">
                                            <u>{{ $dashboard['kesja']['peta_distribusi'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> --}}

        {{-- Kesjor --}}
        {{-- <div class="col-md-6">
            <div class="mt-4 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="card-title d-flex flex-column">
                            <div class="d-flex align-items-center">
                                <span class="fs-5 fw-bold text-dark lh-1 ls-2">Internal (Bulanan)</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="card-table table table-borderless perencanaan_table">
                            <thead>
                                <tr class="fw-bold fs-5 text-dark">
                                    <th>Variable</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Perencanaan</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal"
                                            data-bs-target="#perencanaan_kesjorModal">
                                            <u>{{ $dashboard['kesjor']['perencanaan'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Peregangan</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#pereganganModal">
                                            <u>{{ $dashboard['kesjor']['peregangan'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Senam Bersama</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#senam_bersamaModal">
                                            <u>{{ $dashboard['kesjor']['senam_bersama'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pembinaan kebjas pegawai Puskesmas</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#kebugaranModal">
                                            <u>{{ $dashboard['kesjor']['pembinaan_kebjas_pegawai'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Analisis hasil kebugaran jasmani pegawai</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#analisakebugaranModal">
                                            <u>{{ $dashboard['kesjor']['analisis_kebugaran'] }}</u>
                                        </a>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="card-title d-flex flex-column">
                            <div class="d-flex align-items-center">
                                <span class="fs-5 fw-bold text-dark lh-1 ls-2">Eksternal (Bulanan)</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="card-table table table-borderless perencanaan_table">
                            <thead>
                                <tr class="fw-bold fs-5 text-dark">
                                    <th>Variable</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Latihan fisik ibu hamil</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal"
                                            data-bs-target="#latihanfisikbumilModal">
                                            <u>{{ $dashboard['kesjor']['latihan_fisik_bumil'] }}</u>
                                        </a>
                                    </td>

                                </tr>
                                <tr>
                                    <td>Latihan fisik lansia</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal"
                                            data-bs-target="#latihanfisiklansiaModal">
                                            <u>{{ $dashboard['kesjor']['latihan_fisik_lansia'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pembinaan Kebjas anak sekolah/ madrasah</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal"
                                            data-bs-target="#pembkebjassekolahModal">
                                            <u>{{ $dashboard['kesjor']['pembinaan_kebjas_sekolah'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pembinaan Kebjas jemaah haji</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#">
                                            <u>{{ $dashboard['kesjor']['pembinaan_kebjas_haji'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pembinaan kelompok masyarakat yang
                                        melaksnakan aktiviats fisik</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#pembinaan_kelmasModal">
                                            <u>{{ $dashboard['kesjor']['pembinaan_kelompok_masyarakat'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pembinaan kebjas ASN tingkat kecamatan</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#pembinaan_asnModal">
                                            <u>{{ $dashboard['kesjor']['pembinaan_kebjas_asn'] }}</u>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>

    {{-- POS UKK --}}
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Persebaran Pos UKK</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                        </div>
                        <div class="col-md-4">
                            <div class="input-group mb-5">
                                <span class="input-group-text">Cari</span>
                                <input type="text" class="form-control" aria-label="Username" />
                            </div>
                        </div>

                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-striped gy-7 gs-7">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                    <th class="table-sort-desc min-w-150px">Pos UKK</th>
                                    <th class="table-sort-desc min-w-300px">Puskesmas</th>
                                    <th class="table-sort-desc min-w-150px">Provinsi</th>
                                    <th class="table-sort-desc min-w-300px">Kota/Kabupaten</th>
                                    <th class="table-sort-desc min-w-300px">Kecamatan</th>
                                    <th class="table-sort-desc min-w-300px">Penanggung Jawab</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>PRIMKOPTI 1</td>
                                    <td>PUSKESMAS KEL. LENTENG AGUNG I</td>
                                    <td>DKI JAKARTA</td>
                                    <td>KOTA ADM. JAKARTA SELATAN</td>
                                    <td>Jagakarsa</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <ul class="pagination mt-4">
                        <li class="page-item previous disabled">
                            <span class="page-link page-text">Sebelumnya</span></span>
                        </li>
                        <li class="page-item active"><a href="#" class="page-link">1</a></li>
                        <li class="page-item "><a href="#" class="page-link">2</a></li>
                        <li class="page-item "><a href="#" class="page-link">3</a></li>
                        <li class="page-item next">
                            <a class="page-link page-text" href="#">Selanjutnya</span></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100 text-center" style="height: 100%; justify-content: center;">
                <div class="fs-5 text-dark text-xxl-center lh-xxl ls-1">Jumlah pos UKK</div>
                <div class="fw-bolder text-dark text-center lh-xxl fs-2x">1</div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Grafik Diagnosa PAK</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="kt_chartjs_1" class="mh-400px"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card shadow-sm h-100 text-center" style="height: 100%; justify-content: center;">
                <div class="fs-5 text-dark text-xxl-center lh-xxl ls-1">Kelompok Binaan Olahraga</div>
                <div class="fw-bolder text-dark text-center lh-xxl fs-2x">1</div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Grafik Kebugaran Internal</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="" class="mh-400px"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- @yield('kerja_perencanaan_modal') --}}

@section('js.code.private')

    {{-- Grafik Diagnosa PAK --}}
    <script>
        function test_dash() {
            console.log("test_dash");
        }

        var ctx = document.getElementById('kt_chartjs_1');

        // Chart labels
        const labels = ['TB Paru Akibat Kerja', 'Nyeri Punggung Bawa…', 'Asma Akibat Kerja', 'HNP Akibat Kerja',
            'COVID 19'
        ];

        // Chart data
        const data = {
            labels: labels,
            datasets: [{
                data: [50, 24, 65, 33, 89],
                backgroundColor: 'rgb(243, 168, 111)'
            }]
        };

        // Chart config
        const config = {
            type: 'bar',
            data: data,
            options: {
                plugins: {
                    title: {
                        display: false,
                    },
                    legend: {
                        display: true,
                        position: 'bottom',
                    },
                },
                responsive: true,
                interaction: {
                    intersect: true,
                },
                scales: {
                    x: {
                        stacked: true,
                    },
                    y: {
                        stacked: true
                    }
                },

            }
        };

        // Init ChartJS -- for more info, please visit: https://www.chartjs.org/docs/latest/
        var myChart = new Chart(ctx, config);
    </script>

    {{-- Pengelola Program Kesehatan Kerja --}}
    <script>
        $(document).ready(function() {
            if ($('#penjabkk').is(":checked")) {
                $("#petugasterlatih").show();
            } else {
                $("#petugasterlatih").hide();
            }

            $("#penjabkk").click(function() {
                if ($(this).is(":checked")) {
                    $("#petugasterlatih").show();
                } else {
                    $("#petugasterlatih").hide();
                }
            });

        });
    </script>

    {{-- Pelayanan Penyakit Akibat Kerja --}}
    <script>
        // function addpak() {
        //     var tbl_ = $("#pak_table tbody");
        //     var this_row = $("#pak_table tbody tr")
        //     var tbl_clone = this_row.clone();
        //     console.log(tbl_clone);

        //     var txt_row = "<tr><td>1</td></tr>";

        //     // tbl_clone.insertAfter(tbl_.find('tr:last')).find('input:text').val('');
        //     // tbl_clone.find('td:last').html(
        //     //     '<a href="#" class="btn addmore-pak"><i class="fas fa-plus"></i></a><a href="#" class="btn remove-pak"><i class="fas fa-trash"></i></a>'
        //     // );

        // }

        $(document).ready(function() {

            var table = $('#pak_table')[0];

            $(table).on('click', '.remove-pak', function(event) {
                event.preventDefault();
                var delConfirm = confirm("Yakin ini menghapus data ini?");
                if (delConfirm) {
                    $(this).closest('tr').remove();
                }
            });



            $("#pak_table tbody").on('click', '.addmore-pak', function(e) {

                // get the current row

                var thisRow = $(this).closest('tr');
                var cloneRow = thisRow.clone();
                var col3 = thisRow.find('[name="jumlah_total_pak[]"]').val();
                var col1 = thisRow.find('[name="jumlah_rujuk_total_pak[]"]').val();
                var col2 = thisRow.find('[name="jumlah_terduga_total_pak[]"]').val();
                var errCounts = 0;
                /*var rowCount = $('#pak_table tr').length;
                var countRowMinus = rowCount - 1;*/

                if ((Number(col3) + Number(col2)) < Number(col1)) {
                    e.preventDefault();
                    errCounts++;
                    $('.pak-error').show();

                }

                if (errCounts > 0) {

                } else {
                    $('.pak-error').hide();

                    cloneRow.insertAfter($("#pak_table tbody").find('tr:last')).find('input:text').val('');
                    cloneRow.find('td:last').html(
                        '<a href="#" class="btn addmore-pak"><i class="fas fa-plus"></i></a><a href="#" class="btn remove-pak"><i class="fas fa-trash"></i></a>'
                    );
                    //cloneRow.find('td:last').html('<a href="#" class="btn addmore-pak" name="hidbtn'+rowCount+'"><i class="fas fa-plus"></i></a><a href="#" class="btn remove-pak"><i class="fas fa-trash"></i></a>');
                    //$('[name="hidbtn'+countRowMinus+'"').hide();hidden plus button
                    //$(this).closest('tr').find('.form-control').attr('readonly', 'readonly');//read only attribute while button add pressed
                }

            })

        });
    </script>

    {{-- save indikator --}}
    <script>
        function indikator_Save(id) {
            var form = $('#modalForm'+id);
            var data = form.serializeArray();
            console.log(data);
            // console.log(url_penilaian);
            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            $.ajax({
				url: '{{ route('pkm.indikator_Save') }}',
				type: "POST",
				data: NewData,
				dataType: "JSON",
				contentType: false,
				cache: false,
				processData: false
			}).done(function(response) {
                console.log(response);

				// if (response.success) {

				// } else {

				// }
			})
        }
    </script>

@endsection
{{-- modal kesja --}}
@include('backend.scope.puskesmas.kesja.modal.perencanaan')
@include('backend.scope.puskesmas.kesja.modal.pengelola_program_kes_kerja')
@include('backend.scope.puskesmas.kesja.modal.jabfung')
@include('backend.scope.puskesmas.kesja.modal.sop')
@include('backend.scope.puskesmas.kesja.modal.peta_risiko')
@include('backend.scope.puskesmas.kesja.modal.jalur_tanda_evakuasi')
@include('backend.scope.puskesmas.kesja.modal.ketersediaan_apar')
{{-- @include('backend.scope.puskesmas.kesja.modal.simulasi_apar') --}}
@include('backend.scope.puskesmas.kesja.modal.pelayanan_pak')
{{-- @include('backend.scope.puskesmas.kesja.modal.pelayanan_pak_petugas') --}}
@include('backend.scope.puskesmas.kesja.modal.deteksi_dini_ptm')
{{-- @include('backend.scope.puskesmas.kesja.modal.pembentukan_ukk') --}}
@include('backend.scope.puskesmas.kesja.modal.pembinaan_ukk')
{{-- @include('backend.scope.puskesmas.kesja.modal.pendataan_perusahaan') --}}
{{-- @include('backend.scope.puskesmas.kesja.modal.pembinaan_perusahaan') --}}
{{-- @include('backend.scope.puskesmas.kesja.modal.peta_wilayah_kerja_puskesmas') --}}
{{-- @include('backend.scope.puskesmas.kesja.modal.peta_distribusi') --}}

{{-- modal kesorga --}}
@include('backend.scope.puskesmas.kesorga.modal.perencanaan')
@include('backend.scope.puskesmas.kesorga.modal.fisik_puskesmas')
{{-- @include('backend.scope.puskesmas.kesorga.modal.peregangan') --}}
{{-- @include('backend.scope.puskesmas.kesorga.modal.senam_bersama') --}}
{{-- @include('backend.scope.puskesmas.kesorga.modal.kebugaran') --}}
{{-- @include('backend.scope.puskesmas.kesorga.modal.analisa_kebugaran') --}}
{{-- @include('backend.scope.puskesmas.kesorga.modal.latihan_fisik_bumil') --}}
{{-- @include('backend.scope.puskesmas.kesorga.modal.latihan_fisik_lansia') --}}
{{-- @include('backend.scope.puskesmas.kesorga.modal.pembinaan_kebjas_sekolah') --}}
{{-- @include('backend.scope.puskesmas.kesorga.modal.pembinaan_kelmas') --}}
{{-- @include('backend.scope.puskesmas.kesorga.modal.pembinaan_asn') --}}

@endsection
