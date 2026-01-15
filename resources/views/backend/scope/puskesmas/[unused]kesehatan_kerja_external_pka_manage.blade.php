@extends('backend.parts.master')

@section('app.title', Str::title('Pelayanan Penyakit Akibat Kerja - Sistem Informasi Terpadu Kesehatan Kerja'))

@section('content')

    <div class="card card-flush shadow-sm">
        <div class="card-header">
            <h3 class="card-title">PELAYANAN PENYAKIT AKIBAT KERJA</h3>
        </div>
    </div>

    <br>

    <div class="card shadow-sm mb-4">
        <div class="card-body fs-5">
            <ul class="nav nav-tabs flex-nowrap text-nowrap text-center">
                <li class="nav-item col-md-6">
                    <a class="nav-link active" data-bs-toggle="tab" href="#kt_tab_pane_1">Penyakit Akibat Kerja
                        (<strong>PAK</strong>)</a>
                </li>
                <li class="nav-item col-md-6">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_2">Kecelakaan Akibat Kerja
                        (<strong>KAK</strong>)</a>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel">
                    <table class="table table-striped table-row-bordered table-row-gray-300 gy-7 gs-7" id="pak_table">
                        <thead class="thead-light text-center">
                            <tr class="text-gray-800">
                                <th>Diagnosa Okupasi</th>
                                <th>Jumlah <strong>Penyakit Akibat Kerja</strong></th>
                                <th>Jumlah Terduga <strong>Penyakit Akibat Kerja</strong>
                                </th>
                                <th>Jumlah yang dirujuk <strong>Penyakit Akibat Kerja</strong></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <select name="icdx_pak[]" class="form-select">
                                        <option value=""></option>
                                        <option value="21">TB Paru Akibat Kerja (A15.0)</option>
                                        <option value="22">Mesothelioma Akibat Kerja (C45.0)</option>
                                        <option value="23">Asbestosis Akibat Kerja (J61)</option>
                                        <option value="24" selected="">Asma Akibat Kerja (J45.9)</option>
                                        <option value="25">Dermatitis kontak iritan akibat kerja (L.24)</option>
                                        <option value="26">Dermatitis kontak alergi akibat kerja (L23)</option>
                                        <option value="27">Varicella Akibat Kerja (B01)</option>
                                        <option value="28">Carpal Tunnel Syndrom Akibat Kerja (G.56.0)</option>
                                        <option value="29">Nyeri Punggung Bawah Sederhana Akibat Kerja (M54.5)
                                        </option>
                                        <option value="30">HNP Akibat Kerja (M51.1)</option>
                                        <option value="31">Katarak Juvenilis Akibat Kerja (H.26.8)</option>
                                        <option value="32">Keratitis Exposure (H16.1)</option>
                                        <option value="33">Tuli sensori neural akibat bising di tempat kerja (Noise
                                            Induced Hearing Loss) (H83.3)</option>
                                        <option value="34">Sinus baro trauma akibat kerja (T70.1)</option>
                                        <option value="35">Barotrauma (Mata, Saluran Cerna Saluran Napas, Kulit,
                                            Gigi) Akibat Kerja (T70.9)</option>
                                        <option value="36">Penyakit Dekompresi Akibat Kerja (Caisson Disease)
                                            (T70.3)</option>
                                        <option value="37">Hepatitis B Akibat kerja (B16)</option>
                                        <option value="38">Hepatitis C Akibat kerja (B17.0)</option>
                                        <option value="39">Rhinitis dan Rhinosinusitis Akibat Kerja (J00)</option>
                                        <option value="40">Laryngitis Laryngitis Akut Akibat Kerja (J04.0)</option>
                                        <option value="41">COVID 19 (B34.2)</option>
                                    </select>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control text-center" name="jumlah_total_pak[]" type="text"
                                            value="3">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control text-center" name="jumlah_terduga_total_pak[]"
                                            type="text" value="1">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control text-center" name="jumlah_rujuk_total_pak[]"
                                            type="text" value="">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>

                                <td>
                                    <!--<a href="#" class="btn addmore-pak" name="hidbtn1"><i class="fas fa-plus"></i></a>-->
                                    <a href="#" class="btn"><i class="fas fa-plus"></i></a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel">
                    ...
                </div>
            </div>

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
