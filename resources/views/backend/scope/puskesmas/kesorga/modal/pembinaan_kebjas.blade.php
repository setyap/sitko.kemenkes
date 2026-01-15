<div class="modal fade" id="mdl_6_2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pembinaan Kebugaran Jasmani <span id="bulan_6_2"></h5>
                <input type="hidden" id="input_bulan_6_2" name="bulan" value="">
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#kt_tab_sekolah"
                            onclick="get_Kebjas_AnakSekolah()">Anak Sekolah
                            (Sekolah/Madrasah/Pesantren)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_asn"
                            onclick="get_Kebjas_pekerja()">Pekerja (ASN Kecamatan/
                            Perusahaan/Pos
                            UKK)</a>
                    </li>
                    <?php
                    $calon_haji = isset($pkm_profile->membina_calon_haji) ? $pkm_profile->membina_calon_haji : '0';
                    if ($calon_haji==1) {
                        // scope puskesmas
                        ?>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_haji" onclick="get_Kebjas_haji()">Jemaah
                            Haji</a>
                    </li>
                    <?php
                    }
                    ?>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_kebjas_kelompok"
                            onclick="get_Kelompok_Bugar()">Pengukuran Kebugaran Kelompok Olahraga
                        </a>
                    </li>
                </ul>

                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="kt_tab_sekolah" role="tabpanel">
                        <div class="mt-10">
                            <h3>Pembinaan Kesehatan Olahraga di Sekolah</h3>
                            <p>Kegiatan yang dilaksanakan bersama dengan program KIA (UKS)</p>

                            <div class="accordion" id="kt_accordion_1">
                                <form action="" id="frm_kebjas_sekolah">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="kt_accordion_1_header_1">
                                            <button class="accordion-button fs-4 fw-semibold" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#kt_accordion_1_body_1"
                                                aria-expanded="true" aria-controls="kt_accordion_1_body_1"
                                                style="background-color: #2c2e3e; color: white;">
                                                Tingkat SD
                                            </button>
                                        </h2>
                                        <div id="kt_accordion_1_body_1" class="accordion-collapse collapse show"
                                            aria-labelledby="kt_accordion_1_header_1" data-bs-parent="#kt_accordion_1">
                                            <div class="accordion-body">
                                                <div class="form-group row">
                                                    <label for="example-text-input" class="col-4 col-form-label">Jumlah
                                                        SD
                                                        yang
                                                        dilakukan pemeriksaan kebugaran</label>
                                                    <div class="col-6">
                                                        <input class="form-control numberOnly" type="number"
                                                            name="sekolah_jumlah" value="" placeholder="0">
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="form-group row">
                                                    <label for="example-text-input" class="col-4 col-form-label">Total
                                                        Siswa
                                                        yang
                                                        diperiksa Kelas 4, 5 dan 6</label>
                                                    <div class="col-6">
                                                        <input class="form-control numberOnly" type="number"
                                                            name="sekolah_total_siswa" value="" placeholder="0">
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
                                                                        id="sekolah_bugar_sangat_kurang" value=""
                                                                        type="number" placeholder="0">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="">
                                                                    <input class="form-control text-center"
                                                                        name="sekolah_bugar_kurang"
                                                                        id="sekolah_bugar_kurang" value=""
                                                                        type="number" placeholder="0">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="">
                                                                    <input class="form-control text-center"
                                                                        name="sekolah_bugar_cukup"
                                                                        id="sekolah_bugar_cukup" value=""
                                                                        placeholder="0" type="number">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="">
                                                                    <input class="form-control text-center"
                                                                        name="sekolah_bugar_baik"
                                                                        id="sekolah_bugar_baik" type="number"
                                                                        value="" placeholder="0">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="">
                                                                    <input class="form-control text-center"
                                                                        name="sekolah_bugar_sangat_baik"
                                                                        id="sekolah_bugar_sangat_baik" value=""
                                                                        type="number" placeholder="0">
                                                                </div>
                                                            </td>
                                                            <td class="border-right-0">
                                                                <input class="form-control text-center"
                                                                    name="sekolah_bugar_total"
                                                                    id="sekolah_bugar_total" value=""
                                                                    type="number" placeholder="0" readonly>
                                                            </td>
                                                            <td class="border-left-0" style="vertical-align: middle;">
                                                                Orang</td>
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
                                            aria-labelledby="kt_accordion_1_header_2"
                                            data-bs-parent="#kt_accordion_1">
                                            <div class="accordion-body">
                                                <div class="form-group row">
                                                    <label for="example-text-input"
                                                        class="col-4 col-form-label">Jumlah
                                                        SMP yang
                                                        dilakukan pemeriksaan kebugaran</label>
                                                    <div class="col-6">
                                                        <input class="form-control numberOnly" name="smp_jumlah"
                                                            value="" type="number" placeholder="0">
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="form-group row">
                                                    <label for="example-text-input" class="col-4 col-form-label">Total
                                                        Siswa SMP
                                                        yang
                                                        diperiksa</label>
                                                    <div class="col-6">
                                                        <input class="form-control numberOnly" name="smp_total_siswa"
                                                            value="" type="number" placeholder="0">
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
                                                                        name="smp_bugar_sangat_kurang"
                                                                        id="smp_bugar_sangat_kurang" value="0"
                                                                        type="number" placeholder="0">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="">
                                                                    <input class="form-control text-center"
                                                                        name="smp_bugar_kurang" id="smp_bugar_kurang"
                                                                        value="0" type="number"
                                                                        placeholder="0">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="">
                                                                    <input class="form-control text-center"
                                                                        name="smp_bugar_cukup" id="smp_bugar_cukup"
                                                                        value="0" type="number"
                                                                        placeholder="0">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="">
                                                                    <input class="form-control text-center"
                                                                        name="smp_bugar_baik" id="smp_bugar_baik"
                                                                        value="0" placeholder="0"
                                                                        type="number">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="">
                                                                    <input class="form-control text-center"
                                                                        name="smp_bugar_sangat_baik"
                                                                        id="smp_bugar_sangat_baik" value="0"
                                                                        type="number" placeholder="0">
                                                                </div>
                                                            </td>
                                                            <td class="border-right-0">
                                                                <input class="form-control text-center"
                                                                    name="smp_bugar_total" id="smp_bugar_total"
                                                                    type="number" value="0" placeholder="0"
                                                                    readonly>
                                                            </td>
                                                            <td class="border-left-0" style="vertical-align: middle;">
                                                                Orang</td>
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
                                            aria-labelledby="kt_accordion_1_header_3"
                                            data-bs-parent="#kt_accordion_1">
                                            <div class="accordion-body">
                                                <div class="form-group row">
                                                    <label for="example-text-input"
                                                        class="col-4 col-form-label">Jumlah
                                                        SMA yang
                                                        dilakukan pemeriksaan kebugaran</label>
                                                    <div class="col-6">
                                                        <input class="form-control numberOnly" name="sma_jumlah"
                                                            value="" type="number"placeholder="0">
                                                    </div>
                                                </div>
                                                <br>
                                                <div class="form-group row">
                                                    <label for="example-text-input" class="col-4 col-form-label">Total
                                                        Siswa SMA
                                                        yang
                                                        diperiksa</label>
                                                    <div class="col-6">
                                                        <input class="form-control numberOnly" name="sma_total_siswa"
                                                            value="" type="number"placeholder="0">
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
                                                                        name="sma_bugar_sangat_kurang"
                                                                        id="sma_bugar_sangat_kurang" value="0"
                                                                        type="number" placeholder="0">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="">
                                                                    <input class="form-control text-center"
                                                                        name="sma_bugar_kurang" id="sma_bugar_kurang"
                                                                        value="0" type="number"
                                                                        placeholder="0">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="">
                                                                    <input class="form-control text-center"
                                                                        name="sma_bugar_cukup" id="sma_bugar_cukup"
                                                                        value="0" type="number"
                                                                        placeholder="0">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="">
                                                                    <input class="form-control text-center"
                                                                        name="sma_bugar_baik" id="sma_bugar_baik"
                                                                        type="number" value="0"
                                                                        placeholder="0">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="">
                                                                    <input class="form-control text-center"
                                                                        name="sma_bugar_sangat_baik" type="number"
                                                                        id="sma_bugar_sangat_baik" value="0"
                                                                        placeholder="0">
                                                                </div>
                                                            </td>
                                                            <td class="border-right-0">
                                                                <input class="form-control text-center"
                                                                    name="sma_bugar_total" id="sma_bugar_total"
                                                                    type="number" value="0" placeholder="0"
                                                                    readonly>
                                                            </td>
                                                            <td class="border-left-0" style="vertical-align: middle;">
                                                                Orang</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary mt-10"
                            onclick="save_AnakSekolah()">Save</button>
                    </div>

                    <div class="tab-pane fade" id="kt_tab_asn" role="tabpanel">
                        <div class="mt-10">
                            <h3>Pembinaan Kebugaran Jasmani ASN tingkat Kecamatan</h3>
                            <p>Pembinaan kebugaran jasmani berupa kegiatan pengukuran kebugaran jasmani dan pengukuran
                                minimal 1
                                kali setahun pada ASN tingkat Kecamatan</p>
                            <a href="" class="btn btn-primary" data-bs-toggle="modal" id="btn_create_ASN"
                                data-bs-target="#modalAsn"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Tambah</a>

                            <div class="table-responsive">
                                <table class="table table-striped gy-7 gs-7 text-center" id="tbl_asn">
                                    <thead>
                                        <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200"
                                            style="vertical-align: middle;">
                                            <th rowspan="2">#</th>
                                            <th rowspan="2">Jenis Instansi</th>
                                            <th rowspan="2">Lokasi</th>
                                            <th rowspan="2">Jumlah yang diukur</th>
                                            <th rowspan="2">Total Pegawai</th>
                                            {{-- <th rowspan="2">Jumlah Yang diukur Satu Kali</th>
                                            <th rowspan="2">Jumlah Yang diukur Minimal 2 Kali</th> --}}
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

                    <div class="tab-pane fade" id="kt_tab_haji" role="tabpanel">
                        <div class="mt-10">
                            <h3>Pembinaan Kebjas Jemaah Haji</h3>
                            <p>Pembinaan kebugaran jasmani berupa kegiatan pengukuran kebugaran jasmani dan pengukuran
                                minimal 1
                                kali setahun pada ASN tingkat Kecamatan</p>
                            <a href="" class="btn btn-primary" data-bs-toggle="modal" id="btn_create_haji"
                                data-bs-target="#modalHaji"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Tambah</a>

                            <div class="table-responsive">
                                <table class="table table-striped gy-7 gs-7" id="tbl_haji">
                                    <thead>
                                        <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200"
                                            style="vertical-align: middle;">
                                            <th rowspan="2">#</th>
                                            <th rowspan="2">Lokasi</th>
                                            <th rowspan="2">Jumlah Calon Haji</th>
                                            <th rowspan="2">Jumlah Calon Haji Yang diukur</th>
                                            {{-- <th rowspan="2">Jumlah Yang diukur Satu Kali</th>
                                            <th rowspan="2">Jumlah Yang diukur Minimal 2 Kali</th> --}}
                                            <th colspan="6" style="text-align: center">Kondisi Kebugaran Calon Haji
                                            </th>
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

                    <div class="tab-pane fade" id="kt_tab_kebjas_kelompok" role="tabpanel">
                        <div class="mt-10">
                            <form action="" id="frm_kelompok_bugar">
                                <h3>Pengukuran Kebugaran Kelompok Olahraga</h3>
                                {{-- <p>Kegiatan yang dilaksanakan bersama dengan program KIA untuk senam pada kelompok
                                    lansia
                                </p> --}}

                                <div class="">
                                    <div class="form-group row">
                                        <label for="example-text-input"
                                            class="col-4 col-form-label">Jumlah kelompok yang diperiksa</label>
                                        <div class="col-6">
                                            <input class="form-control numberOnly" name="kelompok_jumlah"
                                                value="" type="number"placeholder="0">
                                        </div>
                                    </div>
                                    <br>
                                    <div class="form-group row">
                                        <label for="example-text-input" class="col-4 col-form-label">Jumlah yang diperiksa kebugaran
                                        </label>
                                        <div class="col-6">
                                            <input class="form-control numberOnly" name="kelompok_total"
                                                value="" type="number"placeholder="0">
                                        </div>
                                    </div>
                                    <br>
                                    <h3>Kondisi Kebugaran</h3>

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
                                                            name="kelompok_bugar_sangat_kurang"
                                                            id="kelompok_bugar_sangat_kurang" value="0"
                                                            type="number" placeholder="0">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="">
                                                        <input class="form-control text-center"
                                                            name="kelompok_bugar_kurang" id="kelompok_bugar_kurang"
                                                            value="0" type="number"
                                                            placeholder="0">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="">
                                                        <input class="form-control text-center"
                                                            name="kelompok_bugar_cukup" id="kelompok_bugar_cukup"
                                                            value="0" type="number"
                                                            placeholder="0">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="">
                                                        <input class="form-control text-center"
                                                            name="kelompok_bugar_baik" id="kelompok_bugar_baik"
                                                            type="number" value="0"
                                                            placeholder="0">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="">
                                                        <input class="form-control text-center"
                                                            name="kelompok_bugar_sangat_baik" type="number"
                                                            id="kelompok_bugar_sangat_baik" value="0"
                                                            placeholder="0">
                                                    </div>
                                                </td>
                                                <td class="border-right-0">
                                                    <input class="form-control text-center"
                                                        name="kelompok_bugar_total" id="kelompok_bugar_total"
                                                        type="number" value="0" placeholder="0"
                                                        readonly>
                                                </td>
                                                <td class="border-left-0" style="vertical-align: middle;">
                                                    Orang</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>
                        <button type="submit" class="btn btn-primary mt-10" onclick="save_Kelompok_bugar()">Save</button>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                {{-- <button type="button" class="btn btn-primary" id="continueAction" data-bs-dismiss="modal"
                    onclick="indikator_Save('12')"">Save</button> --}}
                <button type="button" class="btn btn-secondary" id="btn_batal_kebjas">Batal</button>
            </div>
        </div>
    </div>
</div>
