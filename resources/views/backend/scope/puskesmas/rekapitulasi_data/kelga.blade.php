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
                    <span class="fs-5 fw-bold text-dark lh-1 ls-2">Laporan Pembinaan Kelompok Olahraga</span>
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
                <a href="" id="cetak" class="btn btn-primary" target="_blank"><i class="fa fa-print"></i>Cetak
                    Laporan</a>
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

@section('js.code.private')
    <script>
        var months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        $(document).ready(function() {
            cetak();
            getKelga();

        })

        $('#btn_cari_rekap').on('click', function(e) {
            $("#tbl_kelga").find('tbody').html('');

            cetak();
            getKelga();
        })

        function cetak() {
            var bulan = $("#input_bulan").val();
            var tahun = $("#input_tahun").val();

            var url = '{{ route('pkm.RekapKelga_excel') }}?tahun=' + tahun + '&bulan=' + bulan;
            $("#cetak").attr("href", url);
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
    </script>
@endsection

@endsection
