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
            <h3 class="card-title">Entry Pemeriksaan Kesehatan</h3>
        </div>
        <div class="card-body fs-5">
            <form action="{{ route('pkm.skrining_kesehatan') }}" id="frm_input" method="get">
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
                    data-bs-target="#create_skriningModal" id="create_skrining" style="margin: 2px">
                    <i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Tambah
                </button>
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
                            <th rowspan="2">Nama Pasien</th>
                            <th rowspan="2" style="text-align: center">Jenis Kelamin</th>
                            <th rowspan="2" style="text-align: center">Usia</th>
                            <th rowspan="2" style="text-align: center">Nama Tempat Kerja</th>
                            <th rowspan="2" style="text-align: center">Jenis Tempat Kerja</th>
                            <th colspan="2" style="text-align: center">Fisik</th>
                            <th rowspan="2" style="text-align: center">Tinggi Badan (cm)</th>
                            <th rowspan="2" style="text-align: center">Berat Badan (kg)</th>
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
                            <th style="text-align: center; color: red">Terkonfirmasi Bakteriologis</th>
                            <th style="text-align: center; color: red">Terkonfirmasi Klinis</th>
                            <th style="text-align: center; color: red">Ekstraparu</th>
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
                            @php
                                ($val['jenis_kelamin'] == 1) ? $val['jenis_kelamin']="Laki-laki" :$val['jenis_kelamin']="Perempuan";
                                ($val['jenis_tempat_kerja'] == 1)? $val['jenis_tempat_kerja']="Formal" : $val['jenis_tempat_kerja']="Informal";
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $val['nama_pasien'] }}</td>
                                <td style="text-align: center">{{ $val['jenis_kelamin'] }}</td>
                                <td style="text-align: center">{{ $val['usia'] }}</td>
                                <td style="text-align: center">{{ $val['nama_tempat_kerja'] }}</td>
                                <td style="text-align: center">{{ $val['jenis_tempat_kerja'] }}</td>
                                @php
                                    if ($val['fisik'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td> <td style="text-align: center">-</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td> <td style="text-align: center">&#10003;</td>';
                                    }

                                @endphp
                                <td style="text-align: center">{{ $val['tinggi_badan'] }}</td>
                                <td style="text-align: center">{{ $val['berat_badan'] }}</td>
                                @php
                                    if ($val['index_massa_tubuh'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['index_massa_tubuh'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['index_massa_tubuh'] == 3) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['index_massa_tubuh'] == 4) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['index_massa_tubuh'] == 5) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['lingkar_perut'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['lingkar_perut'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['tekanan_darah'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['tekanan_darah'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['tekanan_darah'] == 3) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['tekanan_darah'] == 4) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['tekanan_darah'] == 5) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['gula_darah'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['gula_darah'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['gula_darah'] == 3) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['gangguan_pendengaran'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['gangguan_pendengaran'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['gangguan_penglihatan'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['gangguan_penglihatan'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['ppok_puma'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['ppok_puma'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['pemeriksaan_iva'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['pemeriksaan_iva'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['pemeriksaan_iva'] == 3) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['pemeriksaan_sadanis'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['pemeriksaan_sadanis'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['pemeriksaan_sadanis'] == 3) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['tbc'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['tbc'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['penegakan_diagnosa'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['penegakan_diagnosa'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['penegakan_diagnosa'] == 3) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['kebugaran'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['kebugaran'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['kebugaran'] == 3) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['kebugaran'] == 4) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['kescatin'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['kescatin'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                @endphp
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

            var url = '{{ route('pkm.RekapSkriningPasien_excel') }}?tahun=' + tahun + '&bulan=' + bulan;
            $("#cetak").attr("href", url);
        }

        function setPeriode() {
            $('#periode').html(bulan + " " + tahun);
            cetak();
        }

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

        });

        $('#btn_batal_create').on('click', function(e) {
            $("#create_skriningModal").modal("hide");
        });

        $('#swal_diagnosa_tbc').on('click', function(e) {
            Swal.fire({
                title: 'Hasil penegakan diagnosis TBC dilakukan jika ada pemeriksaan penunjang medis laboratorium, jika tidak ada pemeriksaan lab kolom penegakan diagnosis TBC tidak perlu diisi',
                customClass: 'swal-wide',
            })
        })

        $('#swal_mdl_diagnosa_tbc').on('click', function(e) {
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
@endsection

@endsection
