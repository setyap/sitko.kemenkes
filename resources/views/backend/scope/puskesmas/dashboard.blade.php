@extends('backend.parts.master')

@section('app.title', Str::title($pkm->nama_fasyankes))



@section('content')

    <div class="card card-flush shadow-sm mb-4">
        <div class="card-header">
            <h3 class="card-title">Selamat Datang {{ Str::title($pkm->nama_fasyankes) }}</h3>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body row">
            <div class="col-sm-8">
                <select name="input_tahun" id="input_tahun" class="form-select">
                    <option value="2023">2023</option>
                    <option value="2022">2022</option>
                    <option value="2021">2021</option>
                    <option value="2020">2020</option>
                </select>
            </div>
            <div class="col-sm-4">
                <button type="button" class="btn btn-primary me-5" style="width: 100%;" id="btn_tahun">Pilih Tahun</button>
            </div>
        </div>
    </div>

    {{-- Leveling --}}
    {{-- <div class="row g-5">

        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="fs-2hx fw-bold text-dark text-xxl-center lh-xxl ls-n2">{{ $dashboard['kesja']['level'] }}
                    </div>
                    <div class="fw-bolder text-gray-700 text-xxl-center fs-5">Leveling Kesehatan Kerja</div>
                </div>
            </div>
        </div>


        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="fs-2hx fw-bold text-dark text-xxl-center lh-xxl ls-n2">{{ $dashboard['kesjor']['level'] }}
                    </div>
                    <div class="fw-bolder text-gray-700 text-xxl-center fs-5">Leveling Kesehatan Olahraga</div>
                </div>
            </div>
        </div>

    </div> --}}

    <div class="row g-5 mb-4" hidden>

        <div class="col-lg-6">
            <div class="card shadow-sm" style="background-color: #21cbba;">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-4 text-xxl-center ">
                            <i class="bi bi-check-square-fill" style="font-size: 10rem; color:white"></i>
                        </div>
                        <div class="col-md-8" style="text-align: center; padding:30px 0px;">
                            <div class="fs-2hx fw-bold text-light lh-xxl ls-n2">
                                Level 1
                            </div>
                        </div>
                    </div>
                    <div class="fw-bolder text-light text-xxl-center fs-5">Leveling Kesehatan Kerja</div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm" style="background-color: #21cbba;">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-4 text-xxl-center ">
                            <i class="bi bi-check-square-fill" style="font-size: 10rem; color:white"></i>
                        </div>
                        <div class="col-md-8" style="text-align: center; padding:30px 0px;">
                            <div class="fs-2hx fw-bold text-light lh-xxl ls-n2">
                                Level 1
                            </div>
                        </div>
                    </div>
                    <div class="fw-bolder text-light text-xxl-center fs-5">Leveling Kesehatan Olahraga</div>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-5 mb-4">

        <div class="col-lg-6">
            <div class="card shadow-sm" style="background-color: #ff5071;">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-4 text-xxl-center ">
                            <i class="bi bi-bar-chart-line-fill" style="font-size: 10rem; color:white"></i>
                        </div>
                        <div class="col-md-8" style="text-align: center; padding:30px 0px;">
                            <div class="fs-2hx fw-bold text-light lh-xxl ls-n2">
                                {{ $dashboard['kesja']['level'] }}
                            </div>
                        </div>
                    </div>
                    <div class="fw-bolder text-light text-xxl-center fs-5">Leveling Kesehatan Kerja</div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm" style="background-color: #ff5071;">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-4 text-xxl-center ">
                            <i class="bi bi-bar-chart-line-fill" style="font-size: 10rem; color:white"></i>
                        </div>
                        <div class="col-md-8" style="text-align: center; padding:30px 0px;">
                            <div class="fs-2hx fw-bold text-light lh-xxl ls-n2">
                                {{ $dashboard['kesjor']['level'] }}
                            </div>
                        </div>
                    </div>
                    <div class="fw-bolder text-light text-xxl-center fs-5">Leveling Kesehatan Olahraga</div>
                </div>
            </div>
        </div>

    </div>

    {{-- POS UKK --}}
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Persebaran Pos UKK</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                        </div>
                        <div class="col-md-4">
                            <div class="input-group mb-5">
                                <button type="button" class="input-group-text" id="btn_srch_ukk">Cari</button>
                                <input type="text" class="form-control" aria-label="UKK" id="input_srch_ukk" />
                            </div>
                        </div>

                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-striped gy-7 gs-7" id="tbl_ukk">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                    <th class="min-w-150px">No.</th>
                                    <th class="min-w-150px">Pos UKK</th>
                                    <th class="min-w-300px">Puskesmas</th>
                                    <th class="min-w-150px">Provinsi</th>
                                    <th class="min-w-300px">Kota/Kabupaten</th>
                                    <th class="min-w-300px">Kecamatan</th>
                                    <th class="min-w-300px">Penanggung Jawab</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- @foreach ($ukk['list'] as $val)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{ $val['nama_ukk'] }}</td>
                                    <td>{{ $val['nm_pkm'] }}</td>
                                    <td>{{ $val['nm_prov'] }}</td>
                                    <td>{{ $val['nm_kab'] }}</td>
                                    <td>{{ $val['nm_kec'] }}</td>
                                    <td>{{ $val['nm_penanggungjawab'] }}</td>
                                </tr>
                                @endforeach --}}
                            </tbody>
                        </table>
                    </div>

                    {{-- <ul class="pagination mt-4">
                        <li class="page-item previous disabled">
                            <span class="page-link page-text">Sebelumnya</span></span>
                        </li>
                        <li class="page-item active"><a href="#" class="page-link">1</a></li>
                        <li class="page-item "><a href="#" class="page-link">2</a></li>
                        <li class="page-item "><a href="#" class="page-link">3</a></li>
                        <li class="page-item next">
                            <a class="page-link page-text" href="#">Selanjutnya</span></a>
                        </li>
                    </ul> --}}
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100 text-center" style="height: 100%; justify-content: center;">
                <div class="fs-5 text-dark text-xxl-center lh-xxl ls-1">Jumlah pos UKK</div>
                <div class="fw-bolder text-dark text-center lh-xxl fs-2x" id="txt_total_ukk">
                    {{-- {{ $ukk['count'] }} --}}
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Grafik Diagnosa PAK</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="kt_chartjs_1" class="mh-400px"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card shadow-sm h-100 text-center" style="height: 100%; justify-content: center;">
                <div class="fs-5 text-dark text-xxl-center lh-xxl ls-1">Kelompok Binaan Olahraga</div>
                <div class="fw-bolder text-dark text-center lh-xxl fs-2x">1</div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Grafik Kebugaran Internal</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="" class="mh-400px"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- @yield('kerja_perencanaan_modal') --}}



@endsection


@section('js.code.private')

    {{-- Grafik Diagnosa PAK --}}
    <script>
        function test_dash() {
            console.log("test_dash");
        }

        var ctx = document.getElementById('kt_chartjs_1');

        // Chart labels
        const labels = ['TB Paru Akibat Kerja', 'Nyeri Punggung Bawa…', 'Asma Akibat Kerja', 'HNP Akibat Kerja',
            'COVID 19'
        ];

        // Chart data
        const data = {
            labels: labels,
            datasets: [{
                data: [50, 24, 65, 33, 89],
                backgroundColor: 'rgb(243, 168, 111)'
            }]
        };

        // Chart config
        const config = {
            type: 'bar',
            data: data,
            options: {
                plugins: {
                    title: {
                        display: false,
                    },
                    legend: {
                        display: true,
                        position: 'bottom',
                    },
                },
                responsive: true,
                interaction: {
                    intersect: true,
                },
                scales: {
                    x: {
                        stacked: true,
                    },
                    y: {
                        stacked: true
                    }
                },

            }
        };

        // Init ChartJS -- for more info, please visit: https://www.chartjs.org/docs/latest/
        var myChart = new Chart(ctx, config);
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
        // function addpak() {
        //     var tbl_ = $("#pak_table tbody");
        //     var this_row = $("#pak_table tbody tr")
        //     var tbl_clone = this_row.clone();
        //     console.log(tbl_clone);

        //     var txt_row = "<tr><td>1</td></tr>";

        //     // tbl_clone.insertAfter(tbl_.find('tr:last')).find('input:text').val('');
        //     // tbl_clone.find('td:last').html(
        //     //     '<a href="#" class="btn addmore-pak"><i class="fas fa-plus"></i></a><a href="#" class="btn remove-pak"><i class="fas fa-trash"></i></a>'
        //     // );

        // }

        $(document).ready(function() {

            var table = $('#pak_table')[0];

            $(table).on('click', '.remove-pak', function(event) {
                event.preventDefault();
                var delConfirm = confirm("Yakin ini menghapus data ini?");
                if (delConfirm) {
                    $(this).closest('tr').remove();
                }
            });



            $("#pak_table tbody").on('click', '.addmore-pak', function(e) {

                // get the current row

                var thisRow = $(this).closest('tr');
                var cloneRow = thisRow.clone();
                var col3 = thisRow.find('[name="jumlah_total_pak[]"]').val();
                var col1 = thisRow.find('[name="jumlah_rujuk_total_pak[]"]').val();
                var col2 = thisRow.find('[name="jumlah_terduga_total_pak[]"]').val();
                var errCounts = 0;
                /*var rowCount = $('#pak_table tr').length;
                var countRowMinus = rowCount - 1;*/

                if ((Number(col3) + Number(col2)) < Number(col1)) {
                    e.preventDefault();
                    errCounts++;
                    $('.pak-error').show();

                }

                if (errCounts > 0) {

                } else {
                    $('.pak-error').hide();

                    cloneRow.insertAfter($("#pak_table tbody").find('tr:last')).find('input:text').val('');
                    cloneRow.find('td:last').html(
                        '<a href="#" class="btn addmore-pak"><i class="fas fa-plus"></i></a><a href="#" class="btn remove-pak"><i class="fas fa-trash"></i></a>'
                    );
                    //cloneRow.find('td:last').html('<a href="#" class="btn addmore-pak" name="hidbtn'+rowCount+'"><i class="fas fa-plus"></i></a><a href="#" class="btn remove-pak"><i class="fas fa-trash"></i></a>');
                    //$('[name="hidbtn'+countRowMinus+'"').hide();hidden plus button
                    //$(this).closest('tr').find('.form-control').attr('readonly', 'readonly');//read only attribute while button add pressed
                }

            })

        });
    </script>

    {{-- save indikator --}}
    <script>
        function indikator_Save(id) {
            var form = $('#modalForm' + id);
            var data = form.serializeArray();
            console.log(data);
            // console.log(url_penilaian);
            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            $.ajax({
                url: '{{ route('pkm.indikator_Save') }}',
                type: "POST",
                data: NewData,
                dataType: "JSON",
                contentType: false,
                cache: false,
                processData: false
            }).done(function(response) {
                console.log(response);

                // if (response.success) {

                // } else {

                // }
            })
        }
    </script>

    {{-- UKK --}}
    <script>
        // var table = $('#tbl_ukk').DataTable();


        // var tahun = $('#input_tahun').val();
        // btn_srch_ukk
        // input_srch_ukk

        var table = $('#tbl_ukk').DataTable();

        function get_list_ukk() {
            var txt_total_ukk = $('#txt_total_ukk');

            table = $('#tbl_ukk').DataTable({
                "initComplete": function(settings, json) {
                    console.log(json);
                    var dataTotal = json.recordsTotal;
                    txt_total_ukk.text(dataTotal);
                },
                processing: true,
                serverSide: true,
                destroy: true,
                // ajax: "{{ route('pkm.dashboard.list_ukk') }}",
                ajax: {
                    url: "{{ route('pkm.dashboard.list_ukk') }}",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        d.tahun = $('#input_tahun').val();
                        var input_srch_ukk = $('#input_srch_ukk').val();

                        if (input_srch_ukk != "") {
                            d.search['value'] = input_srch_ukk;
                        }
                    }
                },
                columns: [{
                        "data": null,
                        name: 'no',
                        "width": "10%",
                        "sortable": false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'nama_ukk',
                        name: 'nama_ukk'
                    },
                    {
                        data: 'nm_pkm',
                        name: 'nm_pkm'
                    },
                    {
                        data: 'nm_prov',
                        name: 'nm_prov'
                    },
                    {
                        data: 'nm_kab',
                        name: 'nm_kab'
                    },
                    {
                        data: 'nm_kec',
                        name: 'nm_kec'
                    },
                    {
                        data: 'nm_penanggungjawab',
                        name: 'nm_penanggungjawab'
                    },
                    // {
                    //     data: 'action',
                    //     name: 'action',
                    //     orderable: false,
                    //     searchable: false
                    // },
                ]
            });
        }

        $('#btn_srch_ukk').on('click', function(e) {
            get_list_ukk();
        });

        get_list_ukk();
    </script>


    {{-- ALL DATA --}}

    <script>
        $('#btn_tahun').on('click', function(e) {
            get_list_ukk();
        });
    </script>

@endsection
