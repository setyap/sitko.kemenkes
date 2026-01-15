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
            <form action="{{ route('provinsi.skrining_kesehatan_pasien') }}" id="frm_input" method="get">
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
            {{-- <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                    data-bs-target="#create_skriningModal" id="create_skrining">
                    <i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Tambah
                </button>
            </div> --}}
        </div>
        <div class="card-body row">
            <div class="table-responsive">
                <table class="table table-striped gy-7 gs-7" id="tbl_entry">
                    <thead class=" text-center">
                        <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200"
                            style="vertical-align: middle;">
                            <th rowspan="2">No.</th>
                            <th rowspan="2">Nama Kabupaten</th>
                            <th rowspan="2" style="text-align: center">Jumlah Pasien</th>
                            <th rowspan="2" style="text-align: center">Jumlah Tempat Kerja</th>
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
                                <td>{{ $val['nama'] }}</td>
                                <td style="text-align: center">{{ $val['jumlah_pasien'] }}</td>
                                <td style="text-align: center">{{ $val['jumlah_tempat_kerja'] }}</td>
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

            var url = '{{ route('provinsi.rekapSkriningPasien_excel') }}?tahun=' + tahun + '&bulan=' + bulan;
            $("#cetak").attr("href", url);
        }

        function setPeriode() {
            $('#periode').html(bulan + " " + tahun);
            cetak();
        }

        $('#swal_diagnosa_tbc').on('click', function(e) {
            Swal.fire({
                title: 'Hasil penegakan diagnosis TBC dilakukan jika ada pemeriksaan penunjang medis laboratorium, jika tidak ada pemeriksaan lab kolom penegakan diagnosis TBC tidak perlu diisi',
                customClass: 'swal-wide',
            })
        })

    </script>
@endsection

@endsection
