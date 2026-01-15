@extends('backend.parts.master')

@section('app.title',
    Str::title(
    'Input Data Kesehatan Kerja Internal Tahun ' .
    $tahun .
    ' - Sistem Informasi
    Terpadu Kesehatan Kerja',
    ))

@section('content')

    <div class="card card-flush shadow-sm">
        <div class="card-header">
            <h3 class="card-title">Input Data Kesehatan Kerja Internal Tahun <?php echo $tahun; ?></h3>
        </div>
    </div>

    <br>

    <div class="card shadow-sm mb-4">
        <div class="card-body fs-5">
            <!--begin::Accordion-->
            <div class="accordion" id="kt_accordion_1">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="kt_accordion_1_header_1">
                        <button class="accordion-button fs-4 fw-semibold" type="button" data-bs-toggle="collapse"
                            data-bs-target="#kt_accordion_1_body_1" aria-expanded="true"
                            aria-controls="kt_accordion_1_body_1"
                            style="background-color: #2c2e3e; color: white;
                        ">
                            Perencanaan kegiatan kesehatan kerja di Puskesmas
                        </button>
                    </h2>
                    <div id="kt_accordion_1_body_1" class="accordion-collapse collapse show"
                        aria-labelledby="kt_accordion_1_header_1" data-bs-parent="#kt_accordion_1">
                        <div class="accordion-body">
                            <p>Adanya perencanaan kegiatan kesehatan kerja internal dan external di Puskesmas yang tercantum
                                dalam dokumen Rencanaan Usulan Kegiatan (RUK) dan dibahas dalam minilokakarya dalam
                                pelaksanaan kegiatan</p>

                            <div class="row">
                                <div class="form-check col-md-2">
                                    <input class="form-check-input" type="radio" value="Ya" id="flexCheckDefault1"
                                        name="radio1" />
                                    <label class="form-check-label" for="flexCheckDefault1">
                                        Ya
                                    </label>
                                </div>
                                <div class="form-check col-md-2">
                                    <input class="form-check-input" type="radio" value="Tidak" id="flexCheckChecked1"
                                        name="radio1" checked />
                                    <label class="form-check-label" for="flexCheckChecked1">
                                        Tidak
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="kt_accordion_1_header_2">
                        <button class="accordion-button fs-4 fw-semibold collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#kt_accordion_1_body_2" aria-expanded="false"
                            aria-controls="kt_accordion_1_body_2" style="background-color: #2c2e3e; color: white;">
                            Ketersediaan Sumber Daya Manusia
                        </button>
                    </h2>
                    <div id="kt_accordion_1_body_2" class="accordion-collapse collapse"
                        aria-labelledby="kt_accordion_1_header_2" data-bs-parent="#kt_accordion_1">
                        <div class="accordion-body">
                            <p><strong>Silakan berikan tanda centang jika telah memenuhi atau telah melakukan.</strong></p>
                            <label class="form-check form-check-label">
                                <input class="form-check-input" type="checkbox" value="" id="penjabkk"
                                    checked>Petugas Pengelola
                                Program Kesehatan Kerja
                            </label>
                            <div id="petugasterlatih" class="mt-3" style="margin-left: 30px;">
                                <p>Apakah petugas terlatih kesehatan kerja?</p>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" value="Ya" id="flexCheckDefault2"
                                        name="radio2" />
                                    <label class="form-check-label" for="flexCheckDefault2">
                                        Ya
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" value="Tidak" id="flexCheckChecked2"
                                        name="radio2" checked />
                                    <label class="form-check-label" for="flexCheckChecked2">
                                        Tidak
                                    </label>
                                </div>
                            </div>
                            <br>
                            <p>Adanya tenaga jabatan fungsional pembimbing kesehatan kerja, minimal 1 (satu) orang Jabfung
                                Pembimbing Kesehatan Kerja</p>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" value="Ya" id="flexCheckDefault3"
                                    name="radio3" />
                                <label class="form-check-label" for="flexCheckDefault3">
                                    Ya
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" value="Tidak" id="flexCheckChecked3"
                                    name="radio3" checked />
                                <label class="form-check-label" for="flexCheckChecked3">
                                    Tidak
                                </label>
                            </div>
                            <br>
                            <label class="form-check form-check-label">
                                <input class="form-check-input" type="checkbox" value="" checked>Petugas Pengelola
                                Program Kesehatan Kerja
                            </label>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="kt_accordion_1_header_3">
                        <button class="accordion-button fs-4 fw-semibold collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#kt_accordion_1_body_3" aria-expanded="false"
                            aria-controls="kt_accordion_1_body_3" style="background-color: #2c2e3e; color: white;">
                            Pelaksanaan K3 di Puskesmas
                        </button>
                    </h2>
                    <div id="kt_accordion_1_body_3" class="accordion-collapse collapse"
                        aria-labelledby="kt_accordion_1_header_3" data-bs-parent="#kt_accordion_1">
                        <div class="accordion-body">
                            <p><strong>Silakan berikan tanda centang jika telah memenuhi atau telah melakukan.</strong>
                            </p>
                            <div>
                                {{-- <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="penjabkk" checked />
                                    <label class="form-check-label" for="penjabkk">
                                        Pemberian Imunisasi Hepatitis B pada petugas puskesmas berisiko
                                    </label>
                                </div> --}}
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="1" id="imunisasi"
                                        name="imunisasi" checked>Pemberian
                                    Imunisasi Hepatitis B pada petugas puskesmas berisiko
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="1" id="deteksi_ptm"
                                        name="deteksi_ptm">Pemberian
                                    Deteksi Dini Penyakit Tidak menular (PTM) dan Penyakit Menular (PM), KAK bagi petugas
                                    Puskesmas
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="1" id="k3_sop"
                                        name="k3_sop" checked>SOP
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="1" id="k3_peta_risiko"
                                        name="k3_peta_risiko" checked>Identifikasi
                                    Bahaya dan Risiko di Puskesmas
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="1" id="k3_jalur"
                                        name="k3_jalur" checked>Jalur & Tanda
                                    Evakuasi
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="1" id="k3_sedia_apar"
                                        name="k3_sedia_apar" checked>Tersedianya Alat
                                    Pemadam Api Ringan (APAR) yang masih berlaku
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="1" id="k3_simulasi_apar"
                                        name="k3_simulasi_apar">Simulasi Alat Pemadam Api
                                    Ringan (APAR)
                                </label>
                            </div>
                            <br>
                            <p><strong>Tersedia dan Mampu Menggunakan Alat Pelindung Diri (APD) - Mohon diupdate setiap
                                    akhir bulan / periode
                                    (Jika periode sudah terlewati maka tidak bisa diceklis kembali)</strong>
                            </p>
                            <div>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="01" id="k3_apd"
                                        name="k3_apd" checked>Januari
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="02" id="k3_apd"
                                        name="k3_apd"checked>Februari
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="03" id="k3_apd"
                                        name="k3_apd" checked>Maret
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="04" id="k3_apd"
                                        name="k3_apd">April
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="05" id="k3_apd"
                                        name="k3_apd">Mei
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="06" id="k3_apd"
                                        name="k3_apd">Juni
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="07" id="k3_apd"
                                        name="k3_apd">Juli
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="08" id="k3_apd"
                                        name="k3_apd">Agustus
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="09" id="k3_apd"
                                        name="k3_apd">September
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="10" id="k3_apd"
                                        name="k3_apd">Oktober
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="11" id="k3_apd"
                                        name="k3_apd">November
                                </label>
                                <label class="form-check form-check-label mb-3">
                                    <input class="form-check-input" type="checkbox" value="12" id="k3_apd"
                                        name="k3_apd"checked>Desember
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="kt_accordion_1_header_4">
                        <button class="accordion-button fs-4 fw-semibold collapsed" type="button"
                            data-bs-toggle="collapse" data-bs-target="#kt_accordion_1_body_4" aria-expanded="false"
                            aria-controls="kt_accordion_1_body_4" style="background-color: #2c2e3e; color: white;">
                            Jumlah Pekerja yang dilayani
                        </button>
                    </h2>
                    <div id="kt_accordion_1_body_4" class="accordion-collapse collapse"
                        aria-labelledby="kt_accordion_1_header_4" data-bs-parent="#kt_accordion_1">
                        <div class="accordion-body">
                            <div class="row ">
                                <label class="col-md-4 col-form-label"><strong>Pekerja yang dilayani</strong></label>
                                <div class="col-md-4">
                                    <input class="form-control" name="pekerja_dilayani" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Accordion-->

            <button type="submit" class="btn btn-primary mt-10">Save</button>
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
