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
                    <span class="fs-5 fw-bold text-dark lh-1 ls-2">Laporan Pembinaan Kebugaran Jasmani</span>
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

@section('js.code.private')
    <script>
        var months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];
        var bina_haji = '<?php echo $bina_haji; ?>';

        $(document).ready(function() {
            cetak();
            getKebjas();

        })

        $('#btn_cari_rekap').on('click', function(e) {
            $("#tbl_kebjas").find('tbody').html('');

            cetak();
            getKebjas();
        })

        function cetak(){
            var bulan = $("#input_bulan").val();
            var tahun = $("#input_tahun").val();

            var url = '{{ route('pkm.RekapKebjas_excel') }}?tahun='+tahun+'&bulan='+bulan;
            $("#cetak").attr("href", url);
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
    </script>
@endsection

@endsection
