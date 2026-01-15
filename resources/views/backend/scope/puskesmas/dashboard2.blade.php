@extends('backend.parts.master')

@section('app.title', Str::title($pkm->nama_fasyankes.' - Sistem Informasi Terpadu Kesehatan Kerja dan Olahraga'))



@section('content')
    <?php

    $tahun = $_GET['tahun'] ?? date('Y');

    $level_color = [
        'MS' => '#21cbba',
        'TMS' => '#ff5071',
    ];

    $level_icon = [
        'MS' => 'bi-check-square-fill',
        'TMS' => 'bi-bar-chart-line-fill',
    ];

    $level_kesja_color_txt = '';
    $level_kesja_icon_txt = '';

    $level_kesjor_color_txt = '';
    $level_kesjor_icon_txt = '';

    if ($dashboard['kesja']['level_int'] != 0) {
        $level_kesja_color_txt = $level_color['MS'];
        $level_kesja_icon_txt = $level_icon['MS'];
    } else {
        $level_kesja_color_txt = $level_color['TMS'];
        $level_kesja_icon_txt = $level_icon['TMS'];
    }

    if ($dashboard['kesjor']['level_int'] != 0) {
        $level_kesjor_color_txt = $level_color['MS'];
        $level_kesjor_icon_txt = $level_icon['MS'];
    } else {
        $level_kesjor_color_txt = $level_color['TMS'];
        $level_kesjor_icon_txt = $level_icon['TMS'];
    }

    ?>

    <div class="card card-flush shadow-sm mb-4">
        <div class="card-header">
            <h3 class="card-title">Selamat Datang {{ Str::title($pkm->nama_fasyankes) }}</h3>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <form method="GET" action="{{ route('pkm.index') }}">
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
                    <button type="submit" class="btn btn-primary me-5" style="width: 100%;" id="btn_tahun">Pilih
                        Tahun</button>
                </div>
            </div>
        </form>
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

    <div class="row g-5 mb-4">

        <div class="col-lg-6">



            <div class="card shadow-sm" style="background-color: {{ $level_kesja_color_txt; }};">

                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-4 text-xxl-center ">
                            <i class="bi {{ $level_kesja_icon_txt; }}" style="font-size: 10rem; color:white"></i>
                        </div>
                        <div class="col-md-8" style="text-align: center; padding:30px 0px;">
                            <div class="fs-2hx fw-bold text-light lh-xxl ls-n2">
                                {{ $dashboard['kesja']['level_txt'] }}
                            </div>
                        </div>
                    </div>
                    <div class="fw-bolder text-light text-xxl-center fs-5">Leveling Kesehatan Kerja</div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm" style="background-color: {{ $level_kesjor_color_txt; }};">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-4 text-xxl-center ">
                            <i class="bi {{ $level_kesjor_icon_txt; }}" style="font-size: 10rem; color:white"></i>
                        </div>
                        <div class="col-md-8" style="text-align: center; padding:30px 0px;">
                            <div class="fs-2hx fw-bold text-light lh-xxl ls-n2">
                                {{ $dashboard['kesjor']['level_txt'] }}
                            </div>
                        </div>
                    </div>
                    <div class="fw-bolder text-light text-xxl-center fs-5">Leveling Kesehatan Olahraga</div>
                </div>
            </div>
        </div>

    </div>

    {{-- Kelompok Kesjaor --}}

    <div class="row g-5 mb-12">

        <div class="col-lg-4">
            <div class="card shadow-sm mh-400px" style="background-color: #C389D9;">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-4 text-xxl-center ">
                            <i class="bi bi-people-fill" style="font-size: 10rem; color:white"></i>
                        </div>
                        <div class="col-md-8" style="text-align: center; padding:30px 0px;">
                            <div class="fs-2hx fw-bold text-light lh-xxl ls-n2">
                                {{ $kelompok_kesjaor['total_kelompok_hamil'] }}
                            </div>
                        </div>
                    </div>
                    <div class="fw-bolder text-light text-xxl-center fs-5">Pembinaan Kelompok Olahraga</div>
                    <div class="fw-bolder text-light text-xxl-center fs-5">Senam Ibu Hamil</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mh-400px" style="background-color: #C389D9;">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-4 text-xxl-center ">
                            <i class="bi bi-people-fill" style="font-size: 10rem; color:white"></i>
                        </div>
                        <div class="col-md-8" style="text-align: center; padding:30px 0px;">
                            <div class="fs-2hx fw-bold text-light lh-xxl ls-n2">
                                {{ $kelompok_kesjaor['total_kelompok_lansia'] }}
                            </div>
                        </div>
                    </div>
                    <div class="fw-bolder text-light text-xxl-center fs-5">Pembinaan Kelompok Olahraga</div>
                    <div class="fw-bolder text-light text-xxl-center fs-5">Senam Lansia</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mh-400px" style="background-color: #C389D9;">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-4 text-xxl-center ">
                            <i class="bi bi-people-fill" style="font-size: 10rem; color:white"></i>
                        </div>
                        <div class="col-md-8" style="text-align: center; padding:30px 0px;">
                            <div class="fs-2hx fw-bold text-light lh-xxl ls-n2">
                                {{ $kelompok_kesjaor['total_kelompok_masyarakat'] }}
                            </div>
                        </div>
                    </div>
                    <div class="fw-bolder text-light text-xxl-center fs-5">Pembinaan Kelompok Olahraga</div>
                    <div class="fw-bolder text-light text-xxl-center fs-5">Senam Kelompok Olahraga Masyarakat</div>
                </div>
            </div>
        </div>

    </div>

    {{-- PAK --}}
    <div class="row mb-12">

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2 text-center">Pelayanan Penyakit Akibat
                                Kerja</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">

                    <div class="table-responsive mb-4">
                        <table class="table table-striped gy-7 gs-7" id="tbl_ukk">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                    <th>No.</th>
                                    <th>Diagnosa Okupasi</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pak['jumlah_pak_layan'] as $val)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $val['jenis_pak'] }}</td>
                                        <td>{{ $val['jumlah'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Pelayanan Terduga Penyakit Akibat Kerja</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">

                    <div class="table-responsive mb-4">
                        <table class="table table-striped gy-7 gs-7" id="tbl_ukk">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                    <th>No.</th>
                                    <th>Diagnosa Okupasi</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pak['jumlah_pak_terduga'] as $val)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $val['jenis_pak'] }}</td>
                                        <td>{{ $val['jumlah'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Pelayanan Rujuk Penyakit Akibat Kerja</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">

                    <div class="table-responsive mb-4">
                        <table class="table table-striped gy-7 gs-7" id="tbl_ukk">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                    <th>No.</th>
                                    <th>Diagnosa Okupasi</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pak['jumlah_pak_rujuk'] as $val)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $val['jenis_pak'] }}</td>
                                        <td>{{ $val['jumlah'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


    </div>


    {{-- Pembinaan POS UKK & Perusahaan --}}

    <div class="row mb-12">

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Pembinaan POS UKK</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div id="grafik_radial_pos_ukk" class="mh-400px"></div>
                    <div>
                        {{-- <p class="text-center fs-12 pb-12">
                            Persentase Pembinaan POS UKK
                            dari jumlah Pembentukan POS UKK <br>
                            Pembentukan POS UKK : {{ $grafik_ukk['denomerator'] }}
                            <br>
                            Pembinaan POS UKK : {{ $grafik_ukk['numerator'] }}
                        </p> --}}
                        <p class="text-center fs-12 pb-12">
                            Total Data Binaan POS UKK :{{ $grafik_ukk['numerator'] }} <br>
                            Total Data POS UKK :{{ $grafik_ukk['denomerator'] }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Pembinaan Perusahaan</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div id="grafik_radial_bina_perusahaan" class="mh-400px"></div>
                    <div>
                        {{-- <p class="text-center fs-12 pb-12">
                            Persentase Pembinaan Perusahaan
                            dari jumlah Pembentukan Perusahaan <br>
                            Pendataan Perusahaan : {{ $grafik_usaha['denomerator'] }}
                            <br>
                            Pembinaan Perusahaan : {{ $grafik_usaha['numerator'] }}
                        </p> --}}
                        <p class="text-center fs-12 pb-12">
                            Total Data Binaan Perusahaan :{{ $grafik_usaha['numerator'] }} <br>
                            Total Data Perusahaan :{{ $grafik_usaha['denomerator'] }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Kebugaran Jasmani --}}
    <div class="mb-12 col-md-12">
        <div class="card shadow-sm">
            <div class="card-header">
                <div class="card-title d-flex flex-column">
                    <div class="align-items-center">
                        <span class="fs-5 fw-bold text-dark lh-1 ls-2">Pembinaan Kebugaran Jasmani</span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="grafik_bar_KebJas" class=""></div>
            </div>
        </div>
    </div>

    {{-- Pelayanan Kesehatan Olahraga --}}
    <div class="mb-12 col-md-12">
        <div class="card shadow-sm">
            <div class="card-header">
                <div class="card-title d-flex flex-column">
                    <div class="align-items-center">
                        <span class="fs-5 fw-bold text-dark lh-1 ls-2">Pelayanan Kesehatan Olahraga</span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="grafik_bar_PelKesGa" class=""></div>
            </div>
        </div>
    </div>

@endsection


@section('js.code.private')

    {{-- Grafik Diagnosa PAK --}} 
    {{-- UNUSED --}}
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
        // var myChart = new Chart(ctx, config);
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

    {{-- Grafik Chart --}}

    <script>
        function get_grafik_posUkk() {
            var id_element = document.querySelector("#grafik_radial_pos_ukk");
            var numerator = "{{ $grafik_ukk['numerator'] }}";
            var denomerator = "{{ $grafik_ukk['denomerator'] }}";
            var persen = "{{ $grafik_ukk['persen'] }}";

            var sudahbina = parseFloat(numerator);
            var belumbina = parseFloat(denomerator-numerator);

            var options = {
                series: [persen],
                chart: {
                    height: 350,
                    type: 'radialBar',
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    radialBar: {
                        startAngle: -135,
                        endAngle: 225,
                        hollow: {
                            margin: 0,
                            size: '70%',
                            background: '#fff',
                            image: undefined,
                            imageOffsetX: 0,
                            imageOffsetY: 0,
                            position: 'front',
                            dropShadow: {
                                enabled: true,
                                top: 3,
                                left: 0,
                                blur: 4,
                                opacity: 0.24
                            }
                        },
                        track: {
                            background: '#fff',
                            strokeWidth: '67%',
                            margin: 0, // margin is in pixels
                            dropShadow: {
                                enabled: true,
                                top: -3,
                                left: 0,
                                blur: 4,
                                opacity: 0.35
                            }
                        },

                        dataLabels: {
                            show: true,
                            name: {
                                offsetY: -10,
                                show: true,
                                color: '#888',
                                fontSize: '17px'
                            },
                            value: {
                                formatter: function(val) {
                                    return val + "%";
                                },
                                color: '#111',
                                fontSize: '36px',
                                show: true,
                            }
                        }
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'dark',
                        type: 'horizontal',
                        shadeIntensity: 0.5,
                        gradientToColors: ['#ABE5A1'],
                        inverseColors: true,
                        opacityFrom: 1,
                        opacityTo: 1,
                        stops: [0, 100]
                    }
                },
                stroke: {
                    lineCap: 'round'
                },
                labels: ['Percent'],
            };

            var options2 = {
                series: [sudahbina, belumbina],
                chart: {
                    height: 350,
                    type: 'pie',
                },
                labels: ['Data Sudah Dibina', 'Data Belum Dibina'],
                colors:['#00e396', '#ff5071'],
                responsive: [{
                    // breakpoint: 480,
                    options: {
                        chart: {
                        width: 200
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            };

            var chart = new ApexCharts(id_element, options2);
            chart.render();
        }

        function get_grafik_usaha() {
            var id_element = document.querySelector("#grafik_radial_bina_perusahaan");
            var numerator = "{{ $grafik_usaha['numerator'] }}";
            var denomerator = "{{ $grafik_usaha['denomerator'] }}";
            var persen = "{{ $grafik_usaha['persen'] }}";

            var sudahbina = parseFloat(numerator);
            var belumbina = parseFloat(denomerator-numerator);

            var options = {
                series: [persen],
                chart: {
                    height: 350,
                    type: 'radialBar',
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    radialBar: {
                        startAngle: -135,
                        endAngle: 225,
                        hollow: {
                            margin: 0,
                            size: '70%',
                            background: '#fff',
                            image: undefined,
                            imageOffsetX: 0,
                            imageOffsetY: 0,
                            position: 'front',
                            dropShadow: {
                                enabled: true,
                                top: 3,
                                left: 0,
                                blur: 4,
                                opacity: 0.24
                            }
                        },
                        track: {
                            background: '#fff',
                            strokeWidth: '67%',
                            margin: 0, // margin is in pixels
                            dropShadow: {
                                enabled: true,
                                top: -3,
                                left: 0,
                                blur: 4,
                                opacity: 0.35
                            }
                        },

                        dataLabels: {
                            show: true,
                            name: {
                                offsetY: -10,
                                show: true,
                                color: '#888',
                                fontSize: '17px'
                            },
                            value: {
                                formatter: function(val) {
                                    return val + "%";
                                },
                                color: '#111',
                                fontSize: '36px',
                                show: true,
                            }
                        }
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'dark',
                        type: 'horizontal',
                        shadeIntensity: 0.5,
                        gradientToColors: ['#ABE5A1'],
                        inverseColors: true,
                        opacityFrom: 1,
                        opacityTo: 1,
                        stops: [0, 100]
                    }
                },
                stroke: {
                    lineCap: 'round'
                },
                labels: ['Percent'],
            };

            var options2 = {
                series: [sudahbina, belumbina],
                chart: {
                    height: 350,
                    type: 'pie',
                },
                labels: ['Data Sudah Dibina', 'Data Belum Dibina'],
                colors:['#00e396', '#ff5071'],
                responsive: [{
                    // breakpoint: 480,
                    options: {
                        chart: {
                        width: 200
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            };

            var chart = new ApexCharts(id_element, options2);
            chart.render();
        }

        function get_grafik_kebugaran_jasmani() {
            var id_element_1 = document.querySelector("#grafik_bar_KebJas");

            var jumlahArr = JSON.parse('<?php echo json_encode($grafik_kebjas); ?>');
            var bina_haji = '<?php echo $bina_haji; ?>';
            // console.log(bina_haji);

            var options = {
                series: [],
                chart: {
                    type: 'bar',
                    height: 350,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        horizontal: false,
                    }
                },
                dataLabels: {
                    enabled: false
                },
                xaxis: {
                    categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                },
                yaxis: {
                    title: {
                        text: 'Jumlah Orang Diperiksa'
                    }
                },
            };

            var chart1 = new ApexCharts(id_element_1, options);
            chart1.render();

            for (let i in jumlahArr) {
                chart1.appendSeries({
                    name: i,
                    data: jumlahArr[i]
                });
            }

            if (bina_haji == 0) {
                chart1.hideSeries('Haji')
            }
        }

        function get_grafik_kesehatan_olahraga() {
            var id_element_1 = document.querySelector("#grafik_bar_PelKesGa");

            var jumlahArr = JSON.parse('<?php echo json_encode($grafik_pel_kesga); ?>');
            // console.log(bina_haji);

            var options = {
                series: [],
                chart: {
                    type: 'bar',
                    height: 350,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        horizontal: false,
                    }
                },
                dataLabels: {
                    enabled: false
                },
                xaxis: {
                    categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                },
                yaxis: {
                    title: {
                        text: 'Jumlah'
                    }
                },
            };

            var chart1 = new ApexCharts(id_element_1, options);
            chart1.render();

            for (let index in jumlahArr) {
                var spIndex = index.split('_');
                var name_series = spIndex[0]+' '+spIndex[1];
                chart1.appendSeries({
                    name: name_series,
                    data: jumlahArr[index]
                });
            }
        }

        get_grafik_posUkk();
        get_grafik_usaha();
        get_grafik_kebugaran_jasmani();
        get_grafik_kesehatan_olahraga();
    </script>

    {{-- ALL DATA --}}

    <script>
        $('#btn_tahun').on('click', function(e) {
            get_list_ukk();
        });
    </script>

@endsection
