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
            <h3 class="card-title">Entry Pemeriksaan Kesehatan Pasien</h3>
        </div>
        <div class="card-body fs-5">
            <form action="{{ route('kotkab.skrining_kesehatan_pasien') }}" id="frm_input" method="get">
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
                <a class="btn btn-sm btn-success" target="_blank" id="cetak" style="margin: 2px">
                    <i class="fa fa-print"></i>&nbsp;&nbsp;Cetak
                </a>
            </div>
        </div>
        <div class="card-body row">
            <div class="table-responsive">
                <table class="table table-striped gy-7 gs-7" id="tbl_entry">
                    <thead class=" text-center">
                        <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200"
                            style="vertical-align: middle;">
                            <th rowspan="2">No.</th>
                            <th rowspan="2">Nama Puskesmas</th>
                            <th rowspan="2" style="text-align: center">Jumlah Pasien</th>
                            <th rowspan="2" style="text-align: center">Nama Tempat Kerja</th>
                            <th colspan="2" style="text-align: center">Fisik</th>
                            <th colspan="5" style="text-align: center">Index Massa Tubuh (IMT)</th>
                            <th colspan="2" style="text-align: center">Lingkar Perut</th>
                            <th colspan="5" style="text-align: center">Tekanan Darah</th>
                            <th colspan="3" style="text-align: center">Gula Darah Sewaktu</th>
                            <th colspan="2" style="text-align: center">Gangguan Pendengaran</th>
                            <th colspan="2" style="text-align: center">Gangguan Penglihatan</th>
                            <th colspan="2" style="text-align: center">Skrining PPOK dengan kuesioner PUMA</th>
                            <th colspan="3" style="text-align: center">Pemeriksaan IVA</th>
                            <th colspan="3" style="text-align: center">Pemeriksaan SADANIS</th>
                            <th colspan="2" style="text-align: center">Skrining TBC</th>
                            <th colspan="3" style="text-align: center; color: red">Hasil Penegakan Diagnosa <i class="fa fa-question-circle" id="swal_diagnosa_tbc"></i></th>
                            <th colspan="4" style="text-align: center">Kebugaran</th>
                            <th colspan="2" style="text-align: center">KESCATIN</th>
                        </tr>
                        <tr class="fw-bold fs-6 border-bottom-2 border-gray-200 ">
                            <th style="text-align: center">Normal</th>
                            <th style="text-align: center">Kelainan</th>
                            <th style="text-align: center">&lt; 17 SD</th>
                            <th style="text-align: center">17 - 18.5 SD</th>
                            <th style="text-align: center">18.5 - 25 SD</th>
                            <th style="text-align: center">25 - 27 SD</th>
                            <th style="text-align: center">&gt; 27 SD</th>
                            <th style="text-align: center">Normal (L &le; 90cm, P &le; 80cm)</th>
                            <th style="text-align: center">Beresiko (L &gt; 90cm, P &gt; 80cm)</th>
                            <th style="text-align: center">Normal</th>
                            <th style="text-align: center">Pre HT</th>
                            <th style="text-align: center">HT Tingkat I</th>
                            <th style="text-align: center">HT Tingkat II</th>
                            <th style="text-align: center">HT Sistolik Terisolasi</th>
                            <th style="text-align: center">Normal</th>
                            <th style="text-align: center">Pre DM</th>
                            <th style="text-align: center">Diabetes</th>
                            <th style="text-align: center">Tidak Ada</th>
                            <th style="text-align: center">Ada</th>
                            <th style="text-align: center">Tidak Ada</th>
                            <th style="text-align: center">Ada</th>
                            <th style="text-align: center">Score &lt;6</th>
                            <th style="text-align: center">Score &ge;6</th>
                            <th style="text-align: center">Negatif/Normal</th>
                            <th style="text-align: center">Positif</th>
                            <th style="text-align: center">Curiga Kanker</th>
                            <th style="text-align: center">Normal</th>
                            <th style="text-align: center">Ada Benjolan</th>
                            <th style="text-align: center">Curiga Kanker</th>
                            <th style="text-align: center">Terduga</th>
                            <th style="text-align: center">Bukan Terduga</th>
                            <th style="text-align: center;color: red">Terkonfirmasi Bakteriologis</th>
                            <th style="text-align: center;color: red">Terkonfirmasi Klinis</th>
                            <th style="text-align: center;color: red">Ekstraparu</th>
                            <th style="text-align: center">Kurang</th>
                            <th style="text-align: center">Cukup</th>
                            <th style="text-align: center">Baik</th>
                            <th style="text-align: center">Baik Sekali</th>
                            <th style="text-align: center">Laik</th>
                            <th style="text-align: center">Tidak Laik</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data_skrining as $val)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $val['nama_fasyankes'] }}</td>
                                <td style="text-align: center">{{ $val['jumlah_pasien'] }}</td>
                                <td style="text-align: center">{{ $val['nama_tempat_kerja'] }}</td>
                                <td style="text-align: center">{{ $val['fisik1'] }}</td>
                                <td style="text-align: center">{{ $val['fisik2'] }}</td>
                                <td style="text-align: center">{{ $val['index_massa_tubuh1'] }}</td>
                                <td style="text-align: center">{{ $val['index_massa_tubuh2'] }}</td>
                                <td style="text-align: center">{{ $val['index_massa_tubuh3'] }}</td>
                                <td style="text-align: center">{{ $val['index_massa_tubuh4'] }}</td>
                                <td style="text-align: center">{{ $val['index_massa_tubuh5'] }}</td>
                                <td style="text-align: center">{{ $val['lingkar_perut1'] }}</td>
                                <td style="text-align: center">{{ $val['lingkar_perut2'] }}</td>
                                <td style="text-align: center">{{ $val['tekanan_darah1'] }}</td>
                                <td style="text-align: center">{{ $val['tekanan_darah2'] }}</td>
                                <td style="text-align: center">{{ $val['tekanan_darah3'] }}</td>
                                <td style="text-align: center">{{ $val['tekanan_darah4'] }}</td>
                                <td style="text-align: center">{{ $val['tekanan_darah5'] }}</td>
                                <td style="text-align: center">{{ $val['gula_darah1'] }}</td>
                                <td style="text-align: center">{{ $val['gula_darah2'] }}</td>
                                <td style="text-align: center">{{ $val['gula_darah3'] }}</td>
                                <td style="text-align: center">{{ $val['gangguan_pendengaran1'] }}</td>
                                <td style="text-align: center">{{ $val['gangguan_pendengaran2'] }}</td>
                                <td style="text-align: center">{{ $val['gangguan_penglihatan1'] }}</td>
                                <td style="text-align: center">{{ $val['gangguan_penglihatan2'] }}</td>
                                <td style="text-align: center">{{ $val['ppok_puma1'] }}</td>
                                <td style="text-align: center">{{ $val['ppok_puma2'] }}</td>
                                <td style="text-align: center">{{ $val['pemeriksaan_iva1'] }}</td>
                                <td style="text-align: center">{{ $val['pemeriksaan_iva2'] }}</td>
                                <td style="text-align: center">{{ $val['pemeriksaan_iva3'] }}</td>
                                <td style="text-align: center">{{ $val['pemeriksaan_sadanis1'] }}</td>
                                <td style="text-align: center">{{ $val['pemeriksaan_sadanis2'] }}</td>
                                <td style="text-align: center">{{ $val['pemeriksaan_sadanis3'] }}</td>
                                <td style="text-align: center">{{ $val['tbc1'] }}</td>
                                <td style="text-align: center">{{ $val['tbc2'] }}</td>
                                <td style="text-align: center">{{ $val['penegakan_diagnosa1'] }}</td>
                                <td style="text-align: center">{{ $val['penegakan_diagnosa2'] }}</td>
                                <td style="text-align: center">{{ $val['penegakan_diagnosa3'] }}</td>
                                <td style="text-align: center">{{ $val['kebugaran1'] }}</td>
                                <td style="text-align: center">{{ $val['kebugaran2'] }}</td>
                                <td style="text-align: center">{{ $val['kebugaran3'] }}</td>
                                <td style="text-align: center">{{ $val['kebugaran4'] }}</td>
                                <td style="text-align: center">{{ $val['kescatin1'] }}</td>
                                <td style="text-align: center">{{ $val['kescatin2'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.scope.puskesmas.modal_skrining')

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

            var url = '{{ route('kotkab.rekapSkriningPasien_excel') }}?tahun=' + tahun + '&bulan=' + bulan;
            $("#cetak").attr("href", url);
        }

        function setPeriode() {
            $('#periode').html(bulan + " " + tahun);
            cetak();
        }

        $('#btn_batal_create').on('click', function(e) {
            $("#create_skriningModal").modal("hide");
        });

        $('#swal_diagnosa_tbc').on('click', function(e) {
            Swal.fire({
                title: 'Hasil penegakan diagnosis TBC dilakukan jika ada pemeriksaan penunjang medis laboratorium, jika tidak ada pemeriksaan lab kolom penegakan diagnosis TBC tidak perlu diisi',
                customClass: 'swal-wide',
            })
        })

        function saveSkrining() {
            var form = $('#frm_skrining');
            var data = form.serializeArray();
            console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            var is_valid = false;
            if ($('#nama_pasien').val() != '' &&
                $('#jenis_kelamin').val() != '' &&
                $('#usia').val() != '' &&
                $('#nama_tempat_kerja').val() != '' &&
                $('#jenis_tempat_kerja').val() != '' &&
                $('#tinggi_badan').val() != '' &&
                $('#berat_badan').val() != '' &&
                $('#index_massa_tubuh').val() != '' &&
                $('#lingkar_perut').val() != '' &&
                $('#tekanan_darah').val() != '' &&
                $('#gula_darah').val() != '' &&
                $('#gangguan_pendengaran').val() != '' &&
                $('#gangguan_penglihatan').val() != '' &&
                $('#ppok_puma').val() != '' &&
                $('#pemeriksaan_iva').val() != '' &&
                $('#pemeriksaan_sadanis').val() != '' &&
                $('#tbc').val() != '' &&
                $('#kebugaran').val() != '' &&
                $('#kescatin').val() != '') {
                is_valid = true;
            }

            if (is_valid) {
                $.ajax({
                    url: '{{ route('pkm.saveSkriningKesehatan') }}',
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
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Pastikan form sudah terisi',
                });
            }


        }
    </script>

    <script>
        $('#create_skrining').on('click', function(e) {
            $('#bulan').val(bulanInt);
            // $('#bulan_int').val(bulanInt);
            $('#tahun').val(tahun);

            $('#nama_pasien').val('');
            $('#jenis_kelamin').prop('selectedIndex',0);
            $('#usia').val('');
            $('#nama_tempat_kerja').val('');
            $('#jenis_tempat_kerja').prop('selectedIndex',0);
            $('#fisik').prop('selectedIndex',0);
            $('#tinggi_badan').val('');
            $('#berat_badan').val('');
            $('#index_massa_tubuh').prop('selectedIndex',0);
            $('#lingkar_perut').prop('selectedIndex',0);
            $('#tekanan_darah').prop('selectedIndex',0);
            $('#gula_darah').prop('selectedIndex',0);
            $('#gangguan_pendengaran').prop('selectedIndex',0);
            $('#gangguan_penglihatan').prop('selectedIndex',0);
            $('#ppok_puma').prop('selectedIndex',0);
            $('#pemeriksaan_iva').prop('selectedIndex',0);
            $('#pemeriksaan_sadanis').prop('selectedIndex',0);
            $('#tbc').prop('selectedIndex',0);
            $('#penegakan_diagnosa').prop('selectedIndex',0);
            $('#kebugaran').prop('selectedIndex',0);
            $('#kescatin').prop('selectedIndex',0);

            // $('[name="kescatin"]').val('').trigger('change');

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
