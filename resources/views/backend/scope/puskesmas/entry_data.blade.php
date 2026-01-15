@extends('backend.parts.master')

@section('app.title', Str::title('Entry Data - Sistem Informasi Terpadu Kesehatan Kerja'))
@section('content')

    <?php

    $tahun = $_GET['tahun'] ?? date('Y');

    ?>

    <div class="card card-flush shadow-sm">
        <div class="card-header">
            {{-- <h3 class="card-title">Selamat Datang {{ Str::title($pkm->nama_fasyankes) }}</h3> --}}
            <h3 class="card-title">Form Entry Data Kesehatan Kerja & Olahraga</h3>
        </div>
    </div>

    <br>

    <div class="card shadow-sm mb-4">
        <form action="{{ route('pkm.entry_data') }}" method="GET">
            <div class="card-body row">
                <div class="col-sm-8">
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
                    <button type="submit" class="btn btn-primary me-5" style="width: 100%;">Pilih Tahun</button>
                </div>
            </div>
        </form>
    </div>

    {{-- Variable --}}

    <div class="row mb-4">
        <div class="mt-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Variable Data Tahunan</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="card-table table table-borderless perencanaan_table">
                        <thead style="background-color: #e5e4e4">
                            <tr class="fw-bold fs-5 text-dark">
                                <th>Variable Kesehatan Kerja</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Perencanaan</td>
                                <td>
                                    {{-- <a href="javascript:void(0);" onclick="open_Modal('mdl_1_1_1')"> --}}
                                    <a href="javascript:void(0);" onclick="open_Modal('mdl_1_1')">
                                        <u>{{ $dashboard_tahunan['variabel_1'] }}</u>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>Pengelola program kesehatan kerja</td>
                                <td>
                                    {{-- <a href="javascript:void(0);" onclick="open_Modal('mdl_2_1_1')"> --}}
                                    <a href="javascript:void(0);" onclick="open_Modal('mdl_2_1')">
                                        <u>{{ $dashboard_tahunan['variabel_2'] }}</u>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>Jabfung pembimbing kesehatan kerja</td>
                                <td>
                                    {{-- <a href="javascript:void(0);" onclick="open_Modal('mdl_3_1_1')"> --}}
                                    <a href="javascript:void(0);" onclick="open_Modal('mdl_3_1')">
                                        <u>{{ $dashboard_tahunan['variabel_3'] }}</u>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>SOP</td>
                                <td>
                                    {{-- <a href="javascript:void(0);" onclick="open_Modal('mdl_4_1_1')"> --}}
                                    <a href="javascript:void(0);" onclick="open_Modal('mdl_4_1')">
                                        <u>{{ $dashboard_tahunan['variabel_4'] }}</u>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>Peta identifikasi bahaya dan risiko di
                                    Puskesmas</td>
                                <td>
                                    {{-- <a href="javascript:void(0);" onclick="open_Modal('mdl_5_1_1')"> --}}
                                    <a href="javascript:void(0);" onclick="open_Modal('mdl_5_1')">
                                        <u>{{ $dashboard_tahunan['variabel_5'] }}</u>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>Jalur dan tanda evakuasi</td>
                                <td>
                                    {{-- <a href="javascript:void(0);" onclick="open_Modal('mdl_6_1_1')"> --}}
                                    <a href="javascript:void(0);" onclick="open_Modal('mdl_6_1')">
                                        <u>{{ $dashboard_tahunan['variabel_6'] }}</u>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>Ketersediaan APAR</td>
                                <td>
                                    {{-- <a href="javascript:void(0);" onclick="open_Modal('mdl_7_1_1')"> --}}
                                    <a href="javascript:void(0);" onclick="open_Modal('mdl_7_1')">
                                        <u>{{ $dashboard_tahunan['variabel_7'] }}</u>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th></th>
                                <th></th>
                            </tr>
                        </tbody>

                        <thead style="background-color: #e5e4e4">
                            <tr class="fw-bold fs-5 text-dark">
                                <th>Variable Kesehatan Olahraga</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Perencanaan</td>
                                <td>
                                    {{-- <a href="javascript:void(0);" onclick="open_Modal('mdl_1_2_1')"> --}}
                                    <a href="javascript:void(0);" onclick="open_Modal('mdl_8_1')">
                                        <u>{{ $dashboard_tahunan['variabel_8'] }}</u>
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Variable Data Bulanan</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="card-table table  perencanaan_table">
                        <thead>
                            <tr class="fw-bold fs-5 text-dark">
                                <th style="width: 320px;">Nama Variabel</th>
                                <?php
                                $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                                $jml_bln = count($bulan);
                                for ($i = 0; $i < $jml_bln; $i++) {
                                    echo "<th>$bulan[$i]</th>";
                                }
                                ?>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="fw-bold text-dark" style="background-color: #e5e4e4">
                                <th colspan="13">Variabel Kesehatan Kerja</th>
                            </tr>
                            <tr>
                                <td>Pelayanan Penyakit Akibat Kerja </td>
                                <?php
                                $data_bulanan = $dashboard_bulanan['variabel_1'];
                                foreach ($data_bulanan as $key => $val) {
                                    $data = $val['nilai'];
                                    $val_bulan = $val['bulan'];

                                    // echo '<td>'.$val['nilai'].'</td>';
                                    echo '<td>';
                                    echo '<a href="javascript:void(0);" onclick="open_alert(\'1_2\',\'' . $val_bulan . '\')">';
                                    if (is_null($data) || $data == '0') {
                                        echo '?';
                                    } else {
                                        echo '&#10003;';
                                    }
                                    echo '</a>';
                                    echo '</td>';
                                }
                                ?>
                            </tr>
                            <tr>
                                <td>Deteksi dini Penyakit Tidak Menular dan
                                    pencegahan Penyakit Menular pada petugas</td>
                                <?php
                                $data_bulanan = $dashboard_bulanan['variabel_2'];
                                foreach ($data_bulanan as $key => $val) {
                                    $data = $val['nilai'];
                                    $val_bulan = $val['bulan'];

                                    // echo '<td>'.$val['nilai'].'</td>';
                                    echo '<td>';
                                    echo '<a href="javascript:void(0);" onclick="open_Modal_Month(\'mdl_2_2\',\'' . $val_bulan . '\')">';
                                    if (is_null($data) || $data == '0') {
                                        echo '?';
                                    } else {
                                        echo '&#10003;';
                                    }
                                    echo '</a>';
                                    echo '</td>';
                                }
                                ?>
                            </tr>
                            <tr>
                                <td>Pembentukan / Pembinaan Pos UKK</td>
                                <?php
                                $data_bulanan = $dashboard_bulanan['variabel_3'];
                                foreach ($data_bulanan as $key => $val) {
                                    $data = $val['nilai'];
                                    $val_bulan = $val['bulan'];

                                    // echo '<td>'.$val['nilai'].'</td>';
                                    echo '<td>';
                                    // echo '<a href="javascript:void(0);" onclick="open_Modal_Month(\'mdl_3_2\',\'' . $val_bulan . '\')">';
                                    echo '<a href="javascript:void(0);" onclick="open_alert(\'3_2\',\'' . $val_bulan . '\')">';
                                    if (is_null($data) || $data == '0') {
                                        echo '?';
                                    } else {
                                        echo '&#10003;';
                                    }
                                    echo '</a>';
                                    echo '</td>';
                                }
                                ?>
                            </tr>
                            <tr>
                                <td>Pendataan / Pembinaan Perusahaan</td>
                                <?php
                                $data_bulanan = $dashboard_bulanan['variabel_4'];
                                foreach ($data_bulanan as $key => $val) {
                                    $data = $val['nilai'];
                                    $val_bulan = $val['bulan'];

                                    // echo '<td>'.$val['nilai'].'</td>';
                                    echo '<td>';
                                    // echo '<a href="javascript:void(0);" onclick="open_Modal_Month(\'mdl_4_2\',\'' . $val_bulan . '\')">';
                                    echo '<a href="javascript:void(0);" onclick="open_alert(\'4_2\',\'' . $val_bulan . '\')">';
                                    if (is_null($data) || $data == '0') {
                                        echo '?';
                                    } else {
                                        echo '&#10003;';
                                    }
                                    echo '</a>';
                                    echo '</td>';
                                }
                                ?>
                            </tr>
                            <tr>
                                <th></th>
                                <th></th>
                            </tr>
                            <tr class="fw-bold text-dark" style="background-color: #e5e4e4">
                                <th colspan="13">Variabel Kesehatan Olahraga</th>
                            </tr>
                            <tr>
                                <td>Kegiatan Peningkatan Aktifitas Fisik di Puskesmas</td>
                                <?php
                                $data_bulanan = $dashboard_bulanan['variabel_5'];
                                foreach ($data_bulanan as $key => $val) {
                                    $data = $val['nilai'];
                                    $val_bulan = $val['bulan'];

                                    // echo '<td>'.$val['nilai'].'</td>';
                                    echo '<td>';
                                    // echo '<a href="javascript:void(0);" onclick="open_Modal_Month(\'mdl_5_2\',\'' . $val_bulan . '\')">';
                                    echo '<a href="javascript:void(0);" onclick="open_alert(\'5_2\',\'' . $val_bulan . '\')">';
                                    if (is_null($data) || $data == '0') {
                                        echo '?';
                                    } else {
                                        echo '&#10003;';
                                    }
                                    echo '</a>';
                                    echo '</td>';
                                }
                                ?>
                            </tr>
                            <tr>
                                <td>Pembinaan Kebugaran Jasmani</td>
                                <?php
                                $data_bulanan = $dashboard_bulanan['variabel_6'];
                                foreach ($data_bulanan as $key => $val) {
                                    $data = $val['nilai'];
                                    $val_bulan = $val['bulan'];

                                    // echo '<td>'.$val['nilai'].'</td>';
                                    echo '<td>';
                                    // echo '<a href="javascript:void(0);" onclick="open_Modal_Month(\'mdl_6_2\',\'' . $val_bulan . '\')">';
                                    echo '<a href="javascript:void(0);" onclick="open_alert(\'6_2\',\'' . $val_bulan . '\')">';
                                    if (is_null($data) || $data == '0') {
                                        echo '?';
                                    } else {
                                        echo '&#10003;';
                                    }
                                    echo '</a>';
                                    echo '</td>';
                                }
                                ?>
                            </tr>
                            <tr>
                                <td>Pembinaan Kelompok Olahraga</td>
                                <?php
                                $data_bulanan = $dashboard_bulanan['variabel_7'];
                                foreach ($data_bulanan as $key => $val) {
                                    $data = $val['nilai'];
                                    $val_bulan = $val['bulan'];

                                    // echo '<td>'.$val['nilai'].'</td>';
                                    echo '<td>';
                                    // echo '<a href="javascript:void(0);" onclick="open_Modal_Month(\'mdl_7_2\',\'' . $val_bulan . '\')">';
                                    echo '<a href="javascript:void(0);" onclick="open_alert(\'7_2\',\'' . $val_bulan . '\')">';
                                    if (is_null($data) || $data == '0') {
                                        echo '?';
                                    } else {
                                        echo '&#10003;';
                                    }
                                    echo '</a>';
                                    echo '</td>';
                                }
                                ?>
                            </tr>
                            <tr>
                                <td>Pelayanan Kesehatan Olahraga</td>
                                <?php
                                $data_bulanan = $dashboard_bulanan['variabel_8'];
                                foreach ($data_bulanan as $key => $val) {
                                    $data = $val['nilai'];
                                    $val_bulan = $val['bulan'];

                                    // echo '<td>'.$val['nilai'].'</td>';
                                    echo '<td>';
                                    // echo '<a href="javascript:void(0);" onclick="open_Modal_Month(\'mdl_8_2\',\'' . $val_bulan . '\')">';
                                    echo '<a href="javascript:void(0);" onclick="open_alert(\'8_2\',\'' . $val_bulan . '\')">';
                                    if (is_null($data) || $data == '0') {
                                        echo '?';
                                    } else {
                                        echo '&#10003;';
                                    }
                                    echo '</a>';
                                    echo '</td>';
                                }
                                ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <div class="card-title d-flex flex-column">
                <div class="d-flex align-items-center">
                    <span class="fs-5 fw-bold text-dark lh-1 ls-2">Dokumen Data Dukung</span>
                </div>
            </div>
        </div>
        <div class="card-body row">
            <div class="table-responsive">
                <table class="table table-striped gy-7 gs-7 text-center" id="tbl_data_dukung">
                    <thead>
                        <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200 ">
                            <th>#</th>
                            <th>Bulan</th>
                            <th>Unggah Data</th>
                            <th>Aksi</th>
                            {{-- <th>Aksi</th> --}}
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.scope.puskesmas.modal_bulanan')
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
    @include('backend.scope.puskesmas.kesja.modal.pembentukan_ukk')
    @include('backend.scope.puskesmas.kesja.modal.create_ukk')
    @include('backend.scope.puskesmas.kesja.modal.pendataan_perusahaan')
    @include('backend.scope.puskesmas.kesja.modal.create_perusahaan')
    @include('backend.scope.puskesmas.kesja.modal.bina_kerja')
    {{-- @include('backend.scope.puskesmas.kesja.modal.pembinaan_perusahaan') --}}
    {{-- @include('backend.scope.puskesmas.kesja.modal.peta_wilayah_kerja_puskesmas') --}}
    {{-- @include('backend.scope.puskesmas.kesja.modal.peta_distribusi') --}}

    {{-- modal kesorga --}}
    @include('backend.scope.puskesmas.kesorga.modal.perencanaan')
    @include('backend.scope.puskesmas.kesorga.modal.fisik_puskesmas')
    @include('backend.scope.puskesmas.kesorga.modal.pelayanan_kes_olahraga')
    @include('backend.scope.puskesmas.kesorga.modal.pembinaan_kebjas')
    @include('backend.scope.puskesmas.kesorga.modal.pembinaan_asn')
    @include('backend.scope.puskesmas.kesorga.modal.pembinaan_haji')
    @include('backend.scope.puskesmas.kesorga.modal.pembinaan_kel_olahraga')
    @include('backend.scope.puskesmas.kesorga.modal.pembinaan_olahraga_masyarakat')
    {{-- @include('backend.scope.puskesmas.kesorga.modal.peregangan') --}}
    {{-- @include('backend.scope.puskesmas.kesorga.modal.senam_bersama') --}}
    {{-- @include('backend.scope.puskesmas.kesorga.modal.kebugaran') --}}
    {{-- @include('backend.scope.puskesmas.kesorga.modal.analisa_kebugaran') --}}
    {{-- @include('backend.scope.puskesmas.kesorga.modal.latihan_fisik_bumil') --}}
    {{-- @include('backend.scope.puskesmas.kesorga.modal.latihan_fisik_lansia') --}}
    {{-- @include('backend.scope.puskesmas.kesorga.modal.pembinaan_kebjas_sekolah') --}}
    {{-- @include('backend.scope.puskesmas.kesorga.modal.pembinaan_kelmas') --}}
    {{-- @include('backend.scope.puskesmas.kesorga.modal.pembinaan_asn') --}}

    @include('backend.scope.puskesmas.datatable_action.data_dukung_view')

@endsection


@section('js.code.private')

    {{-- Data View --}}
    <script>
        var months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        var tahun = $('#input_tahun').val();

        $(document).ready(function() {
            getDataDukung()
        });
    </script>

    {{-- Data Dukung --}}
    <script>
        function UploadFile(bulan) {
            // Get the selected file
            var files = $('#file_dukung' + bulan)[0].files;
            // console.log(file);
            // var file = $('[name="file"]').val();
            var NewData = new FormData();
            NewData.append('file', files[0]);
            NewData.append('bulan', bulan);
            NewData.append('tahun', tahun);

            if (files.length > 0) {
                $.ajax({
                    url: '{{ route('pkm.save_Data_Dukung') }}',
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
                            getDataDukung()
                            Swal.close();
                        }, 1000);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: response.msg,
                        });
                    }
                })
            } else {
                alert("Please select a file.");
            }
        };

        function viewDataDukung(bulan, file_upload) {
            var month = months[bulan - 1];
            $("#mdl_data_dukung").modal("show");

            $('#bulan_data_dukung').html('Bulan ' + month + ' ' + tahun);

            $('#viewPDF').attr('src', '{{ url('data_dukung') }}/' + file_upload)
        }

        function delDataDukung(bulan, fileupload) {
            var month = months[bulan - 1];

            var confirmed = confirm("Hapus data dukung bulan " + month + " " + tahun + "?");

            var NewData = new FormData();
            NewData.append('bulan', bulan);
            NewData.append('tahun', tahun);
            NewData.append('fileupload', fileupload);

            if (confirmed) {
                $.ajax({
                    url: '{{ route('pkm.del_Data_Dukung') }}',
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
                            getDataDukung()
                            Swal.close();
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
        }

        function getDataDukung() {
            var table = $('#tbl_data_dukung').DataTable({
                ajax: {
                    url: "{{ route('pkm.get_Data_Dukung') }}",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        d.tahun = tahun;
                    }
                },
                serverSide: true,
                processing: true,
                destroy: true,
                aaSorting: [
                    [0, "asc"]
                ],
                paging: false,
                columnDefs: [{
                    className: "dt-body-left",
                    "targets": [1, 2]
                }],
                columns: [{
                        data: 'bulanInt',
                        name: 'bulanInt'
                    },
                    {
                        data: 'bulan',
                        name: 'bulan'
                    },
                    {
                        data: 'file',
                        name: 'file'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                ]
            });
        }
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
        <?php $tenaga_pak = isset($pkm_profile) ? $pkm_profile->tenaga_pak : 0; ?>
        var tenaga_pak = '<?php echo $tenaga_pak; ?>';

        $(document).ready(function() {

            var table = $('#pak_table')[0];

            $(table).on('click', '.remove-pak', function(event) {
                event.preventDefault();
                var delConfirm = confirm("Yakin ingin menghapus data ini?");
                if (delConfirm) {
                    $(this).closest('tr').remove();
                }
            });

            $("#pak_table tbody").on('click', '.addmore-pak', function(e) {
                var list = '';
                list += `<tr style="vertical-align: middle;">
                                    <td>
                                        <select name="icdx_pak[]" class="form-select">
                                            <option value="" selected disabled>-- Pilih Diagnosa --</option>
                                            <?php
                                            foreach ($icdx as $data) {
                                                echo '<option value="' . $data['id'] . '">' . $data['dx_okupasi'] . '(' . $data['kode_icdx'] . ')</option>';
                                            }
                                            ?>
                                        </select>
                                    </td>`;
                if (tenaga_pak != 1) {
                    list += `<td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_total_pak[]"
                                                type="number" placeholder="0" value="" readonly>
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_terduga_total_pak[]"
                                                type="number" placeholder="0" value="">
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_rujuk_total_pak[]"
                                                type="number" placeholder="0" value="" readonly>
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </td>

                                    <td>`;
                } else {
                    list += `<td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_total_pak[]"
                                                type="number" placeholder="0" value="">
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_terduga_total_pak[]"
                                                type="number" placeholder="0" value="">
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_rujuk_total_pak[]"
                                                type="number" placeholder="0" value="">
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </td>

                                    <td>`;
                }

                list += `<a href="javascript:void(0);" class="btn addmore-pak"><i class="fas fa-plus"></i></a>
                <a href="#" class="btn remove-pak"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>`;


                $(list).insertAfter($("#pak_table tbody").find('tr:last')).find('input:text').val('');
            });
        });

        function Entry_pak_old(value, tahun, monthInt) {
            var table = $("#pak_table");

            if (value == 0 || value == null) {
                table.find('tbody').html(
                    `<tr style="vertical-align: middle;">
                                    <td>
                                        <select name="icdx_pak[]" class="form-select">
                                            <option value="">-- Pilih Diagnosa --</option>
                                            <?php
                                            foreach ($icdx as $data) {
                                                echo '<option value="' . $data['id'] . '">' . $data['dx_okupasi'] . '(' . $data['kode_icdx'] . ')</option>';
                                            }
                                            ?>
                                        </select>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_total_pak[]"
                                                type="text" value="">
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_terduga_total_pak[]"
                                                type="text" value="">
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
                                        <a href="javascript:void(0);" class="btn addmore-pak"><i
                                                class="fas fa-plus"></i></a>
                                    </td>
                                </tr>`
                )
            } else {
                var NewData = new FormData();
                NewData.append('tahun', tahun);
                NewData.append('bulan', monthInt);

                $.ajax({
                    url: '{{ route('pkm.getdataPAK') }}',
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
                        var data = response.data;
                        // console.log(data.length);

                        if (data.length == 0) {
                            table.find('tbody').html(
                                `<tr style="vertical-align: middle;">
                                    <td>
                                        <select name="icdx_pak[]" class="form-select">
                                            <option value="">-- Pilih Diagnosa --</option>
                                            <?php
                                            foreach ($icdx as $data) {
                                                echo '<option value="' . $data['id'] . '">' . $data['dx_okupasi'] . '(' . $data['kode_icdx'] . ')</option>';
                                            }
                                            ?>
                                        </select>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_total_pak[]"
                                                type="text" value="">
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_terduga_total_pak[]"
                                                type="text" value="">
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
                                        <a href="javascript:void(0);" class="btn addmore-pak"><i
                                                class="fas fa-plus"></i></a>
                                    </td>
                                </tr>`
                            )
                        } else {
                            var list = '';

                            $.each(data, function(k, v) {

                                var icdx_id = v['icdx_id'];
                                // console.log(icdx_id);
                                list += `<tr style="vertical-align: middle;">
                                            <td>
                                                <select name="icdx_pak[` + k + `]" class="form-select">
                                                    <option value="">-- Pilih Diagnosa --</option>
                                                    <?php
                                                    foreach ($icdx as $data) {
                                                        echo '<option value="' . $data['id'] . '">' . $data['dx_okupasi'] . '(' . $data['kode_icdx'] . ')</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <input class="form-control text-center" name="jumlah_total_pak[` +
                                    k + `]"
                                                        type="text" value="` + v['jumlah'] +
                                    `">
                                                    <div class="input-group-append"><span class="input-group-text"
                                                            id="basic-addon2">Orang</span></div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <input class="form-control text-center" name="jumlah_terduga_total_pak[` +
                                    k + `]"
                                                        type="text" value="` + v['jumlah_terduga'] +
                                    `">
                                                    <div class="input-group-append"><span class="input-group-text"
                                                            id="basic-addon2">Orang</span></div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <input class="form-control text-center" name="jumlah_rujuk_total_pak[` +
                                    k + `]"
                                                        type="text" value="` + v['jumlah_rujuk'] + `">
                                                    <div class="input-group-append"><span class="input-group-text"
                                                            id="basic-addon2">Orang</span></div>
                                                </div>
                                            </td>

                                            <td>`;

                                if (k != 0) {
                                    list +=
                                        `<a href="#" class="btn addmore-pak"><i class="fas fa-plus"></i></a><a href="#" class="btn remove-pak"><i class="fas fa-trash"></i></a>`
                                } else {
                                    list +=
                                        `<a href="javascript:void(0);" class="btn addmore-pak"><i class="fas fa-plus"></i></a>`
                                }

                                list += `</td></tr>`;
                            });

                            table.find('tbody').html(list);

                            $.each(data, function(k, v) {
                                $('[name="icdx_pak[' + k + ']"]').val(v['icdx_id']).trigger('change');
                            });
                        }


                    }
                });
            }
        };

        function Entry_pak(tahun, monthInt) {
            var table = $("#pak_table");
            $("#input_bulan_1_2").val(monthInt);
            // console.log(tenaga_pak);

            var NewData = new FormData();
            NewData.append('tahun', tahun);
            NewData.append('bulan', monthInt);

            $.ajax({
                url: '{{ route('pkm.getdataPAK') }}',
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
                    var data = response.data;
                    // console.log(data.length);
                    var list = '';

                    if (data.length == 0) {
                        list += `<tr style="vertical-align: middle;">
                                    <td>
                                        <select name="icdx_pak[]" class="form-select">
                                            <option value="" selected disabled>-- Pilih Diagnosa --</option>
                                            <?php
                                            foreach ($icdx as $data) {
                                                echo '<option value="' . $data['id'] . '">' . $data['dx_okupasi'] . '(' . $data['kode_icdx'] . ')</option>';
                                            }
                                            ?>
                                        </select>
                                    </td>`;
                        if (tenaga_pak != 1) {
                            list += `<td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_total_pak[]"
                                                type="number" placeholder="0" value="" readonly>
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_terduga_total_pak[]"
                                                type="number" placeholder="0" value="">
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_rujuk_total_pak[]"
                                                type="number" placeholder="0" value="" readonly>
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </td>

                                    <td>`;
                        } else {
                            list += `<td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_total_pak[]"
                                                type="number" placeholder="0" value="">
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_terduga_total_pak[]"
                                                type="number" placeholder="0" value="">
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input class="form-control text-center" name="jumlah_rujuk_total_pak[]"
                                                type="number" placeholder="0" value="">
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </td>

                                    <td>`;
                        }

                        list += `<a href="javascript:void(0);" class="btn addmore-pak"><i class="fas fa-plus"></i></a>
                                </td>
                            </tr>`;


                        table.find('tbody').html(list);
                    } else {

                        $.each(data, function(k, v) {

                            var icdx_id = v['icdx_id'];
                            // console.log(icdx_id);
                            list += `<tr style="vertical-align: middle;">
                                            <td>
                                                <select name="icdx_pak[` + k + `]" class="form-select">
                                                    <option value="" selected disabled>-- Pilih Diagnosa --</option>
                                                    <?php
                                                    foreach ($icdx as $data) {
                                                        echo '<option value="' . $data['id'] . '">' . $data['dx_okupasi'] . '(' . $data['kode_icdx'] . ')</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </td>`;
                            if (tenaga_pak != 1) {
                                list += `<td>
                                                <div class="input-group">
                                                    <input class="form-control text-center" name="jumlah_total_pak[` +
                                    k + `]"
                                                        type="number" placeholder="0" value="` + v['jumlah'] +
                                    `" readonly>
                                                    <div class="input-group-append"><span class="input-group-text"
                                                            id="basic-addon2">Orang</span></div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <input class="form-control text-center" name="jumlah_terduga_total_pak[` +
                                    k + `]"
                                                        type="number" placeholder="0" value="` + v['jumlah_terduga'] +
                                    `">
                                                    <div class="input-group-append"><span class="input-group-text"
                                                            id="basic-addon2">Orang</span></div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <input class="form-control text-center" name="jumlah_rujuk_total_pak[` +
                                    k + `]"
                                                        type="number" placeholder="0" value="` + v['jumlah_rujuk'] + `" readonly>
                                                    <div class="input-group-append"><span class="input-group-text"
                                                            id="basic-addon2">Orang</span></div>
                                                </div>
                                            </td>

                                            <td>`;
                            } else {
                                list += `<td>
                                                <div class="input-group">
                                                    <input class="form-control text-center" name="jumlah_total_pak[` +
                                    k + `]"
                                                        type="number" placeholder="0" value="` + v['jumlah'] +
                                    `" >
                                                    <div class="input-group-append"><span class="input-group-text"
                                                            id="basic-addon2">Orang</span></div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <input class="form-control text-center" name="jumlah_terduga_total_pak[` +
                                    k + `]"
                                                        type="number" placeholder="0" value="` + v['jumlah_terduga'] +
                                    `">
                                                    <div class="input-group-append"><span class="input-group-text"
                                                            id="basic-addon2">Orang</span></div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <input class="form-control text-center" name="jumlah_rujuk_total_pak[` +
                                    k + `]"
                                                        type="number" placeholder="0" value="` + v['jumlah_rujuk'] + `" >
                                                    <div class="input-group-append"><span class="input-group-text"
                                                            id="basic-addon2">Orang</span></div>
                                                </div>
                                            </td>

                                            <td>`;
                            }


                            if (k != 0) {
                                list +=
                                    `<a href="#" class="btn addmore-pak"><i class="fas fa-plus"></i></a><a href="#" class="btn remove-pak"><i class="fas fa-trash"></i></a>`
                            } else {
                                list +=
                                    `<a href="javascript:void(0);" class="btn addmore-pak"><i class="fas fa-plus"></i></a>`
                            }

                            list += `</td></tr>`;
                        });

                        table.find('tbody').html(list);

                        $.each(data, function(k, v) {
                            $('[name="icdx_pak[' + k + ']"]').val(v['icdx_id']).trigger('change');
                        });
                    }




                }
            });
        }
    </script>

    {{-- Pembentukan Pos UKK --}}
    <script>
        $('#btn_cari_3_2').on('click', function(e) {
            var monthInt = $('#input_bulan_3_2').val();
            Pos_ukk(monthInt);
        });

        $('#input_cari_3_2').keyup(function(e) {
            var monthInt = $('#input_bulan_3_2').val();
            Pos_ukk(monthInt);
        });

        $('#btn_batal_create').on('click', function(e) {
            var monthInt = $('#input_bulan_3_2').val();
            $("#create_ukkModal").modal("hide");
            Pos_ukk(monthInt);
        });

        $('#btn_create_ukk').on('click', function(e) {
            var tahun = new Date().getFullYear();
            $("#nama_ukk").val('');
            $("#id_ukk").val('');
            $("#alamat").val('');
            $("#jumlah_anggota").val('');
            $("#jumlah_kader").val('');

            $('[name="kecamatan_id"]').val('').trigger('change');
            $('[name="sektor_jenis_usaha"]').val('').trigger('change');
            $('[name="potensi_risiko"]').val('').trigger('change');
            $('[name="tanggal_pembentukan"]').val(tahun).trigger('change');
        });

        function conf(id_ukk, nama_ukk) {
            var cb = document.getElementById('cb_ukk_' + id_ukk);
            var monthInt = $('#input_bulan_3_2').val();
            var month = months[monthInt - 1];

            var confirmed = confirm("Simpan perubahaan data UKK, " + nama_ukk + " pada bulan " + month + " " + tahun + "?");

            if (confirmed) {
                if (cb.checked) {
                    cb.checked = true;
                    save_pembinaan_UKK(id_ukk, '1', monthInt);
                } else {
                    cb.checked = false;
                    save_pembinaan_UKK(id_ukk, '0', monthInt);
                }
            } else {
                if (cb.checked) {
                    cb.checked = false;
                } else {
                    cb.checked = true;
                }
            }
        };

        function del_ukk(id_ukk, nama_ukk) {
            var monthInt = $('#input_bulan_3_2').val();

            var confirmed = confirm("Hapus data UKK, " + nama_ukk + "?");
            var NewData = new FormData();
            NewData.append('id_ukk', id_ukk);

            if (confirmed) {
                $.ajax({
                    url: '{{ route('pkm.delete_UKK') }}',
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
                            Pos_ukk(monthInt);
                            Swal.close();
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
        };

        function edit_ukk(id_ukk) {
            $("#create_ukkModal").modal("show");
            $("#mdl_3_2").modal("hide");
            var NewData = new FormData();
            NewData.append('id_ukk', id_ukk);

            $.ajax({
                url: '{{ route('pkm.get_UKK_byid') }}',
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
                    var data = response.data;

                    $("#nama_ukk").val(data['nama_ukk']);
                    $("#id_ukk").val(data['id']);
                    $("#alamat").val(data['alamat']);
                    $("#jumlah_anggota").val(data['jumlah_anggota']);
                    $("#jumlah_kader").val(data['jumlah_kader']);

                    $('[name="kecamatan_id"]').val(data['kecamatan_id']).trigger('change');
                    $('[name="sektor_jenis_usaha"]').val(data['sektor_jenis_usaha']).trigger('change');
                    $('[name="potensi_risiko"]').val(data['potensi_risiko']).trigger('change');
                    $('[name="tanggal_pembentukan"]').val(data['tanggal_pembentukan']).trigger('change');

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            });
        };

        function saveUKK() {
            var form = $('#modalForm3_2');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            $.ajax({
                url: '{{ route('pkm.save_UKK') }}',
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
            })
        };

        function save_pembinaan_UKK(id_ukk, value, bulan) {

            var NewData = new FormData();
            NewData.append('id_ukk', id_ukk);
            NewData.append('bulan', bulan);
            NewData.append('tahun', tahun);
            NewData.append('value', value);

            $.ajax({
                url: '{{ route('pkm.save_Pembinaan_UKK') }}',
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
                        Pos_ukk(bulan);
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            });
        };

        function Pos_ukk(monthInt) {
            var month = months[monthInt - 1];

            $('#input_bulan_3_2').val(monthInt);
            $('#bulan_3_2').html('Bulan ' + month + ' ' + tahun);

            // $('#bulan_3_2').val(month);
            $("#mdl_3_2").modal("show");

            var table = $('#tbl_UKK').DataTable({
                ajax: {
                    url: "{{ route('pkm.get_UKK_PKM') }}",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        d.bulan = monthInt;
                        d.tahun = tahun;
                        var input_srch_ukk = $('#input_cari_3_2').val();

                        if (input_srch_ukk != "") {
                            d.search['value'] = input_srch_ukk;
                        }
                    }
                },
                serverSide: true,
                processing: true,
                destroy: true,
                aaSorting: [
                    [0, "asc"]
                ],
                columns: [{
                        data: 'nama_ukk',
                        name: 'nama_ukk'
                    },
                    {
                        data: 'kecamatan',
                        name: 'kecamatan'
                    },
                    {
                        data: 'jenis_usaha',
                        name: 'jenis_usaha'
                    },
                    {
                        data: 'jumlah_anggota',
                        name: 'jumlah_anggota'
                    },
                    {
                        data: 'jumlah_kader',
                        name: 'jumlah_kader'
                    },
                    {
                        data: 'potensi_risiko',
                        name: 'potensi_risiko'
                    },
                    {
                        data: 'pembinaan_act',
                        name: 'pembinaan_act'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });
        };
    </script>

    {{-- Pembinaan Perusahaan --}}
    <script>
        $('#btn_cari_4_2').on('click', function(e) {
            var monthInt = $('#input_bulan_4_2').val();
            Bina_kerja(monthInt);
        });

        $('#input_cari_4_2').keyup(function(e) {
            var monthInt = $('#input_bulan_4_2').val();
            Bina_kerja(monthInt);
        });

        $('#btn_batal_bina').on('click', function(e) {
            var monthInt = $('#input_bulan_4_2').val();
            $("#bina_kerja").modal("hide");
            Bina_kerja(monthInt);
        });

        $('#btn_create_perusahaan').on('click', function(e) {
            var tahun = new Date().getFullYear();
            $("#id_perusahaan").val('');
            $("#nama_perusahaan").val('');
            $("#alamat_perusahaan").val('');
            $("#jumlah_pekerja_perusahaan").val('');
            $("#jumlah_pekerja_perempuan_perusahaan").val('');
            $("#jumlah_bina_perusahaan").val('');
            $("#total_perusahaan").val('');
            $('#gp2sp_ya').attr("checked", false);


            $('[name="jenis_perusahaan"]').val('').trigger('change');
        });

        $('#btn_batal_create_perusahaan').on('click', function(e) {
            var monthInt = $('#input_bulan_4_2').val();
            $("#create_perusahaanModal").modal("hide");
            Bina_kerja(monthInt);
        });

        $('#btn_save_perusahaan').on('click', function(e) {
            var jmlpk = $('[name="jumlah_pekerja"]').val();
            var jmlpkper = $('[name="jumlah_pekerja_perempuan"]').val();
            if (Number(jmlpk) < Number(jmlpkper)) {
                e.preventDefault();
                $('#pekerjaperempuan').focus;
                document.getElementById("pekerjaperempuan").style.color = "#f4516c";
                $('.jmlpekper-error').show();
            } else {
                // $('[name="jumlah_pekerja_perempuan"]').parent(".input-group").parent().parent().style.removeProperty('color');
                document.getElementById("pekerjaperempuan").style.color = null;
                $('.jmlpekper-error').hide();
                savePerusahaan()
            }
        });

        function pembinaan(id) {
            $("#bina_kerja").modal("show");
            $("#mdl_4_2").modal("hide");
            var NewData = new FormData();
            NewData.append('tipe_id', id);
            NewData.append('tahun', tahun);
            $("#id_bina_kerja").val(id);

            $.ajax({
                url: '{{ route('pkm.get_bina_Kerja') }}',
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
                    var data = response.data;

                    if (data['pelaksanaan5r'] == 1) {
                        $('#pelaksanaan5r').attr("checked", true);
                    } else {
                        $('#pelaksanaan5r').attr("checked", false);
                    }
                    if (data['pengetahuan_kesehatan'] == 1) {
                        $('#pengetahuan_kesehatan').attr("checked", true);
                    } else {
                        $('#pengetahuan_kesehatan').attr("checked", false);
                    }
                    if (data['kespro'] == 1) {
                        $('#kespro').attr("checked", true);
                    } else {
                        $('#kespro').attr("checked", false);
                    }
                    if (data['ruang_asi'] == 1) {
                        $('#ruang_asi').attr("checked", true);
                    } else {
                        $('#ruang_asi').attr("checked", false);
                    }
                    if (data['perilaku_sehat'] == 1) {
                        $('#perilaku_sehat').attr("checked", true);
                    } else {
                        $('#perilaku_sehat').attr("checked", false);
                    }
                    if (data['gizi_pekerja'] == 1) {
                        $('#gizi_pekerja').attr("checked", true);
                    } else {
                        $('#gizi_pekerja').attr("checked", false);
                    }
                    if (data['k3'] == 1) {
                        $('#k3').attr("checked", true);
                    } else {
                        $('#k3').attr("checked", false);
                    }
                    if (data['identifikasi_bahaya'] == 1) {
                        $('#identifikasi_bahaya').attr("checked", true);
                    } else {
                        $('#identifikasi_bahaya').attr("checked", false);
                    }
                    if (data['penyediaan_apd'] == 1) {
                        $('#penyediaan_apd').attr("checked", true);
                    } else {
                        $('#penyediaan_apd').attr("checked", false);
                    }
                    if (data['periksa_berkala'] == 1) {
                        $('#periksa_berkala').attr("checked", true);
                    } else {
                        $('#periksa_berkala').attr("checked", false);
                    }
                    if (data['periksa_bugar'] == 1) {
                        $('#periksa_bugar').attr("checked", true);
                    } else {
                        $('#periksa_bugar').attr("checked", false);
                    }
                    if (data['dll'] == 1) {
                        $('#dll').attr("checked", true);
                    } else {
                        $('#dll').attr("checked", false);
                    }

                    // console.log(data['gp2sp']);

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            });
        }

        function del_perusahaan(id, nama) {
            var monthInt = $('#input_bulan_3_2').val();

            var confirmed = confirm("Hapus data Perusahaan, " + nama + "?");
            var NewData = new FormData();
            NewData.append('id_perusahaan', id);

            if (confirmed) {
                $.ajax({
                    url: '{{ route('pkm.delete_Perusahaan') }}',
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
                            Bina_kerja(monthInt);
                            Swal.close();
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
        };

        function edit_perusahaan(id) {
            $("#create_perusahaanModal").modal("show");
            $("#mdl_4_2").modal("hide");
            var NewData = new FormData();
            NewData.append('id', id);

            $.ajax({
                url: '{{ route('pkm.get_Perusahaan_byId') }}',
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
                    var data = response.data;

                    $("#nama_perusahaan").val(data['nama']);
                    $("#id_perusahaan").val(data['id']);
                    $("#alamat_perusahaan").val(data['alamat']);
                    $("#jumlah_pekerja_perusahaan").val(data['jumlah_pekerja']);
                    $("#jumlah_pekerja_perempuan_perusahaan").val(data['jumlah_pekerja_perempuan']);
                    $("#jumlah_bina_perusahaan").val(data['jumlah_bina']);
                    $("#total_perusahaan").val(data['total_perusahaan']);

                    $('[name="jenis_perusahaan"]').val(data['jenis']).trigger('change');

                    if (data['laksanakan_gp2sp'] == 1) {
                        $('#gp2sp_ya').attr("checked", true);
                    } else {
                        $('#gp2sp_ya').attr("checked", false);
                    }

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            });
        };

        function savePerusahaan() {
            var form = $('#modalForm4_2');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            $.ajax({
                url: '{{ route('pkm.save_Perusahaan') }}',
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
            })
        }

        function Save_Bina_kerja() {
            var bulan = $('#input_bulan_4_2').val();

            var form = $('#bina_kerja_form');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);
            NewData.append('bulan', bulan);
            NewData.append('tahun', tahun);

            $.ajax({
                url: '{{ route('pkm.save_bina_kerja') }}',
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
                        Bina_kerja(bulan);
                        Swal.close();
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function Bina_kerja(monthInt) {
            var month = months[monthInt - 1];

            $('#input_bulan_4_2').val(monthInt);
            $('#bulan_4_2').html('Bulan ' + month + ' ' + tahun);

            $("#mdl_4_2").modal("show");

            var table = $('#tbl_kerjas').DataTable({
                ajax: {
                    url: "{{ route('pkm.get_Perusahaan_PKM') }}",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        d.bulan = monthInt;
                        d.tahun = tahun;
                        var input_srch_ukk = $('#input_cari_4_2').val();

                        if (input_srch_ukk != "") {
                            d.search['value'] = input_srch_ukk;
                        }
                    }
                },
                serverSide: true,
                processing: true,
                destroy: true,
                aaSorting: [
                    [0, "asc"]
                ],
                columnDefs: [{
                    "targets": 4, // your case first column
                    "className": "text-center",
                }, ],
                columns: [{
                        "data": null,
                        "class": "align-top",
                        "orderable": false,
                        "searchable": false,
                        "render": function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    }, {
                        data: 'nama',
                        name: 'nama'
                    },
                    {
                        data: 'alamat',
                        name: 'alamat'
                    },
                    {
                        data: 'jenis',
                        name: 'jenis'
                    },
                    {
                        data: 'pembinaan_act',
                        name: 'pembinaan_act',
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });
        }
    </script>

    {{-- Kegiatan Peningkatan Aktifitas Fisik di Puskesmas --}}
    <script>
        $('#btn_batal_fisik_kesmas').on('click', function(e) {
            $("#mdl_5_2").modal("hide");
            // Fisik_kesmas(monthInt);
            window.location.reload();
        });

        function Save_FisikKesmas() {
            var form = $('#modalForm5_2');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);
            NewData.append('tahun', tahun);

            $.ajax({
                url: '{{ route('pkm.save_Fisik_kesmas') }}',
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
            })

        }

        function Fisik_kesmas(monthInt) {
            var month = months[monthInt - 1];

            $('#input_bulan_5_2').val(monthInt);
            $('#bulan_5_2').html('Bulan ' + month + ' ' + tahun);

            // $('#bulan_5_2').val(month);
            $("#mdl_5_2").modal("show");

            var NewData = new FormData();
            NewData.append('tahun', tahun);
            NewData.append('bulan', monthInt);

            // console.log('open');

            $.ajax({
                url: '{{ route('pkm.get_Fisik_kesmas') }}',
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
                    var data = response.data;

                    if (response.msg == 'Data Tersedia') {
                        $('[name="bugar_kurang_sekali"]').val(data['bugar_kurang_sekali']);
                        $('[name="bugar_kurang"]').val(data['bugar_kurang']);
                        $('[name="bugar_cukup"]').val(data['bugar_cukup']);
                        $('[name="bugar_baik"]').val(data['bugar_baik']);
                        $('[name="bugar_sangat_baik"]').val(data['bugar_sangat_baik']);
                        $('[name="bugar_jumlah_peserta"]').val(data['bugar_total']);

                        $('[name="peregangan_type"]').val(data['peregangan_type']).trigger('change');
                        $('[name="senam_type"]').val(data['senam_type']).trigger('change');
                    } else {
                        $('[name="bugar_kurang_sekali"]').val('');
                        $('[name="bugar_kurang"]').val('');
                        $('[name="bugar_cukup"]').val('');
                        $('[name="bugar_baik"]').val('');
                        $('[name="bugar_sangat_baik"]').val('');
                        $('[name="bugar_jumlah_peserta"]').val('');

                        $('[name="peregangan_type"]').val('').trigger('change');
                        $('[name="senam_type"]').val('').trigger('change');
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }
    </script>

    {{-- Kebugaran Jasmani --}}
    <script>
        $(document).ready(function() {
            $("#sekolah_bugar_sangat_kurang, #sekolah_bugar_kurang, #sekolah_bugar_cukup, #sekolah_bugar_baik, #sekolah_bugar_sangat_baik")
                .change(function() {
                    if ($(this).val() == '') {
                        $(this).val(0)
                    }
                    var sekolah_total_siswa = $("#sekolah_total_siswa").val();
                    var bugar_sangat_kurang = $("#sekolah_bugar_sangat_kurang").val();
                    var bugar_kurang = $("#sekolah_bugar_kurang").val();
                    var bugar_cukup = $("#sekolah_bugar_cukup").val();
                    var bugar_baik = $("#sekolah_bugar_baik").val();
                    var bugar_sangat_baik = $("#sekolah_bugar_sangat_baik").val();
                    var total_value = Number(bugar_sangat_kurang) + Number(bugar_kurang) + Number(bugar_cukup) +
                        Number(bugar_baik) + Number(bugar_sangat_baik)
                    $('#sekolah_bugar_total').val(total_value)
                });

            $("#smp_bugar_sangat_kurang, #smp_bugar_kurang, #smp_bugar_cukup, #smp_bugar_baik, #smp_bugar_sangat_baik")
                .change(function() {
                    if ($(this).val() == '') {
                        $(this).val(0)
                    }
                    var smp_bugar_sangat_kurang = $("#smp_bugar_sangat_kurang").val();
                    var smp_bugar_kurang = $("#smp_bugar_kurang").val();
                    var smp_bugar_cukup = $("#smp_bugar_cukup").val();
                    var smp_bugar_baik = $("#smp_bugar_baik").val();
                    var smp_bugar_sangat_baik = $("#smp_bugar_sangat_baik").val();
                    var smp_total_value = Number(smp_bugar_sangat_kurang) + Number(smp_bugar_kurang) + Number(
                        smp_bugar_cukup) + Number(smp_bugar_baik) + Number(smp_bugar_sangat_baik)
                    $('#smp_bugar_total').val(smp_total_value)
                });

            $("#sma_bugar_sangat_kurang, #sma_bugar_kurang, #sma_bugar_cukup, #sma_bugar_baik, #sma_bugar_sangat_baik")
                .change(function() {
                    if ($(this).val() == '') {
                        $(this).val(0)
                    }
                    var sma_bugar_sangat_kurang = $("#sma_bugar_sangat_kurang").val();
                    var sma_bugar_kurang = $("#sma_bugar_kurang").val();
                    var sma_bugar_cukup = $("#sma_bugar_cukup").val();
                    var sma_bugar_baik = $("#sma_bugar_baik").val();
                    var sma_bugar_sangat_baik = $("#sma_bugar_sangat_baik").val();
                    var sma_total_value = Number(sma_bugar_sangat_kurang) + Number(sma_bugar_kurang) + Number(
                        sma_bugar_cukup) + Number(sma_bugar_baik) + Number(sma_bugar_sangat_baik)
                    $('#sma_bugar_total').val(sma_total_value)
                });

            $("#kelompok_bugar_sangat_kurang, #kelompok_bugar_kurang, #kelompok_bugar_cukup, #kelompok_bugar_baik, #kelompok_bugar_sangat_baik")
                .change(function() {
                    if ($(this).val() == '') {
                        $(this).val(0)
                    }
                    var kelompok_bugar_sangat_kurang = $("#kelompok_bugar_sangat_kurang").val();
                    var kelompok_bugar_kurang = $("#kelompok_bugar_kurang").val();
                    var kelompok_bugar_cukup = $("#kelompok_bugar_cukup").val();
                    var kelompok_bugar_baik = $("#kelompok_bugar_baik").val();
                    var kelompok_bugar_sangat_baik = $("#kelompok_bugar_sangat_baik").val();
                    var kelompok_total_value = Number(kelompok_bugar_sangat_kurang) + Number(
                        kelompok_bugar_kurang) + Number(
                        kelompok_bugar_cukup) + Number(kelompok_bugar_baik) + Number(
                        kelompok_bugar_sangat_baik)
                    $('#kelompok_bugar_total').val(kelompok_total_value)
                });

            $("#bugar_pegawai_sangat_kurang, #bugar_pegawai_sangat_baik, #bugar_pegawai_baik, #bugar_pegawai_cukup, #bugar_pegawai_kurang")
                .change(function() {
                    if ($(this).val() == '') {
                        $(this).val(0)
                    }
                    var bugar_sangat_kurang = $("#bugar_pegawai_sangat_kurang").val();
                    var bugar_kurang = $("#bugar_pegawai_kurang").val();
                    var bugar_cukup = $("#bugar_pegawai_cukup").val();
                    var bugar_baik = $("#bugar_pegawai_baik").val();
                    var bugar_sangat_baik = $("#bugar_pegawai_sangat_baik").val();
                    var total_value = Number(bugar_sangat_kurang) + Number(bugar_kurang) + Number(bugar_cukup) +
                        Number(bugar_baik) + Number(bugar_sangat_baik)
                    $('#bugar_pegawai_total').val(total_value)
                    $('[name="total_pegawai"]').val(total_value)


                });

            $("#bugar_haji_sangat_kurang, #bugar_haji_sangat_baik, #bugar_haji_baik, #bugar_haji_cukup, #bugar_haji_kurang")
                .change(function() {
                    if ($(this).val() == '') {
                        $(this).val(0)
                    }
                    var bugar_sangat_kurang = $("#bugar_haji_sangat_kurang").val();
                    var bugar_kurang = $("#bugar_haji_kurang").val();
                    var bugar_cukup = $("#bugar_haji_cukup").val();
                    var bugar_baik = $("#bugar_haji_baik").val();
                    var bugar_sangat_baik = $("#bugar_haji_sangat_baik").val();
                    var total_value = Number(bugar_sangat_kurang) + Number(bugar_kurang) + Number(bugar_cukup) +
                        Number(bugar_baik) + Number(bugar_sangat_baik)
                    $('#bugar_haji_total').val(total_value)
                });
        })

        $('#btn_batal_kebjas').on('click', function(e) {
            $("#mdl_6_2").modal("hide");
            // Fisik_kesmas(monthInt);
            window.location.reload();
        });

        $('#btn_batal_create_Asn').on('click', function(e) {
            $("#mdl_6_2").modal("show");
            $("#modalAsn").modal("hide");
            get_Kebjas_pekerja();
        });

        $('#btn_batal_create_haji').on('click', function(e) {
            $("#mdl_6_2").modal("show");
            get_Kebjas_haji();
        });

        $('#btn_create_ASN').on('click', function(e) {
            $('[name="lokasi_kegiatan"]').val('').trigger('change');
            $('[name="id_kebjas_asn"]').val('');
            $('[name="jenis_instansi"]').val('');
            $('[name="jumlah_ukur"]').val('');
            $('[name="total_pegawai"]').val('');
            $('[name="ukur_satu_kali"]').val('');
            $('[name="ukur_dua_kali"]').val('');
            $('[name="bugar_pegawai_sangat_kurang"]').val('');
            $('[name="bugar_pegawai_kurang"]').val('');
            $('[name="bugar_pegawai_cukup"]').val('');
            $('[name="bugar_pegawai_baik"]').val('');
            $('[name="bugar_pegawai_sangat_baik"]').val('');
            $('[name="bugar_pegawai_total"]').val('');
        });

        $('#btn_create_haji').on('click', function(e) {
            $('[name="id_kebjas_haji"]').val('');

            $('[name="alamat"]').val('');
            $('[name="jumlah_calon_haji"]').val('');
            $('[name="jumlah_ukur_calon_haji"]').val('');
            $('[name="ukur_satu_kali"]').val('');
            $('[name="ukur_dua_kali"]').val('');
            $('[name="bugar_haji_sangat_kurang"]').val('');
            $('[name="bugar_haji_kurang"]').val('');
            $('[name="bugar_haji_cukup"]').val('');
            $('[name="bugar_haji_baik"]').val('');
            $('[name="bugar_haji_sangat_baik"]').val('');
            $('[name="bugar_haji_total"]').val('');
        });

        function get_Kebjas_AnakSekolah() {
            var bulan = $('#input_bulan_6_2').val();

            var NewData = new FormData();
            NewData.append('tahun', tahun);
            NewData.append('bulan', bulan);

            $.ajax({
                url: '{{ route('pkm.get_kebjas_Sekolah') }}',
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
                    var data = response.data;

                    if (response.msg == 'Data Tersedia') {
                        $('[name="sekolah_jumlah"]').val(data['sekolah_jumlah']);
                        $('[name="sekolah_total_siswa"]').val(data['sekolah_total_siswa']);
                        $('[name="sekolah_bugar_sangat_kurang"]').val(data['sekolah_bugar_sangat_kurang']);
                        $('[name="sekolah_bugar_kurang"]').val(data['sekolah_bugar_kurang']);
                        $('[name="sekolah_bugar_cukup"]').val(data['sekolah_bugar_cukup']);
                        $('[name="sekolah_bugar_baik"]').val(data['sekolah_bugar_baik']);
                        $('[name="sekolah_bugar_sangat_baik"]').val(data['sekolah_bugar_sangat_baik']);
                        $('[name="sekolah_bugar_total"]').val(data['sekolah_bugar_total']);

                        $('[name="smp_jumlah"]').val(data['smp_jumlah']);
                        $('[name="smp_total_siswa"]').val(data['smp_total_siswa']);
                        $('[name="smp_bugar_sangat_kurang"]').val(data['smp_bugar_sangat_kurang']);
                        $('[name="smp_bugar_kurang"]').val(data['smp_bugar_kurang']);
                        $('[name="smp_bugar_cukup"]').val(data['smp_bugar_cukup']);
                        $('[name="smp_bugar_baik"]').val(data['smp_bugar_baik']);
                        $('[name="smp_bugar_sangat_baik"]').val(data['smp_bugar_sangat_baik']);
                        $('[name="smp_bugar_total"]').val(data['smp_bugar_total']);

                        $('[name="sma_jumlah"]').val(data['sma_jumlah']);
                        $('[name="sma_total_siswa"]').val(data['sma_total_siswa']);
                        $('[name="sma_bugar_sangat_kurang"]').val(data['sma_bugar_sangat_kurang']);
                        $('[name="sma_bugar_kurang"]').val(data['sma_bugar_kurang']);
                        $('[name="sma_bugar_cukup"]').val(data['sma_bugar_cukup']);
                        $('[name="sma_bugar_baik"]').val(data['sma_bugar_baik']);
                        $('[name="sma_bugar_sangat_baik"]').val(data['sma_bugar_sangat_baik']);
                        $('[name="sma_bugar_total"]').val(data['sma_bugar_total']);

                    } else {
                        $('[name="sekolah_jumlah"]').val('');
                        $('[name="sekolah_total_siswa"]').val('');
                        $('[name="sekolah_bugar_sangat_kurang"]').val('');
                        $('[name="sekolah_bugar_kurang"]').val('');
                        $('[name="sekolah_bugar_cukup"]').val('');
                        $('[name="sekolah_bugar_baik"]').val('');
                        $('[name="sekolah_bugar_sangat_baik"]').val('');
                        $('[name="sekolah_bugar_total"]').val('');

                        $('[name="smp_jumlah"]').val('');
                        $('[name="smp_total_siswa"]').val('');
                        $('[name="smp_bugar_sangat_kurang"]').val('');
                        $('[name="smp_bugar_kurang"]').val('');
                        $('[name="smp_bugar_cukup"]').val('');
                        $('[name="smp_bugar_baik"]').val('');
                        $('[name="smp_bugar_sangat_baik"]').val('');
                        $('[name="smp_bugar_total"]').val('');

                        $('[name="sma_jumlah"]').val('');
                        $('[name="sma_total_siswa"]').val('');
                        $('[name="sma_bugar_sangat_kurang"]').val('');
                        $('[name="sma_bugar_kurang"]').val('');
                        $('[name="sma_bugar_cukup"]').val('');
                        $('[name="sma_bugar_baik"]').val('');
                        $('[name="sma_bugar_sangat_baik"]').val('');
                        $('[name="sma_bugar_total"]').val('');
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function save_AnakSekolah() {
            var bulan = $('#input_bulan_6_2').val();

            var form = $('#frm_kebjas_sekolah');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);
            NewData.append('bulan', bulan);
            NewData.append('tahun', tahun);

            $.ajax({
                url: '{{ route('pkm.save_kebjas_Sekolah') }}',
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
                        get_Kebjas_AnakSekolah();
                        Swal.close();
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function get_Kelompok_Bugar() {
            var bulan = $('#input_bulan_6_2').val();

            var NewData = new FormData();
            NewData.append('tahun', tahun);
            NewData.append('bulan', bulan);

            $.ajax({
                url: '{{ route('pkm.get_kelompok_bugar') }}',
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
                    var data = response.data;

                    if (response.msg == 'Data Tersedia') {

                        $('[name="kelompok_jumlah"]').val(data['kelompok_jumlah']);
                        $('[name="kelompok_total"]').val(data['kelompok_total']);
                        $('[name="kelompok_bugar_sangat_kurang"]').val(data['kelompok_bugar_sangat_kurang']);
                        $('[name="kelompok_bugar_kurang"]').val(data['kelompok_bugar_kurang']);
                        $('[name="kelompok_bugar_cukup"]').val(data['kelompok_bugar_cukup']);
                        $('[name="kelompok_bugar_baik"]').val(data['kelompok_bugar_baik']);
                        $('[name="kelompok_bugar_sangat_baik"]').val(data['kelompok_bugar_sangat_baik']);
                        $('[name="kelompok_bugar_total"]').val(data['kelompok_bugar_total']);

                    } else {
                        $('[name="kelompok_jumlah"]').val('');
                        $('[name="kelompok_total"]').val('');
                        $('[name="kelompok_bugar_sangat_kurang"]').val('');
                        $('[name="kelompok_bugar_kurang"]').val('');
                        $('[name="kelompok_bugar_cukup"]').val('');
                        $('[name="kelompok_bugar_baik"]').val('');
                        $('[name="kelompok_bugar_sangat_baik"]').val('');
                        $('[name="kelompok_bugar_total"]').val('');
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function save_Kelompok_bugar() {
            var bulan = $('#input_bulan_6_2').val();

            var form = $('#frm_kelompok_bugar');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);
            NewData.append('bulan', bulan);
            NewData.append('tahun', tahun);

            $.ajax({
                url: '{{ route('pkm.save_kelompok_bugar') }}',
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
                        get_Kebjas_AnakSekolah();
                        Swal.close();
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function get_Kebjas_lansia() {
            var bulan = $('#input_bulan_6_2').val();

            var NewData = new FormData();
            NewData.append('tahun', tahun);
            NewData.append('bulan', bulan);

            $.ajax({
                url: '{{ route('pkm.get_kebjas_Lansia') }}',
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
                    var data = response.data;

                    if (response.msg == 'Data Tersedia') {
                        $('[name="senam_lansia_kelompok"]').val(data['senam_lansia_kelompok']);
                        $('[name="senam_lansia_total"]').val(data['senam_lansia_total']);

                    } else {
                        $('[name="senam_lansia_kelompok"]').val('');
                        $('[name="senam_lansia_total"]').val('');
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function save_Lansia() {
            var bulan = $('#input_bulan_6_2').val();

            var form = $('#frm_kebjas_lansia');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);
            NewData.append('bulan', bulan);
            NewData.append('tahun', tahun);

            $.ajax({
                url: '{{ route('pkm.save_kebjas_Lansia') }}',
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
                        get_Kebjas_lansia();
                        Swal.close();
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function get_Kebjas_pekerja() {
            var bulan = $('#input_bulan_6_2').val();

            var table = $('#tbl_asn').DataTable({
                ajax: {
                    url: "{{ route('pkm.get_kebjas_Asn') }}",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        d.bulan = bulan;
                        d.tahun = tahun;
                    }
                },
                serverSide: true,
                processing: true,
                destroy: true,
                aaSorting: [
                    [0, "asc"]
                ],
                columns: [{
                        "data": null,
                        "class": "align-top",
                        "orderable": false,
                        "searchable": false,
                        "render": function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'jenis_instansi',
                        name: 'jenis_instansi'
                    },
                    {
                        data: 'lokasi_kegiatan',
                        name: 'lokasi_kegiatan'
                    },
                    {
                        data: 'jumlah_ukur',
                        name: 'jumlah_ukur'
                    },
                    {
                        data: 'total_pegawai',
                        name: 'total_pegawai'
                    },
                    // {
                    //     data: 'ukur_satu_kali',
                    //     name: 'ukur_satu_kali'
                    // },
                    // {
                    //     data: 'ukur_dua_kali',
                    //     name: 'ukur_dua_kali'
                    // },
                    {
                        data: 'bugar_pegawai_sangat_kurang',
                        name: 'bugar_pegawai_sangat_kurang'
                    },
                    {
                        data: 'bugar_pegawai_kurang',
                        name: 'bugar_pegawai_kurang'
                    },
                    {
                        data: 'bugar_pegawai_cukup',
                        name: 'bugar_pegawai_cukup'
                    },
                    {
                        data: 'bugar_pegawai_baik',
                        name: 'bugar_pegawai_baik'
                    },
                    {
                        data: 'bugar_pegawai_sangat_baik',
                        name: 'bugar_pegawai_sangat_baik'
                    },
                    {
                        data: 'bugar_pegawai_total',
                        name: 'bugar_pegawai_total'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });
        }

        function edit_Kebjas_pekerja(id) {
            $("#modalAsn").modal("show");
            $("#mdl_6_2").modal("hide");
            var NewData = new FormData();
            NewData.append('id', id);

            $.ajax({
                url: '{{ route('pkm.get_kebjas_ASN_id') }}',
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
                    var data = response.data;
                    $('[name="id_kebjas_asn"]').val(data['id']);

                    $('[name="lokasi_kegiatan"]').val(data['lokasi_kegiatan']).trigger('change');
                    $('[name="jenis_instansi"]').val(data['jenis_instansi']);
                    $('[name="jumlah_ukur"]').val(data['jumlah_ukur']);
                    $('[name="total_pegawai"]').val(data['total_pegawai']);
                    $('[name="ukur_satu_kali"]').val(data['ukur_satu_kali']);
                    $('[name="ukur_dua_kali"]').val(data['ukur_dua_kali']);
                    $('[name="bugar_pegawai_sangat_kurang"]').val(data['bugar_pegawai_sangat_kurang']);
                    $('[name="bugar_pegawai_kurang"]').val(data['bugar_pegawai_kurang']);
                    $('[name="bugar_pegawai_cukup"]').val(data['bugar_pegawai_cukup']);
                    $('[name="bugar_pegawai_baik"]').val(data['bugar_pegawai_baik']);
                    $('[name="bugar_pegawai_sangat_baik"]').val(data['bugar_pegawai_sangat_baik']);
                    $('[name="bugar_pegawai_total"]').val(data['bugar_pegawai_total']);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            });
        }

        function save_Kebjas_pekerja() {
            var bulan = $('#input_bulan_6_2').val();

            var form = $('#frmcreateASN');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);
            NewData.append('bulan', bulan);
            NewData.append('tahun', tahun);

            $.ajax({
                url: '{{ route('pkm.save_kebjas_ASN') }}',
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
                        $("#mdl_6_2").modal("show");
                        $("#modalAsn").modal("hide");

                        get_Kebjas_pekerja();
                        Swal.close();
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function del_Kebjas_pekerja(id, nama) {
            var confirmed = confirm("Apakah yakin akan menghapus data ASN, " + nama + "?");
            var NewData = new FormData();
            NewData.append('id_kebjas_asn', id);

            if (confirmed) {
                $.ajax({
                    url: '{{ route('pkm.del_kebjas_ASN') }}',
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
                            get_Kebjas_pekerja();
                            Swal.close();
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
        }

        function get_Kebjas_haji() {
            var bulan = $('#input_bulan_6_2').val();

            var table = $('#tbl_haji').DataTable({
                ajax: {
                    url: "{{ route('pkm.get_kebjas_Haji') }}",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        d.bulan = bulan;
                        d.tahun = tahun;
                    }
                },
                serverSide: true,
                processing: true,
                destroy: true,
                aaSorting: [
                    [0, "asc"]
                ],
                columns: [{
                        "data": null,
                        "class": "align-top",
                        "orderable": false,
                        "searchable": false,
                        "render": function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'lokasi_kegiatan',
                        name: 'lokasi_kegiatan'
                    },
                    {
                        data: 'jumlah_calon_haji',
                        name: 'jumlah_calon_haji'
                    },
                    {
                        data: 'jumlah_ukur_calon_haji',
                        name: 'jumlah_ukur_calon_haji'
                    },
                    // {
                    //     data: 'ukur_satu_kali',
                    //     name: 'ukur_satu_kali'
                    // },
                    // {
                    //     data: 'ukur_dua_kali',
                    //     name: 'ukur_dua_kali'
                    // },
                    {
                        data: 'bugar_haji_sangat_kurang',
                        name: 'bugar_haji_sangat_kurang'
                    },
                    {
                        data: 'bugar_haji_kurang',
                        name: 'bugar_haji_kurang'
                    },
                    {
                        data: 'bugar_haji_cukup',
                        name: 'bugar_haji_cukup'
                    },
                    {
                        data: 'bugar_haji_baik',
                        name: 'bugar_haji_baik'
                    },
                    {
                        data: 'bugar_haji_sangat_baik',
                        name: 'bugar_haji_sangat_baik'
                    },
                    {
                        data: 'bugar_haji_total',
                        name: 'bugar_haji_total'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });
        }

        function edit_Kebjas_haji(id) {
            $("#modalHaji").modal("show");
            $("#mdl_6_2").modal("hide");
            var NewData = new FormData();
            NewData.append('id', id);

            $.ajax({
                url: '{{ route('pkm.get_kebjas_Haji_id') }}',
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
                    var data = response.data;
                    $('[name="id_kebjas_haji"]').val(data['id']);

                    // $('[name="lokasi_kegiatan"]').val(data['lokasi_kegiatan']).trigger('change');
                    $('[name="alamat"]').val(data['lokasi_kegiatan']);
                    $('[name="jumlah_calon_haji"]').val(data['jumlah_calon_haji']);
                    $('[name="jumlah_ukur_calon_haji"]').val(data['jumlah_ukur_calon_haji']);
                    $('[name="ukur_satu_kali"]').val(data['ukur_satu_kali']);
                    $('[name="ukur_dua_kali"]').val(data['ukur_dua_kali']);
                    $('[name="bugar_haji_sangat_kurang"]').val(data['bugar_haji_sangat_kurang']);
                    $('[name="bugar_haji_kurang"]').val(data['bugar_haji_kurang']);
                    $('[name="bugar_haji_cukup"]').val(data['bugar_haji_cukup']);
                    $('[name="bugar_haji_baik"]').val(data['bugar_haji_baik']);
                    $('[name="bugar_haji_sangat_baik"]').val(data['bugar_haji_sangat_baik']);
                    $('[name="bugar_haji_total"]').val(data['bugar_haji_total']);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            });
        }

        function save_Kebjas_haji() {
            var bulan = $('#input_bulan_6_2').val();

            var form = $('#frmcreateHaji');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);
            NewData.append('bulan', bulan);
            NewData.append('tahun', tahun);

            $.ajax({
                url: '{{ route('pkm.save_kebjas_Haji') }}',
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
                        $("#mdl_6_2").modal("show");
                        $("#modalHaji").modal("hide");

                        get_Kebjas_haji();
                        Swal.close();
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function del_Kebjas_haji(id, nama) {
            var confirmed = confirm("Apakah yakin akan menghapus data Haji, " + nama + "?");
            var NewData = new FormData();
            NewData.append('id_kebjas_haji', id);

            if (confirmed) {
                $.ajax({
                    url: '{{ route('pkm.del_kebjas_Haji') }}',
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
                            get_Kebjas_haji();
                            Swal.close();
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
        }
    </script>

    {{-- Pembinaan Kelompok Olahraga --}}
    <script>
        $('#btn_batal_kelga').on('click', function(e) {
            $("#mdl_7_2").modal("hide");
            // Fisik_kesmas(monthInt);
            window.location.reload();
        });

        $('#btn_create_kelmas').on('click', function(e) {
            $('[name="id_kelga_kelmas"]').val('');

            $('[name="jumlah_kelompok_bina"]').val('');
            $('[name="jenis_kelompok_bina"]').val('');
            $('[name="total_kelompok"]').val('');
            $('[name="total_anggota"]').val('');
        });

        $('#btn_batal_create_kelmas').on('click', function(e) {
            $("#mdl_7_2").modal("show");
            get_Kelga_masyarakat();
        });

        function get_Kelga_bumil() {
            var bulan = $('#input_bulan_7_2').val();

            var NewData = new FormData();
            NewData.append('tahun', tahun);
            NewData.append('bulan', bulan);

            $.ajax({
                url: '{{ route('pkm.get_kelga_Bumil') }}',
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
                    var data = response.data;

                    if (response.msg == 'Data Tersedia') {
                        $('[name="senam_hamil_kelompok"]').val(data['senam_hamil_kelompok']);
                        $('[name="senam_hamil_total"]').val(data['senam_hamil_total']);

                    } else {
                        $('[name="senam_hamil_kelompok"]').val('');
                        $('[name="senam_hamil_total"]').val('');
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function save_Bumil() {
            var bulan = $('#input_bulan_7_2').val();

            var form = $('#frm_kelga_bumil');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);
            NewData.append('bulan', bulan);
            NewData.append('tahun', tahun);

            $.ajax({
                url: '{{ route('pkm.save_kelga_bumil') }}',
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
                        get_Kebjas_lansia();
                        Swal.close();
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function get_Kelga_lansia() {
            var bulan = $('#input_bulan_7_2').val();

            var NewData = new FormData();
            NewData.append('tahun', tahun);
            NewData.append('bulan', bulan);

            $.ajax({
                url: '{{ route('pkm.get_kebjas_Lansia') }}',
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
                    var data = response.data;

                    if (response.msg == 'Data Tersedia') {
                        $('[name="senam_lansia_kelompok"]').val(data['senam_lansia_kelompok']);
                        $('[name="senam_lansia_total"]').val(data['senam_lansia_total']);

                    } else {
                        $('[name="senam_lansia_kelompok"]').val('');
                        $('[name="senam_lansia_total"]').val('');
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function save_Kelga_lansia() {
            var bulan = $('#input_bulan_7_2').val();

            var form = $('#frm_kelga_lansia');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);
            NewData.append('bulan', bulan);
            NewData.append('tahun', tahun);

            $.ajax({
                url: '{{ route('pkm.save_kebjas_Lansia') }}',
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
                        get_Kelga_lansia();
                        Swal.close();
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function get_Kelga_masyarakat() {
            var bulan = $('#input_bulan_7_2').val();

            var table = $('#tbl_kelmas').DataTable({
                ajax: {
                    url: "{{ route('pkm.get_kelga_Masyarakat') }}",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        d.bulan = bulan;
                        d.tahun = tahun;
                    }
                },
                serverSide: true,
                processing: true,
                destroy: true,
                aaSorting: [
                    [0, "asc"]
                ],
                columns: [{
                        "data": null,
                        "class": "align-top",
                        "orderable": false,
                        "searchable": false,
                        "render": function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'jumlah_kelompok_bina',
                        name: 'jumlah_kelompok_bina'
                    },
                    {
                        data: 'jenis',
                        name: 'jenis'
                    },
                    {
                        data: 'total_kelompok',
                        name: 'total_kelompok'
                    },
                    {
                        data: 'total_anggota',
                        name: 'total_anggota'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });
        }

        function edit_Kelga_masyarakat(id) {
            $("#modalMasyarakat").modal("show");
            $("#mdl_7_2").modal("hide");
            var NewData = new FormData();
            NewData.append('id', id);

            $.ajax({
                url: '{{ route('pkm.get_kelga_Masyarakat_id') }}',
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
                    var data = response.data;
                    $('[name="id_kelga_kelmas"]').val(data['id']);

                    $('[name="jumlah_kelompok_bina"]').val(data['jumlah_kelompok_bina']);
                    $('[name="jenis_kelompok_bina"]').val(data['jenis']);
                    $('[name="total_kelompok"]').val(data['total_kelompok']);
                    $('[name="total_anggota"]').val(data['total_anggota']);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            });
        }

        function save_Kelga_masyarakat() {
            var bulan = $('#input_bulan_7_2').val();

            var form = $('#frmcreateKelmas');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);
            NewData.append('bulan', bulan);
            NewData.append('tahun', tahun);

            $.ajax({
                url: '{{ route('pkm.save_kelga_Masyarakat') }}',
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
                        $("#mdl_7_2").modal("show");
                        $("#modalMasyarakat").modal("hide");

                        get_Kelga_masyarakat();
                        Swal.close();
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function del_Kelga_masyarakat(id, nama) {
            var confirmed = confirm("Apakah yakin akan menghapus data Masyarakat ?");
            var NewData = new FormData();
            NewData.append('id', id);

            if (confirmed) {
                $.ajax({
                    url: '{{ route('pkm.del_kelga_Masyarakat') }}',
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
                            get_Kelga_masyarakat();
                            Swal.close();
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
        }
    </script>

    {{-- Pelayanan Kesehatan Olahraga --}}
    <script>
        $('#btn_batal_pel_kesorga').on('click', function(e) {
            $("#mdl_8_2").modal("hide");
            // Fisik_kesmas(monthInt);
            window.location.reload();
        });

        function pel_Kesorga(monthInt) {
            var month = months[monthInt - 1];

            $('#input_bulan_8_2').val(monthInt);
            $('#bulan_8_2').html('Bulan ' + month + ' ' + tahun);

            // $('#bulan_3_2').val(month);
            $("#mdl_8_2").modal("show");

            var NewData = new FormData();
            NewData.append('tahun', tahun);
            NewData.append('bulan', monthInt);

            $.ajax({
                url: '{{ route('pkm.get_Pel_Kesorga') }}',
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
                    var data = response.data;

                    if (response.msg == 'Data Tersedia') {
                        $('[name="cidera_olahraga"]').val(data['cidera_olahraga']);
                        $('[name="edukasi_bbtt"]').val(data['edukasi_bbtt']);

                    } else {
                        $('[name="cidera_olahraga"]').val('');
                        $('[name="edukasi_bbtt"]').val('');
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function save_Pel_Kesorga() {
            var form = $('#modalForm8_2');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);
            NewData.append('tahun', tahun);

            $.ajax({
                url: '{{ route('pkm.save_Pel_Kesorga') }}',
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
            })
        }
    </script>

    {{-- save indikator --}}
    <script>
        function indikator_Save(id) {
            var url = '';

            // id = 1_2
            // 1 = kolom indikator ke 1/n, ex: variabel_1
            // 2 = periode tahunan/bulanan. 1=tahun, 2=bulan

            var spId = id.split("_");
            if (spId[1] == 1) {
                // entry Tahunan
                url = '{{ route('pkm.save_Tahunan') }}';
            } else if (spId[1] == 2) {
                // entry Bulanan
                url = '{{ route('pkm.save_Bulanan') }}';
            }

            var form = $('#modalForm' + id);
            var data = form.serializeArray();
            // console.log(data);
            // console.log(url_penilaian);
            var formHtml = form[0];
            var NewData = new FormData(formHtml);
            NewData.append('tahun', tahun);

            // console.log(NewData);
            // console.log(formHtml);

            $.ajax({
                url: url,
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
            })
        };

        function save_bulanan() {


            var form = $('#modalBulanan');
            var data = form.serializeArray();
            // console.log(data);
            // console.log(url_penilaian);
            var formHtml = form[0];
            var NewData = new FormData(formHtml);
            NewData.append('tahun', tahun);

            var data_ind = data[2] ? data[2]['value'] : '0';
            var indikator = data[0]['value'];
            var bulan = data[1]['value'];
            var mdl_id = 'mdl_' + indikator;

            var month = months[bulan - 1];

            // console.log(indikator);
            // console.log(data_ind);

            $.ajax({
                url: '{{ route('pkm.save_Bulanan') }}',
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
                    if (data_ind == 1) {
                        if (indikator == '3_2') {
                            Pos_ukk(bulan);
                        } else if (indikator == '4_2') {
                            Bina_kerja(bulan);
                        } else if (indikator == '5_2') {
                            Fisik_kesmas(bulan);
                        } else if (indikator == '6_2') {
                            $('#input_bulan_6_2').val(bulan);
                            $('#bulan_6_2').html('Bulan ' + month + ' ' + tahun);

                            $("#mdl_6_2").modal("show");
                            get_Kebjas_AnakSekolah();
                        } else if (indikator == '7_2') {
                            $('#input_bulan_7_2').val(bulan);
                            $('#bulan_7_2').html('Bulan ' + month + ' ' + tahun);

                            $("#mdl_7_2").modal("show");
                            get_Kelga_bumil();
                        } else if (indikator == '8_2') {
                            pel_Kesorga(bulan);
                        } else if (indikator == '1_2') {
                            Entry_pak(tahun, bulan);
                            $("#mdl_1_2").modal("show");

                        }
                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.msg,
                        });
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    }


                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        };
    </script>

    {{-- open modal --}}
    <script>
        function open_Modal(id) {

            $("#" + id).modal({
                backdrop: 'static',
                keyboard: false
            })
            $("#" + id).modal("show");

            var spMdl = id.split("_");
            // var id_indikator = spMdl[1] + "_" + spMdl[2] + "_" + spMdl[3];
            var id_indikator = spMdl[1] + "_" + spMdl[2];

            var reff_indikator = ["2", "3"];

            var NewData = new FormData();
            NewData.append('indikator', id_indikator);
            NewData.append('tahun', tahun);

            // console.log(NewData);

            $.ajax({
                url: '{{ route('pkm.getDataVariabel') }}',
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
                    var val = response.data['value'];
                    var val_reff = response.data['reff_value'];

                    if (spMdl[1] == '2') {
                        if (val == 1) {
                            $('#penjabkk').attr("checked", true);
                            if (val_reff == 1) {
                                $('#ya2_1').attr("checked", true);
                                $('#tidak2_1').attr("checked", false);
                            } else {
                                $('#ya2_1').attr("checked", false);
                                $('#tidak2_1').attr("checked", true);
                            }
                        } else {
                            $('#penjabkk').attr("checked", false);
                            $("#petugasterlatih").hide();
                            $('#ya2_1').attr("checked", false);
                            $('#tidak2_1').attr("checked", true);
                        }
                    } else if (spMdl[1] == '3') {
                        if (val == 1) {
                            $('#ya3_1').attr("checked", true);
                            $('#tidak3_1').attr("checked", false);
                        } else {
                            $('#ya3_1').attr("checked", false);
                            $('#tidak3_1').attr("checked", true);
                        }

                        if (val_reff == 1) {
                            $('#reff3_1').attr("checked", true);
                        } else {
                            $('#reff3_1').attr("checked", false);
                        }
                    } else {
                        if (val == 1) {
                            $('#ya' + id_indikator).attr("checked", true);
                            $('#tidak' + id_indikator).attr("checked", false);
                        } else {
                            $('#ya' + id_indikator).attr("checked", false);
                            $('#tidak' + id_indikator).attr("checked", true);
                        }
                    }
                }
            })
        };

        function open_Modal_Month(id, monthInt) {
            var month = months[monthInt - 1];
            var spMdl = id.split("_");
            var id_indikator = spMdl[1] + "_" + spMdl[2];


            $('#bulan_' + id_indikator).html('Bulan ' + month + ' ' + tahun);
            $('#input_bulan_' + id_indikator).val(monthInt);
            // console.log(id);

            var notstatic = ["mdl_3_2", "mdl_4_2"]
            if (!notstatic.includes(id)) {
                $("#" + id).modal({
                    backdrop: 'static',
                    keyboard: false
                })
                // console.log('static');
            }
            $("#" + id).modal("show");

            var NewData = new FormData();
            NewData.append('indikator', id_indikator);
            NewData.append('tahun', tahun);
            NewData.append('bulan', monthInt);

            $.ajax({
                url: '{{ route('pkm.getDataVariabel') }}',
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
                    var val = response.data['value'];
                    var val_reff = response.data['reff_value'];

                    if (spMdl[1] == '2') {
                        if (val == 1) {
                            $('#ya2_2').attr("checked", true);
                        } else {
                            $('#ya2_2').attr("checked", false);
                        }
                    } else if (spMdl[1] == '1') {
                        Entry_pak(val, tahun, monthInt);
                    } else {
                        if (val == 1) {
                            $('#ya' + id_indikator).attr("checked", true);
                            $('#tidak' + id_indikator).attr("checked", false);
                        } else {
                            $('#ya' + id_indikator).attr("checked", false);
                            $('#tidak' + id_indikator).attr("checked", true);
                        }
                    }
                }
            })
        };
    </script>

    {{-- save PAK --}}
    <script>
        function savePAK() {
            var form = $('#modalForm1_2');
            var data = form.serializeArray();
            // console.log(data);
            // console.log(url_penilaian);
            var formHtml = form[0];
            var NewData = new FormData(formHtml);
            NewData.append('tahun', tahun);

            $.ajax({
                url: '{{ route('pkm.save_PAK') }}',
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
            })
        };
    </script>

    {{-- Data Wilayah --}}
    <script>
        Get_Kecamatan();

        function Get_Kecamatan() {
            var id_Kabupaten = '<?= $pkm['id_kabupaten'] ?>';
            var id_kec = '<?= $pkm['id_kecamatan'] ?>';

            var NewData = {
                "id_kab": id_Kabupaten,
            };

            // console.log(NewData);

            $.ajax({
                url: '{{ route('wil.kecamatan') }}',
                type: "POST",
                data: NewData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
            }).done(function(response) {

                var auto = $('#kecamatan_id');
                auto.empty();

                if (response.success) {
                    var txt = '<option value="" selected>-- Pilih Kecamatan --</option>';
                    $.each(response.data, function(i, j) {
                        txt += '<option value="' + j.id + '">' + j.nama + '</option>';
                    });

                    auto.append(txt);

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        };
    </script>

    {{-- Bulanan --}}
    <script>
        function open_alert(id, monthInt) {
            var indikator_id = id;
            var month = months[monthInt - 1];
            var Text = '';

            if (indikator_id == '1_2') {
                Text = 'Pelayanan Penyakit Akibat Kerja ' + month + ' ' + tahun;
            } else if (indikator_id == '3_2') {
                Text = 'Pembentukan / Pembinaan Pos UKK Bulan ' + month + ' ' + tahun;
            } else if (indikator_id == '4_2') {
                Text = 'Pendataan / Pembinaan Perusahaan Bulan ' + month + ' ' + tahun;
            } else if (indikator_id == '5_2') {
                Text = 'Kegiatan Peningkatan Aktifitas Fisik di Puskesmas Bulan ' + month + ' ' + tahun;
            } else if (indikator_id == '6_2') {
                Text = 'Pembinaan Kebugaran Jasmani Bulan ' + month + ' ' + tahun;
            } else if (indikator_id == '7_2') {
                Text = 'Pembinaan Kelompok Olahraga Bulan ' + month + ' ' + tahun;
            } else if (indikator_id == '8_2') {
                Text = 'Pelayanan Kesehatan Olahraga Bulan ' + month + ' ' + tahun;
            } else {
                Text = 'gagal'
            }

            // console.log(Text);

            $("#mdl_bulanan").modal("show");
            $('#mdl_title').html(Text);
            $('#indikator_id').val(indikator_id);
            $('#title_qust').html(Text);
            $('#input_bulan').val(monthInt);

            var NewData = new FormData();
            NewData.append('indikator', indikator_id);
            NewData.append('tahun', tahun);
            NewData.append('bulan', monthInt);


            $.ajax({
                url: '{{ route('pkm.getDataVariabel') }}',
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
                    var val = response.data['value'];

                    if (val == 1) {
                        $('#cb_bulan').attr("checked", true);
                    } else {
                        $('#cb_bulan').attr("checked", false);
                    }
                }
            })
        };
    </script>

@endsection
