@extends('backend.parts.master')

@section('app.title', Str::title('Entry Data - Sistem Informasi Terpadu Kesehatan Kerja'))

@php
    $tahun = $_GET['tahun'] ?? date('Y');
    $bulan = $_GET['bulan'] ?? date('m');

    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
@endphp

@section('content')
    <style>
        .swal-wide {
            width: 850px !important;
        }
    </style>
    <div class="card card-flush shadow-sm mb-4">
        <div class="card-header">
            {{-- <h3 class="card-title">Selamat Datang {{ Str::title($pkm->nama_fasyankes) }}</h3> --}}
            <h3 class="card-title">List Data Skrining Kesehatan Pada Pekerja</h3>
        </div>
        <div class="card-body fs-5">
            <form action="{{ route('kotkab.entry_data') }}" id="frm_input" method="get">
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
                        <button type="submit" class="btn btn-primary me-5" style="width: 100%;" id="btn_pilih_periode"
                            onclick="setPeriode()">Pilih Periode</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <div class="card-title d-flex flex-column">
                <div class="d-flex align-items-center">
                    <span class="fs-5 fw-bold text-dark lh-1 ls-2">Periode <span id="periode"></span>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                    data-bs-target="#create_skriningModal" id="create_skrining">
                    <i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Tambah
                </button>
                <a class="btn btn-sm btn-success" target="_blank" id="cetak" style="margin: 2px">
                    <i class="fa fa-print"></i>&nbsp;&nbsp;Cetak
                </a>
            </div>
        </div>
        {{-- <div class="card-body row">
            <div class="table-responsive">
                <table class="table table-striped gy-7 gs-7 text-center" id="tbl_entry">
                    <thead>
                        <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200"
                            style="vertical-align: middle;">
                            <th rowspan="2">No.</th>
                            <th rowspan="2">Nama Institusi</th>
                            <th rowspan="2">Jumlah Pekerja yang Diskrining Kesehatan</th>
                            <th colspan="2" style="text-align: center">Pemeriksaan Kesehatan Wajib</th>
                            <th colspan="6" style="text-align: center">Pemeriksaan Kesehatan Wajib</th>
                            <th rowspan="2">Action</th>
                        </tr>
                        <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200 ">
                            <th style="text-align: center">TB & BB</th>
                            <th style="text-align: center">Tekanan Darah</th>
                            <th style="text-align: center">Peng. Kebjas</th>
                            <th style="text-align: center">Kadar Gula Darah</th>
                            <th style="text-align: center">Kadar Kolesterol</th>
                            <th style="text-align: center">Kanker Leher Rahim</th>
                            <th style="text-align: center">Payudara Klinis</th>
                            <th style="text-align: center">Penglihatan & Pendengaran</th>
                        </tr>

                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div> --}}
        <div class="card-body row">
            <div class="table-responsive">
                <table class="table table-striped gy-7 gs-7" id="tbl_entry">
                    <thead class=" text-center">
                        <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200"
                            style="vertical-align: middle;">
                            <th rowspan="2">No.</th>
                            <th rowspan="2">Nama Institusi</th>
                            <th rowspan="2" style="text-align: center">Jumlah Pekerja yang Diskrining Kesehatan</th>
                            <th colspan="5" style="text-align: center">Tinggi Badan & Berat Badan <i
                                    class="fa fa-question-circle" id="swal_ttbb"></i></th>
                            <th colspan="5" style="text-align: center">Tekanan Darah <i class="fa fa-question-circle"
                                    id="swal_tekdar"></i></th>
                            <th colspan="3" style="text-align: center">Kadar Gula Darah <i class="fa fa-question-circle"
                                    id="swal_guldar"></i></th>
                            <th colspan="5" style="text-align: center">Pemeriksaan Kesehatan Lainnya <i
                                    class="fa fa-question-circle" id="swal_kes_lain"></i></th>
                            <th rowspan="2">Action</th>
                        </tr>
                        <tr class="fw-bold fs-6 border-bottom-2 border-gray-200 ">
                            <th style="text-align: center">Sangat Kurus</th>
                            <th style="text-align: center">Kurus</th>
                            <th style="text-align: center">Normal</th>
                            <th style="text-align: center">Gemuk(Overweight)</th>
                            <th style="text-align: center">Obesitas</th>
                            <th style="text-align: center">Normal</th>
                            <th style="text-align: center">Prehipertensi</th>
                            <th style="text-align: center">Hipertensi Derajat 1</th>
                            <th style="text-align: center">Hipertensi Derajat 2</th>
                            <th style="text-align: center">Hipertensi Sistolik Terisolasi</th>
                            <th style="text-align: center">Diabetes</th>
                            <th style="text-align: center">Prediabetes</th>
                            <th style="text-align: center">Normal</th>
                            <th style="text-align: center">Peng. Kebjas</th>
                            <th style="text-align: center">Kadar Kolesterol</th>
                            <th style="text-align: center">Kanker Leher Rahim</th>
                            <th style="text-align: center">Payudara Klinis</th>
                            <th style="text-align: center">Penglihatan & Pendengaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data_skrining as $val)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $val['nama_institusi'] }}</td>
                                <td style="text-align: center">{{ $val['jumlah_skrining'] }}</td>
                                <td style="text-align: center">{{ $val['ttbb_sangat_kurus'] }}</td>
                                <td style="text-align: center">{{ $val['ttbb_kurus'] }}</td>
                                <td style="text-align: center">{{ $val['ttbb_normal'] }}</td>
                                <td style="text-align: center">{{ $val['ttbb_gemuk'] }}</td>
                                <td style="text-align: center">{{ $val['ttbb_obesitas'] }}</td>
                                <td style="text-align: center">{{ $val['tekdar_normal'] }}</td>
                                <td style="text-align: center">{{ $val['tekdar_prehipertensi'] }}</td>
                                <td style="text-align: center">{{ $val['tekdar_hipertensi_1'] }}</td>
                                <td style="text-align: center">{{ $val['tekdar_hipertensi_2'] }}</td>
                                <td style="text-align: center">{{ $val['tekdar_hipertensi_sistolik'] }}</td>
                                <td style="text-align: center">{{ $val['guldar_diabetes'] }}</td>
                                <td style="text-align: center">{{ $val['guldar_prediabetes'] }}</td>
                                <td style="text-align: center">{{ $val['guldar_normal'] }}</td>
                                <td style="text-align: center">{{ $val['kebjas'] }}</td>
                                <td style="text-align: center">{{ $val['kadar_kolesterol'] }}</td>
                                <td style="text-align: center">{{ $val['kanker_leher'] }}</td>
                                <td style="text-align: center">{{ $val['payudara_klinis'] }}</td>
                                <td style="text-align: center">{{ $val['ketajaman_penglihatan'] }}</td>

                                <td style="text-align: center">
                                    <a href="javascript:void(0)" class="btn btn-icon btn-primary"
                                        onclick="getSkrining_id({{ $val['id'] }})">
                                        <i class="fa fa-pencil" aria-hidden="true"></i>
                                    </a>
                                    <a href="javascript:void(0)" class="btn btn-icon btn-danger"
                                        onclick="delSkrining({{ $val['id'] }},'{{ $val['nama_institusi'] }}')">
                                        <i class="fa fa-trash" aria-hidden="true"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.scope.kotkab.modal.modal_skrining')

@section('js.code.private')
    <script>
        var months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        var bulanInt = $('#input_bulan').val();
        var tahun = $('#input_tahun').val();
        var bulan = months[bulanInt - 1];

        $(document).ready(function() {
            $('#tbl_entry').DataTable({
                scrollX: true,
                columnDefs: [{
                    className: "dt-body-left",
                    "targets": [1]
                }],
            });

            setPeriode();
        });

        function cetak() {
            var bulan = $("#input_bulan").val();
            var tahun = $("#input_tahun").val();

            var url = '{{ route('kotkab.rekapSkriningPekerja_excel') }}?tahun=' + tahun + '&bulan=' + bulan;
            $("#cetak").attr("href", url);
        }

        $('#btn_batal_create').on('click', function(e) {
            $("#create_skriningModal").modal("hide");
        });

        $('#create_skrining').on('click', function(e) {
            $('#bulan').val(bulan);
            $('#bulan_int').val(bulanInt);
            $('#tahun').val(tahun);

            $('#id_skrining').val('');
            $('#institusi').val('');
            $('#ttbb_sangat_kurus').val('');
            $('#ttbb_kurus').val('');
            $('#ttbb_normal').val('');
            $('#ttbb_gemuk').val('');
            $('#ttbb_obesitas').val('');
            $('#tekdar_normal').val('');
            $('#tekdar_prehipertensi').val('');
            $('#tekdar_hipertensi_1').val('');
            $('#tekdar_hipertensi_2').val('');
            $('#tekdar_hipertensi_sistolik').val('');
            $('#guldar_diabetes').val('');
            $('#guldar_prediabetes').val('');
            $('#guldar_normal').val('');
            $('#kebjas').val('');
            $('#kadar_kolesterol').val('');
            $('#kanker_leher').val('');
            $('#payudara_klinis').val('');
            $('#ketajaman_penglihatan').val('');
        });

        $('#swal_ttbb').on('click', function(e) {
            Swal.fire('Pemeriksaan tinggi badan dan berat badan minimal 6 bulan sekali');
        })

        $('#swal_tekdar').on('click', function(e) {
            Swal.fire('Pemeriksaan tekanan darah minimal 6 bulan sekali');
        })

        $('#swal_guldar').on('click', function(e) {
            Swal.fire({
                title: 'Pemeriksaan lainnya sesuai dengan kemampuan minimal 1 kali dalam 1 tahun dengan pilihan sebagai berikut: \na. Pengukuran kebugaran jasmani; \nb. Pemeriksaan kadar gula darah; \nc. Pemeriksaan kadar kolesterol; \nd. Deteksi kanker leher rahim dengan Inspeksi Visual Asam Asetat (IVA) bagi perempuan usia 30 – 50 tahun atau sudah menikah atau sudah berhubungan seksual; \ne. Periksa payudara klinis bagi perempuan usia 30 – 50 tahun; \nf. Pemeriksaan tajam penglihatan dan pendengaran.',
                customClass: 'swal-wide',
            })
        })

        $('#swal_kes_lain').on('click', function(e) {
            Swal.fire({
                title: 'Pemeriksaan lainnya sesuai dengan kemampuan minimal 1 kali dalam 1 tahun dengan pilihan sebagai berikut: \na. Pengukuran kebugaran jasmani; \nb. Pemeriksaan kadar gula darah; \nc. Pemeriksaan kadar kolesterol; \nd. Deteksi kanker leher rahim dengan Inspeksi Visual Asam Asetat (IVA) bagi perempuan usia 30 – 50 tahun atau sudah menikah atau sudah berhubungan seksual; \ne. Periksa payudara klinis bagi perempuan usia 30 – 50 tahun; \nf. Pemeriksaan tajam penglihatan dan pendengaran.',
                customClass: 'swal-wide',
            })
        })

        function setPeriode() {
            $('#periode').html(bulan + " " + tahun);
            cetak();
        }

        function saveSkrining() {
            var form = $('#frm_skrining');
            var data = form.serializeArray();
            console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            $.ajax({
                url: '{{ route('kotkab.saveSkriningKesehatan') }}',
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

        function getSkrining_id(id_skrining) {
            var NewData = new FormData();
            NewData.append('id_skrining', id_skrining);

            $.ajax({
                url: '{{ route('kotkab.getSkrining_Id') }}',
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

                    $("#create_skriningModal").modal("show");

                    $('#bulan').val(bulan);
                    $('#bulan_int').val(bulanInt);
                    $('#tahun').val(tahun);

                    $('#id_skrining').val(data['id']);
                    $('#institusi').val(data['nama_institusi']);
                    $('#ttbb_sangat_kurus').val(data['ttbb_sangat_kurus']);
                    $('#ttbb_kurus').val(data['ttbb_kurus']);
                    $('#ttbb_normal').val(data['ttbb_normal']);
                    $('#ttbb_gemuk').val(data['ttbb_gemuk']);
                    $('#ttbb_obesitas').val(data['ttbb_obesitas']);
                    $('#tekdar_normal').val(data['tekdar_normal']);
                    $('#tekdar_prehipertensi').val(data['tekdar_prehipertensi']);
                    $('#tekdar_hipertensi_1').val(data['tekdar_hipertensi_1']);
                    $('#tekdar_hipertensi_2').val(data['tekdar_hipertensi_2']);
                    $('#tekdar_hipertensi_sistolik').val(data['tekdar_hipertensi_sistolik']);
                    $('#guldar_diabetes').val(data['guldar_diabetes']);
                    $('#guldar_prediabetes').val(data['guldar_prediabetes']);
                    $('#guldar_normal').val(data['guldar_normal']);
                    $('#kebjas').val(data['kebjas']);
                    $('#kadar_kolesterol').val(data['kadar_kolesterol']);
                    $('#kanker_leher').val(data['kanker_leher']);
                    $('#payudara_klinis').val(data['payudara_klinis']);
                    $('#ketajaman_penglihatan').val(data['ketajaman_penglihatan']);
                    $('#jumlah_skrining').val(data['jumlah_skrining']);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }

        function delSkrining(id_skrining, institusi) {
            var confirmed = confirm("Apakah yakin akan menghapus data Skrining, " + institusi + "?");
            var NewData = new FormData();
            NewData.append('id_skrining', id_skrining);

            if (confirmed) {
                $.ajax({
                    url: '{{ route('kotkab.delSkrining_Id') }}',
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
        }
    </script>
@endsection

@endsection
