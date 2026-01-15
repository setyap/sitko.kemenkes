@extends('backend.parts.master')

@section('app.title', Str::title('Pembinaan Kebugaran Jasmani - Sistem Informasi Terpadu Kesehatan Kerja'))

@section('content')

    <div class="card card-flush shadow-sm">
        <div class="card-header">
            <h3 class="card-title">PEMBINAAN KEBUGARAN JASMANI</h3>
        </div>
    </div>

    <br>

    <div class="card shadow-sm mb-4">
        <div class="card-body fs-5">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#kt_tab_pane_1">Anak Sekolah
                        (Sekolah/Madrasah/Pesantren)</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_2">Pekerja (ASN Kecamatan/ Perusahaan/Pos
                        UKK)</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_3">Jemaah Haji</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_4">Lansia</a>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel">
                    <div class="mt-10">
                        <h3>Pembinaan Kesehatan Olahraga di Sekolah</h3>
                        <p>Kegiatan yang dilaksanakan bersama dengan program KIA (UKS)</p>

                        <div class="accordion" id="kt_accordion_1">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="kt_accordion_1_header_1">
                                    <button class="accordion-button fs-4 fw-semibold" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#kt_accordion_1_body_1"
                                        aria-expanded="true" aria-controls="kt_accordion_1_body_1"
                                        style="background-color: #2c2e3e; color: white;
                            ">
                                        Tingkat SD
                                    </button>
                                </h2>
                                <div id="kt_accordion_1_body_1" class="accordion-collapse collapse show"
                                    aria-labelledby="kt_accordion_1_header_1" data-bs-parent="#kt_accordion_1">
                                    <div class="accordion-body">
                                        <div class="form-group row">
                                            <label for="example-text-input" class="col-4 col-form-label">Jumlah SD yang
                                                dilakukan pemeriksaan kebugaran</label>
                                            <div class="col-6">
                                                <input class="form-control numberOnly" name="senam_hamil_kelompok"
                                                    value="1">
                                            </div>
                                        </div>
                                        <br>
                                        <div class="form-group row">
                                            <label for="example-text-input" class="col-4 col-form-label">Total Siswa yang
                                                diperiksa Kelas 4, 5 dan 6</label>
                                            <div class="col-6">
                                                <input class="form-control numberOnly" name="senam_hamil_kelompok"
                                                    value="1">
                                            </div>
                                        </div>
                                        <br>
                                        <h3>Kondisi Kebugaran Siswa</h3>

                                        <table class="table table-striped gy-7 gs-7 text-center">
                                            <thead>
                                                <tr
                                                    class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200 text-center">
                                                    <th>Kurang Sekali</th>
                                                    <th>Kurang</th>
                                                    <th>Cukup</th>
                                                    <th>Baik</th>
                                                    <th>Baik Sekali</th>
                                                    <th colspan="2">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_sangat_kurang"
                                                                id="sekolah_bugar_sangat_kurang" value="0"
                                                                placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_kurang" id="sekolah_bugar_kurang"
                                                                value="0" placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_cukup" id="sekolah_bugar_cukup"
                                                                value="0" placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_baik" id="sekolah_bugar_baik"
                                                                value="0" placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_sangat_baik"
                                                                id="sekolah_bugar_sangat_baik" value="0"
                                                                placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td class="border-right-0">
                                                        <input class="form-control text-center" name="sekolah_bugar_total"
                                                            id="sekolah_bugar_total" value="0" placeholder="0"
                                                            disabled="">
                                                    </td>
                                                    <td class="border-left-0" style="vertical-align: middle;">Orang</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="kt_accordion_1_header_2">
                                    <button class="accordion-button fs-4 fw-semibold collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#kt_accordion_1_body_2"
                                        aria-expanded="false" aria-controls="kt_accordion_1_body_2"
                                        style="background-color: #2c2e3e; color: white;">
                                        Tingkat SMP
                                    </button>
                                </h2>
                                <div id="kt_accordion_1_body_2" class="accordion-collapse collapse"
                                    aria-labelledby="kt_accordion_1_header_2" data-bs-parent="#kt_accordion_1">
                                    <div class="accordion-body">
                                        <div class="form-group row">
                                            <label for="example-text-input" class="col-4 col-form-label">Jumlah SMP yang
                                                dilakukan pemeriksaan kebugaran</label>
                                            <div class="col-6">
                                                <input class="form-control numberOnly" name="senam_hamil_kelompok"
                                                    value="1">
                                            </div>
                                        </div>
                                        <br>
                                        <div class="form-group row">
                                            <label for="example-text-input" class="col-4 col-form-label">Total Siswa SMP
                                                yang
                                                diperiksa</label>
                                            <div class="col-6">
                                                <input class="form-control numberOnly" name="senam_hamil_kelompok"
                                                    value="1">
                                            </div>
                                        </div>
                                        <br>
                                        <h3>Kondisi Kebugaran Siswa</h3>

                                        <table class="table table-striped gy-7 gs-7 text-center">
                                            <thead>
                                                <tr
                                                    class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200 text-center">
                                                    <th>Kurang Sekali</th>
                                                    <th>Kurang</th>
                                                    <th>Cukup</th>
                                                    <th>Baik</th>
                                                    <th>Baik Sekali</th>
                                                    <th colspan="2">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_sangat_kurang"
                                                                id="sekolah_bugar_sangat_kurang" value="0"
                                                                placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_kurang" id="sekolah_bugar_kurang"
                                                                value="0" placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_cukup" id="sekolah_bugar_cukup"
                                                                value="0" placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_baik" id="sekolah_bugar_baik"
                                                                value="0" placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_sangat_baik"
                                                                id="sekolah_bugar_sangat_baik" value="0"
                                                                placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td class="border-right-0">
                                                        <input class="form-control text-center" name="sekolah_bugar_total"
                                                            id="sekolah_bugar_total" value="0" placeholder="0"
                                                            disabled="">
                                                    </td>
                                                    <td class="border-left-0" style="vertical-align: middle;">Orang</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="kt_accordion_1_header_3">
                                    <button class="accordion-button fs-4 fw-semibold collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#kt_accordion_1_body_3"
                                        aria-expanded="false" aria-controls="kt_accordion_1_body_3"
                                        style="background-color: #2c2e3e; color: white;">
                                        Tingkat SMA
                                    </button>
                                </h2>
                                <div id="kt_accordion_1_body_3" class="accordion-collapse collapse"
                                    aria-labelledby="kt_accordion_1_header_3" data-bs-parent="#kt_accordion_1">
                                    <div class="accordion-body">
                                        <div class="form-group row">
                                            <label for="example-text-input" class="col-4 col-form-label">Jumlah SMA yang
                                                dilakukan pemeriksaan kebugaran</label>
                                            <div class="col-6">
                                                <input class="form-control numberOnly" name="senam_hamil_kelompok"
                                                    value="1">
                                            </div>
                                        </div>
                                        <br>
                                        <div class="form-group row">
                                            <label for="example-text-input" class="col-4 col-form-label">Total Siswa SMA
                                                yang
                                                diperiksa</label>
                                            <div class="col-6">
                                                <input class="form-control numberOnly" name="senam_hamil_kelompok"
                                                    value="1">
                                            </div>
                                        </div>
                                        <br>
                                        <h3>Kondisi Kebugaran Siswa</h3>

                                        <table class="table table-striped gy-7 gs-7 text-center">
                                            <thead>
                                                <tr
                                                    class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200 text-center">
                                                    <th>Kurang Sekali</th>
                                                    <th>Kurang</th>
                                                    <th>Cukup</th>
                                                    <th>Baik</th>
                                                    <th>Baik Sekali</th>
                                                    <th colspan="2">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_sangat_kurang"
                                                                id="sekolah_bugar_sangat_kurang" value="0"
                                                                placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_kurang" id="sekolah_bugar_kurang"
                                                                value="0" placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_cukup" id="sekolah_bugar_cukup"
                                                                value="0" placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_baik" id="sekolah_bugar_baik"
                                                                value="0" placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="">
                                                            <input class="form-control text-center"
                                                                name="sekolah_bugar_sangat_baik"
                                                                id="sekolah_bugar_sangat_baik" value="0"
                                                                placeholder="0">
                                                        </div>
                                                    </td>
                                                    <td class="border-right-0">
                                                        <input class="form-control text-center" name="sekolah_bugar_total"
                                                            id="sekolah_bugar_total" value="0" placeholder="0"
                                                            disabled="">
                                                    </td>
                                                    <td class="border-left-0" style="vertical-align: middle;">Orang</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-10">Save</button>
                </div>

                <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel">
                    <div class="mt-10">
                        <h3>Pembinaan Kebugaran Jasmani ASN tingkat Kecamatan</h3>
                        <p>Pembinaan kebugaran jasmani berupa kegiatan pengukuran kebugaran jasmani dan pengukuran minimal 1
                            kali setahun pada ASN tingkat Kecamatan</p>
                        <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAsn"><i
                                class="fa fa-plus-circle"></i>&nbsp;&nbsp;Tambah</a>

                        <div class="table-responsive">
                            <table class="table table-striped gy-7 gs-7 text-center">
                                <thead>
                                    <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200"
                                        style="vertical-align: middle;">
                                        <th rowspan="2">#</th>
                                        <th rowspan="2">Jenis Instansi</th>
                                        <th rowspan="2">Lokasi</th>
                                        <th rowspan="2">Jumlah yang diukur</th>
                                        <th rowspan="2">Total Pegawai</th>
                                        <th rowspan="2">Jumlah Yang diukur Satu Kali</th>
                                        <th rowspan="2">Jumlah Yang diukur Minimal 2 Kali</th>
                                        <th colspan="6">Kondisi Kebugaran Pegawai</th>
                                        <th rowspan="2">Aksi</th>
                                    </tr>
                                    <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                        <th>Kurang Sekali</th>
                                        <th>Kurang</th>
                                        <th>Cukup</th>
                                        <th>Baik</th>
                                        <th>Baik Sekali</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="kt_tab_pane_3" role="tabpanel">
                    <div class="mt-10">
                        <h3>Pembinaan Kebjas Jemaah Haji</h3>
                        <p>Pembinaan kebugaran jasmani berupa kegiatan pengukuran kebugaran jasmani dan pengukuran minimal 1
                            kali setahun pada ASN tingkat Kecamatan</p>
                        <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalHaji"><i
                                class="fa fa-plus-circle"></i>&nbsp;&nbsp;Tambah</a>

                        <div class="table-responsive">
                            <table class="table table-striped gy-7 gs-7 text-center">
                                <thead>
                                    <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200"
                                        style="vertical-align: middle;">
                                        <th rowspan="2">#</th>
                                        <th rowspan="2">Lokasi</th>
                                        <th rowspan="2">Jumlah Calon Haji</th>
                                        <th rowspan="2">Jumlah Calon Haji Yang diukur</th>
                                        <th rowspan="2">Jumlah Yang diukur Satu Kali</th>
                                        <th rowspan="2">Jumlah Yang diukur Minimal 2 Kali</th>
                                        <th colspan="6">Kondisi Kebugaran Calon Haji</th>
                                        <th rowspan="2">Aksi</th>
                                    </tr>
                                    <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                        <th>Kurang Sekali</th>
                                        <th>Kurang</th>
                                        <th>Cukup</th>
                                        <th>Baik</th>
                                        <th>Baik Sekali</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="kt_tab_pane_4" role="tabpanel">
                    <div class="mt-10">
                        <h3>Pembinaan senam lansia</h3>
                        <p>Kegiatan yang dilaksanakan bersama dengan program KIA untuk senam pada kelompok lansia</p>

                        <div class="form-group row">
                            <label for="example-text-input" class="col-4 col-form-label">Jumlah Kelompok</label>
                            <div class="col-6">
                                <input class="form-control numberOnly" name="senam_hamil_kelompok" value="1">
                            </div>
                        </div>
                        <br>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-4 col-form-label">Total Peserta</label>
                            <div class="col-6">
                                <input class="form-control numberOnly" name="senam_hamil_kelompok" value="1">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-10">Save</button>
                </div>
            </div>

            {{-- <button type="submit" class="btn btn-primary mt-10">Save</button> --}}
        </div>
    </div>

    <div class="modal fade" id="modalAsn" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pembinaan Kebugaran ASN Tingkat Kecamatan</h5>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Jenis Instansi</label>
                        <div class="col-md-9">
                            <select class="form-control" name="jenis_instansi">
                                <option value="PEMDA">PEMDA</option>
                                <option value="KESEHATAN">KESEHATAN</option>
                                <option value="PENDIDIKAN">PENDIDIKAN</option>
                                <option value="PERTANIAN/PERKEBUNAN">PERTANIAN/PERKEBUNAN</option>
                                <option value="LAIN-LAIN">LAIN-LAIN</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Lokasi Kegiatan (SKPD 1-5)</label>
                        <div class="col-md-9">
                            <textarea class="form-control" name="lokasi_kegiatan" id="select-map-address"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Jumlah yang diukur</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="jumlah_ukur" id="jumlah_ukur"
                                value="0">
                            <div class="errormsg jmlukur-error form-control-feedback mt-3" style="display: none;">Jumlah
                                yang diukur harus lebih kecil dibanding Total Pegawai.</div>
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Total Pegawai</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="total_pegawai" id="total_pegawai"
                                value="0">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Pengukuran satu kali</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="ukur_satu_kali" id="ukur_satu_kali"
                                value="0">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Pengukuran minimal dua kali</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="ukur_dua_kali" id="ukur_dua_kali"
                                value="0">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="p-0 mt-10">
                            <h3>Kondisi Kebugaran Pegawai</h3>
                        </div>
                        <div class="table-responsive">
                            <table class="table text-center table-striped gy-7 gs-7">
                                <thead>
                                    <tr class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                        <th>Kurang Sekali</th>
                                        <th>Kurang</th>
                                        <th>Cukup</th>
                                        <th>Baik</th>
                                        <th>Baik Sekali</th>
                                        <th colspan="2">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_pegawai_sangat_kurang"
                                                name="bugar_pegawai_sangat_kurang" value="0">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_pegawai_kurang"
                                                name="bugar_pegawai_kurang" value="0">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_pegawai_cukup"
                                                name="bugar_pegawai_cukup" value="0">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_pegawai_baik"
                                                name="bugar_pegawai_baik" value="0">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_pegawai_sangat_baik"
                                                name="bugar_pegawai_sangat_baik" value="0">
                                        </td>
                                        <td><input class="form-control numberOnly" name="bugar_pegawai_total"
                                                id="bugar_pegawai_total" value="0" disabled=""></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="continueAction">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHaji" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pembinaan Jemaah Haji</h5>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Alamat</label>
                        <div class="col-md-9">
                            <input class="form-control" name="alamat" id="alamat"
                                value="">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Jumlah Calon Haji</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="jumlah_calon_haji" id="jumlah_calon_haji"
                                value="0">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Jumlah Calon Haji Yang diukur</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="jumlah_ukur_calon_haji" id="jumlah_ukur_calon_haji"
                                value="0">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Pengukuran satu kali</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="ukur_satu_kali" id="ukur_satu_kali"
                                value="0">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Pengukuran minimal dua kali</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="ukur_dua_kali" id="ukur_dua_kali"
                                value="0">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="p-0 mt-10">
                            <h3>Kondisi Kebugaran Calon Haji</h3>
                        </div>
                        <div class="table-responsive">
                            <table class="table text-center table-striped gy-7 gs-7">
                                <thead>
                                    <tr class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                        <th>Kurang Sekali</th>
                                        <th>Kurang</th>
                                        <th>Cukup</th>
                                        <th>Baik</th>
                                        <th>Baik Sekali</th>
                                        <th colspan="2">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_haji_sangat_kurang"
                                                name="bugar_haji_sangat_kurang" value="0">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_haji_kurang"
                                                name="bugar_haji_kurang" value="0">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_haji_cukup"
                                                name="bugar_haji_cukup" value="0">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_haji_baik"
                                                name="bugar_haji_baik" value="0">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_haji_sangat_baik"
                                                name="bugar_haji_sangat_baik" value="0">
                                        </td>
                                        <td><input class="form-control numberOnly" name="bugar_haji_total"
                                                id="bugar_haji_total" value="0" disabled=""></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="continueAction">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>

@section('js.code.private')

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

@endsection

@endsection
