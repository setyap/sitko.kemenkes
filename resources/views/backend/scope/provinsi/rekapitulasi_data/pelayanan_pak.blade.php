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
                    <span class="fs-5 fw-bold text-dark lh-1 ls-2">Laporan Pelayanan Penyakit Akibat Kerja</span>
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

@section('js.code.private')
    <script>
        var months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        $(document).ready(function() {
            getPAK();
            cetak();
        })

        $('#btn_cari_rekap').on('click', function(e) {
            $("#tbl_PAK").find('tbody').html('');

            getPAK();
            cetak();
        })

        function cetak(){
            var bulan = $("#input_bulan").val();
            var tahun = $("#input_tahun").val();

            var url = '{{ route('provinsi.RekapPAK_excel') }}?tahun='+tahun+'&bulan='+bulan;
            $("#cetak").attr("href", url);
        }

        function getPAK() {
            var form = $('#frm_input');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            $.ajax({
                url: '{{ route('provinsi.getRekapPAK') }}',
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
                        <td class="text-center" style="vertical-align: middle;">` + jumlah + ` Orang</td>
                        <td class="text-center" style="vertical-align: middle;">` + jumlah_terduga + ` Orang</td>
                        <td class="text-center" style="vertical-align: middle;">` + jumlah_rujuk + ` Orang</td>
                    </tr>`
                    })
                    table.find('tbody').html(list);
                    table.DataTable({
                        lengthMenu: [
                            [10, 25, 50, -1],
                            [10, 25, 50, 'All'],
                        ],
                    });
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
    </script>
@endsection

@endsection
