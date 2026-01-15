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
                    <span class="fs-5 fw-bold text-dark lh-1 ls-2">Laporan Kegiatan Peningkatan Aktifitas Fisik di Puskesmas</span>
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

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <div class="card-toolbar">
                <a href="" id="cetak" class="btn btn-primary" target="_blank"><i class="fa fa-print"></i>Cetak Laporan</a>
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
                            <th colspan="6">Pemeriksaan Kebugaran</th>
                        </tr>
                        <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                            <th>Rentang</th>
                            <th>Jumlah Peserta</th>
                            <th>Jumlah Pegawai</th>
                            <th>Rentang</th>
                            <th>Jumlah Peserta</th>
                            {{-- <th>Pengukuran Satu Kali</th>
                            <th>Pengukuran Dua Kali</th>
                            <th>Pengukuran Tiga Kali</th>
                            <th>Pengukuran Empat Kali</th> --}}
                            <th>Kurang Sekali</th>
                            <th>Kurang</th>
                            <th>Cukup</th>
                            <th>Baik</th>
                            <th>Sangat Baik</th>
                            <th>Jumlah Peserta</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

@section('js.code.private')
    <script>
        var months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        $(document).ready(function() {
            cetak();
            getFisikPKM();

        })

        $('#btn_cari_rekap').on('click', function(e) {
            $("#tbl_fisik").find('tbody').html('');

            cetak();
            getFisikPKM();
        })

        function cetak(){
            var bulan = $("#input_bulan").val();
            var tahun = $("#input_tahun").val();

            var url = '{{ route('pkm.RekapFisikPKM_excel') }}?tahun='+tahun+'&bulan='+bulan;
            $("#cetak").attr("href", url);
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
                var bugar_kurang_sekali = data_pak['bugar_kurang_sekali'];
                var bugar_kurang = data_pak['bugar_kurang'];
                var bugar_cukup = data_pak['bugar_cukup'];
                var bugar_baik = data_pak['bugar_baik'];
                var bugar_sangat_baik = data_pak['bugar_sangat_baik'];
                var bugar_total = data_pak['bugar_total'];

                // console.log(data_pak.length!=0);
                if (data_pak.length != 0) {
                    list += `<tr>
                            <td>` + data_pak['peregangan_type'] + `</td>
                            <td>` + peregangan_jumlah_peserta + `</td>
                            <td>` + peregangan_total_pegawai + `</td>
                            <td>` + data_pak['senam_type'] + `</td>
                            <td>` + senam_jumlah_peserta + `</td>
                            <td>` + bugar_kurang_sekali + `</td>
                            <td>` + bugar_kurang + `</td>
                            <td>` + bugar_cukup + `</td>
                            <td>` + bugar_baik + `</td>
                            <td>` + bugar_sangat_baik + `</td>
                            <td>` + bugar_total + `</td>
                        </tr>`;

                        table.find('tbody').html(list);
                        // table.DataTable();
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
                            <td>--</td>
                            <td>--</td>
                        </tr>`;

                    table.find('tbody').html(list);
                }
            });
        }
    </script>
@endsection

@endsection
