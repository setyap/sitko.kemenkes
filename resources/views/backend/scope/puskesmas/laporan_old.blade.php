@extends('backend.parts.master')

@section('app.title', Str::title('Rekapitulasi Data - Sistem Informasi Terpadu Kesehatan Kerja'))

@php
    $tahun = $_GET['tahun'] ?? date('Y');
    $bulan = $_GET['bulan'] ?? date('m');

    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
@endphp

@section('content')

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <div class="card-title d-flex flex-column">
                <div class="d-flex align-items-center">
                    <span class="fs-5 fw-bold text-dark lh-1 ls-2">Laporan Pelaksanaan Kesehatan Kerja dan Olahraga
                        Puskesmas</span>
                </div>
            </div>
        </div>
        <div class="card-body fs-5">
            <form action="" id="frm_input">
                <div class="row">
                    <div class="col-sm-4">
                        <select name="bulan" id="input_bulan" class="form-select">
                            @php
                                for ($i = 0; $i < sizeof($months); $i++) {
                                    $val = $i + 1;
                                    if ($bulan == $val) {
                                        echo '<option value="' . $val . '" selected>' . $months[$i] . '</option>';
                                    } else {
                                        echo '<option value="' . $val . '">' . $months[$i] . '</option>';
                                    }
                                }
                            @endphp
                        </select>
                    </div>
                    <div class="col-sm-4">
                        <select name="tahun" id="input_tahun" class="form-select">
                            @php
                                $yearnow = date('Y');
                                $yearmin5 = date('Y') - 5;

                                for ($i = $yearnow; $i >= $yearmin5; $i--) {
                                    if ($tahun == $i) {
                                        echo '<option value="' . $i . '" selected>' . $i . '</option>';
                                    } else {
                                        echo '<option value="' . $i . '">' . $i . '</option>';
                                    }
                                }

                            @endphp
                        </select>
                    </div>

                    <div class="col-sm-4">
                        <button type="button" class="btn btn-primary me-5" style="width: 100%;"
                            id="btn_cari_rekap">Cari</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div id="result">
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <div class="card-title d-flex flex-column">
                    <div class="d-flex align-items-center">
                        <span class="fs-5 fw-bold text-dark lh-1 ls-2">Pelayanan Penyakit Akibat Kerja</span>
                    </div>
                </div>
            </div>
            <div class="card-body row">
                <div class="table-responsive">
                    <table class="table table-striped gy-7 gs-7" id="tbl_PAK">
                        <thead class="">
                            <tr class="fw-bold fs-5 text-gray-800">
                                <th>Diagnosa Okupasi</th>
                                <th>Jumlah <strong>Penyakit Akibat Kerja</strong></th>
                                <th>Jumlah Terduga <strong>Penyakit Akibat Kerja</strong>
                                </th>
                                <th>Jumlah yang dirujuk <strong>Penyakit Akibat Kerja</strong></th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <div class="card-title d-flex flex-column">
                    <div class="d-flex align-items-center">
                        <span class="fs-5 fw-bold text-dark lh-1 ls-2">Pembentukan / Pembinaan Pos UKK</span>
                    </div>
                </div>
            </div>
            <div class="card-body row">
                <div class="table-responsive">
                    <table class="table table-striped gy-7 gs-7" id="tbl_ukk">
                        <thead class="">
                            <tr class="fw-bold fs-5 text-gray-800">
                                <th>Pos UKK</th>
                                <th>Kecamatan</th>
                                <th>Jenis Usaha</th>
                                <th>Jumlah Anggota</th>
                                <th>Jumlah Kader</th>
                                <th>Risiko Kesehatan</th>
                                <th class="text-center">Terakhir Dibina</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <div class="card-title d-flex flex-column">
                    <div class="d-flex align-items-center">
                        <span class="fs-5 fw-bold text-dark lh-1 ls-2">Pendataan / Pembinaan Perusahaan</span>
                    </div>
                </div>
            </div>
            <div class="card-body row">
                <div class="table-responsive">
                    <table class="table  table-striped gy-7 gs-7" id="tbl_kerja">
                        <thead class="">
                            <tr class="fw-bold fs-5 text-gray-800">
                                <th>#</th>
                                <th>Nama Tempat Kerja</th>
                                <th>Alamat</th>
                                <th>Jenis</th>
                                <th class="text-center">Terakhir Dibina</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <div class="card-title d-flex flex-column">
                    <div class="d-flex align-items-center">
                        <span class="fs-5 fw-bold text-dark lh-1 ls-2">Kegiatan Peningkatan Aktifitas Fisik di
                            Puskesmas</span>
                    </div>
                </div>
            </div>
            <div class="card-body row">
                <div class="table-responsive">
                    <table class="table text-center table-striped gy-7 gs-7" id="tbl_fisik">
                        <thead>
                            <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200"
                                style="vertical-align: middle;">
                                <th colspan="3">Peregangan</th>
                                <th colspan="2">Senam Bersama</th>
                                <th colspan="4">Pemeriksaan Kebugaran</th>
                            </tr>
                            <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                <th>Rentang</th>
                                <th>Jumlah Peserta</th>
                                <th>Jumlah Pegawai</th>
                                <th>Rentang</th>
                                <th>Jumlah Peserta</th>
                                <th>Pengukuran Satu Kali</th>
                                <th>Pengukuran Dua Kali</th>
                                <th>Pengukuran Tiga Kali</th>
                                <th>Pengukuran Empat Kali</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <div class="card-title d-flex flex-column">
                    <div class="d-flex align-items-center">
                        <span class="fs-5 fw-bold text-dark lh-1 ls-2">Pembinaan Kebugaran Jasmani</span>
                    </div>
                </div>
            </div>
            <div class="card-body row">
                <div class="table-responsive">
                    <table class="table table-striped gy-7 gs-7" id="tbl_kebjas">
                        <thead>
                            <tr class="fw-bold fs-5 text-gray-800">
                                <th>Tingkat Pembinaan</th>
                                {{-- <th>Jumlah Kelompok</th>
                                <th>Total Peserta</th> --}}
                                <th class="text-center">Baik Sekali</th>
                                <th class="text-center">Baik</th>
                                <th class="text-center">Cukup</th>
                                <th class="text-center">Kurang</th>
                                <th class="text-center">Kurang Sekali</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <div class="card-title d-flex flex-column">
                    <div class="d-flex align-items-center">
                        <span class="fs-5 fw-bold text-dark lh-1 ls-2">Pembinaan Kelompok Olahraga</span>
                    </div>
                </div>
            </div>
            <div class="card-body row">
                <div class="table-responsive">
                    <table class="table text-center table-striped gy-7 gs-7" id="tbl_kelga">
                        <thead>
                            <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200"
                                style="vertical-align: middle;">
                                <th colspan="2">Ibu Hamil</th>
                                <th colspan="2">Lansia</th>
                                <th colspan="2">Kelompok Olahraga Masyarakat</th>
                            </tr>
                            <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                <th>Jumlah Kelompok Dibina</th>
                                <th>Total Peserta</th>
                                <th>Jumlah Kelompok Dibina</th>
                                <th>Total Peserta</th>
                                <th>Jumlah Kelompok Dibina</th>
                                <th>Total Peserta</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <div class="card-title d-flex flex-column">
                    <div class="d-flex align-items-center">
                        <span class="fs-5 fw-bold text-dark lh-1 ls-2">Pelayanan Kesehatan Olahraga</span>
                    </div>
                </div>
            </div>
            <div class="card-body row">
                <div class="table-responsive">
                    <table class="table text-center table-striped gy-7 gs-7" id="tbl_kesga">
                        <thead>
                            <tr class="fw-bold fs-5 text-gray-800">
                                <th>Jumlah Cidera Olahraga</th>
                                <th>Edukasi Latihan Fisik BBTT</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@section('js.code.private')
    <script>
        var months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];
        var bina_haji = '<?php echo $bina_haji; ?>';

        $(document).ready(function() {
            $('#result').hide()
        })

        $('#btn_cari_rekap').on('click', function(e) {
            $('#result').show();
            $("#tbl_PAK").find('tbody').html('');

            getPAK();
            getUKK();
            getKerjas();
            getFisikPKM();
            getKebjas();
            getKelga();
            getPelKesga();
        })

        function getPAK() {
            var form = $('#frm_input');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            $.ajax({
                url: '{{ route('pkm.getRekapPAK') }}',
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
                var table = $("#tbl_PAK");
                var data_pak = response.data;
                var list = '';
                table.DataTable().destroy();

                if (data_pak.length != 0) {
                    $.each(data_pak, function(k, v) {
                        var jumlah = v['jumlah'];
                        var jumlah_terduga = v['jumlah_terduga'];
                        var jumlah_rujuk = v['jumlah_rujuk'];

                        list += `<tr>
                        <td>` + v['dx_okupasi'] + `</td>
                        <td class="text-center" style="vertical-align: middle;">` + jumlah_rujuk + ` Orang</td>
                        <td class="text-center" style="vertical-align: middle;">` + jumlah_terduga + ` Orang</td>
                        <td class="text-center" style="vertical-align: middle;">` + jumlah_rujuk + ` Orang</td>
                    </tr>`
                    })
                    table.find('tbody').html(list);
                    table.DataTable();
                } else {
                    list += `<tr>
                        <td>--</td>
                        <td class="text-center" style="vertical-align: middle;">--</td>
                        <td class="text-center" style="vertical-align: middle;">--</td>
                        <td class="text-center" style="vertical-align: middle;">--</td>
                    </tr>`
                    table.find('tbody').html(list);
                }


            });
        }

        function getUKK() {
            var form = $('#frm_input');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            $.ajax({
                url: '{{ route('pkm.getRekapUKK') }}',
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
                var table = $("#tbl_ukk");

                var data_UKK = response.data;
                var list = '';
                table.DataTable().destroy();

                $.each(data_UKK, function(k, v) {
                    var pembinaan = v['pembinaan'];
                    var bulanInt = v['bulan'];
                    var bulan = months[bulanInt - 1];

                    var jumlah_anggota = v['jumlah_anggota'];
                    var jumlah_kader = v['jumlah_kader'];
                    var potensi_risiko = v['potensi_risiko'];

                    list += `<tr>
                        <td>` + v['nama_ukk'] + `</td>
                        <td>` + v['kecamatan'] + `</td>
                        <td>` + v['jenis_usaha'] + `</td>
                        <td class="text-center" style="vertical-align: middle;">` + jumlah_anggota + `</td>
                        <td class="text-center" style="vertical-align: middle;">` + jumlah_kader + `</td>
                        <td class="text-center" style="vertical-align: middle;">` + potensi_risiko + `</td>`;
                    if (pembinaan == 1) {
                        list += `<td class="text-center" style="vertical-align: middle;">` + bulan + ` ` +
                            v['tahun'] + `</td>`;
                    } else {
                        list += `<td class="text-center" style="vertical-align: middle;">-</td>`;
                    }
                    list += `</tr>`;
                })
                table.find('tbody').html(list);
                table.DataTable();
            });
        }

        function getKerjas() {
            var form = $('#frm_input');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            $.ajax({
                url: '{{ route('pkm.getRekapKerjas') }}',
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
                var table = $("#tbl_kerja");

                var data_kerja = response.data;
                var list = '';
                var no = 1;
                table.DataTable().destroy();

                $.each(data_kerja, function(k, v) {
                    var pembinaan = v['pembinaan'];
                    var bulanInt = v['bulan'];
                    var bulan = months[bulanInt - 1];
                    var alamat = '-';

                    if (v['alamat'] != null) {
                        alamat = v['alamat'];
                    }
                    list += `<tr>
                        <td>` + no + `</td>
                        <td>` + v['nama'] + `</td>
                        <td>` + alamat + `</td>
                        <td>` + v['jenis'] + `</td>`;
                    if (pembinaan == 1) {
                        list += `<td class="text-center" style="vertical-align: middle;">` + bulan + ` ` +
                            v['tahun'] + `</td>`;
                    } else {
                        list += `<td class="text-center" style="vertical-align: middle;">-</td>`;
                    }
                    list += `</tr>`;
                    no++;
                })
                table.find('tbody').html(list);
                table.DataTable();
            });
        }

        function getFisikPKM() {
            var form = $('#frm_input');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            $.ajax({
                url: '{{ route('pkm.getRekapFisik') }}',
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
                var table = $("#tbl_fisik");
                table.DataTable().destroy();

                var data_pak = response.data;
                var list = '';
                var peregangan_jumlah_peserta = data_pak['peregangan_jumlah_peserta'];
                var peregangan_total_pegawai = data_pak['peregangan_total_pegawai'];
                var senam_jumlah_peserta = data_pak['senam_jumlah_peserta'];
                var bina_ukur_satukali = data_pak['bina_ukur_satukali'];
                var bina_ukur_duakali = data_pak['bina_ukur_duakali'];
                var bina_ukur_tigakali = data_pak['bina_ukur_tigakali'];
                var bina_ukur_empatkali = data_pak['bina_ukur_empatkali'];

                // console.log(data_pak.length!=0);
                if (data_pak.length != 0) {
                    list += `<tr>
                            <td>` + data_pak['peregangan_type'] + `</td>
                            <td>` + peregangan_jumlah_peserta + `</td>
                            <td>` + peregangan_total_pegawai + `</td>
                            <td>` + data_pak['senam_type'] + `</td>
                            <td>` + senam_jumlah_peserta + `</td>
                            <td>` + bina_ukur_satukali + `</td>
                            <td>` + bina_ukur_duakali + `</td>
                            <td>` + bina_ukur_tigakali + `</td>
                            <td>` + bina_ukur_empatkali + `</td>
                        </tr>`;

                        table.find('tbody').html(list);
                        table.DataTable();
                } else {
                    list += `<tr>
                            <td>--</td>
                            <td>--</td>
                            <td>--</td>
                            <td>--</td>
                            <td>--</td>
                            <td>--</td>
                            <td>--</td>
                            <td>--</td>
                            <td>--</td>
                        </tr>`;

                    table.find('tbody').html(list);
                }
            });
        }

        function getKebjas() {
            var form = $('#frm_input');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            $.ajax({
                url: '{{ route('pkm.getRekapKebjas') }}',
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
                var table = $("#tbl_kebjas");

                var data_kebjas = response.data;
                var list = '';
                $.each(data_kebjas, function(k, v) {

                    var tingkat = v['tingkat'];
                    var jumlah_sangat_kurang = v['jumlah_sangat_kurang'];
                    var jumlah_kurang = v['jumlah_kurang'];
                    var jumlah_cukup = v['jumlah_cukup'];
                    var jumlah_baik = v['jumlah_baik'];
                    var jumlah_sangat_baik = v['jumlah_sangat_baik'];

                    if (tingkat == 'Haji') {
                        if (bina_haji == 1) {
                            list += `<tr>
                            <td>` + tingkat + `</td>
                            <td class="text-center" style="vertical-align: middle;">` + jumlah_sangat_baik + `</td>
                            <td class="text-center" style="vertical-align: middle;">` + jumlah_baik + `</td>
                            <td class="text-center" style="vertical-align: middle;">` + jumlah_cukup + `</td>
                            <td class="text-center" style="vertical-align: middle;">` + jumlah_kurang + `</td>
                            <td class="text-center" style="vertical-align: middle;">` + jumlah_sangat_kurang + `</td>
                            </tr>`;
                        }
                    } else {
                        list += `<tr>
                        <td>` + tingkat + `</td>
                        <td class="text-center" style="vertical-align: middle;">` + jumlah_sangat_baik + `</td>
                        <td class="text-center" style="vertical-align: middle;">` + jumlah_baik + `</td>
                        <td class="text-center" style="vertical-align: middle;">` + jumlah_cukup + `</td>
                        <td class="text-center" style="vertical-align: middle;">` + jumlah_kurang + `</td>
                        <td class="text-center" style="vertical-align: middle;">` + jumlah_sangat_kurang + `</td>
                        </tr>`;
                    }


                })
                table.find('tbody').html(list);
                // table.DataTable();
            });
        }

        function getKelga() {
            var form = $('#frm_input');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            $.ajax({
                url: '{{ route('pkm.getRekapKelga') }}',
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
                var table = $("#tbl_kelga");

                var data_kelga = response.data;
                var list = '';

                if (data_kelga.length != 0) {
                    list += `<tr>
                            <td>` + data_kelga['bina_hamil'] + `</td>
                            <td>` + data_kelga['peserta_hamil'] + `</td>
                            <td>` + data_kelga['bina_lansia'] + `</td>
                            <td>` + data_kelga['peserta_lansia'] + `</td>
                            <td>` + data_kelga['bina_masyarakat'] + `</td>
                            <td>` + data_kelga['peserta_masyarakat'] + `</td>
                        </tr>`;
                }

                table.find('tbody').html(list);
                // table.DataTable();

            })
        }

        function getPelKesga() {
            var form = $('#frm_input');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            $.ajax({
                url: '{{ route('pkm.getRekapPelKesga') }}',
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
                var table = $("#tbl_kesga");

                var data_kelga = response.data;
                var list = '';

                list += `<tr>
                            <td>` + data_kelga['cidera_olahraga'] + `</td>
                            <td>` + data_kelga['edukasi_bbtt'] + `</td>
                        </tr>`;


                table.find('tbody').html(list);
                // table.DataTable();

            })
        }
    </script>
@endsection

@endsection
