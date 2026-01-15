@extends('backend.parts.master')

@section('app.title', Str::title('Selamat Datang'))

@section('content')
    <div class="card card-flush shadow-sm">
        <div class="card-header">
            <h3 class="card-title">Selamat Datang Operator Pusat</h3>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-lg-2 col-4">
                <div class="small-box bg-primary"
                    style="border-radius: 10px;padding-left:10px;position: relative;left:8px;height: 100%;">
                    <div style="padding: 10px">
                        <h4 style="text-align: center;">2020</h4>
                        <h6 style="text-align: center;">Target Kesja: 308</h6>
                        <h6 style="text-align: center;">Target Kesjor: 308</h6>
                        <hr style="width:90%">
                        <p style="text-align: center;">Capaian Kesja <br>
                            12.3%
                            (63)
                        </p>
                        <p style="text-align: center;">Capaian Kesjor <br>
                            5.4%
                            (28)
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-4">
                <div class="small-box bg-primary"
                    style="border-radius: 10px;padding-left:10px;position: relative;left:8px;height: 100%;">
                    <div style="padding: 10px">
                        <h4 style="text-align: center;">2021</h4>
                        <h6 style="text-align: center;">Target Kesja: 334</h6>
                        <h6 style="text-align: center;">Target Kesjor: 334</h6>
                        <hr style="width:90%">
                        <p style="text-align: center;">Capaian Kesja <br>
                            25.3%
                            (130)
                        </p>
                        <p style="text-align: center;">Capaian Kesjor <br>
                            14.4%
                            (74)
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-4">
                <div class="small-box bg-primary"
                    style="border-radius: 10px;padding-left:10px;position: relative;left:8px;height: 100%;">
                    <div style="padding: 10px">
                        <h4 style="text-align: center;">2022</h4>
                        <h6 style="text-align: center;">Target Kesja: 360</h6>
                        <h6 style="text-align: center;">Target Kesjor: 360</h6>
                        <hr style="width:90%">
                        <p style="text-align: center;">Capaian Kesja <br>
                            20.0%
                            (103)
                        </p>
                        <p style="text-align: center;">Capaian Kesjor <br>
                            12.8%
                            (66)
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-4">
                <div class="small-box bg-primary"
                    style="border-radius: 10px;padding-left:10px;position: relative;left:8px;height: 100%;">
                    <div style="padding: 10px">
                        <h4 style="text-align: center;">2023</h4>
                        <h6 style="text-align: center;">Target Kesja: 385</h6>
                        <h6 style="text-align: center;">Target Kesjor: 385</h6>
                        <hr style="width:90%">
                        <p style="text-align: center;">Capaian Kesja <br>
                            0.0%
                            (0)
                        </p>
                        <p style="text-align: center;">Capaian Kesjor <br>
                            0.0%
                            (0)
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-4">
                <div class="small-box bg-primary"
                    style="border-radius: 10px;padding-left:10px;position: relative;left:8px;height: 100%;">
                    <div style="padding: 12px">
                        <h4 style="text-align: center;">2024</h4>
                        <h6 style="text-align: center;">Target Kesja: 411</h6>
                        <h6 style="text-align: center;">Target Kesjor: 411</h6>
                        <hr style="width:90%">
                        <p style="text-align: center;">Capaian Kesja <br>
                            0.0%
                            (0)
                        </p>
                        <p style="text-align: center;">Capaian Kesjor <br>
                            0.0%
                            (0)
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Diagram Speedo --}}
    <div class="row mt-5">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="justify-content: center">
                    <h2 class="card-title">Capaian Nasional Kabupaten/Kota Melaksanakan
                        Kesehatan Kerja 2022</h2>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="kt_amcharts_1"></canvas>
                    </div>
                    <h2 class="text-center">(0 Kabupaten/Kota)</h2>
                    <h2 class="text-center">Kabupaten/Kota Melaksanakan Kesehatan Kerja</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="justify-content: center">
                    <h2 class="card-title">Capaian Nasional Kabupaten/Kota Melaksanakan
                        Kesehatan Olahraga 2022</h2>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="kt_amcharts_2"></canvas>
                    </div>
                    <h2 class="text-center">(0 Kabupaten/Kota)</h2>
                    <h2 class="text-center">Kabupaten/Kota Melaksanakan Kesehatan Olahraga</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="card shadow-sm">
            {{-- <div class="card-header" style="justify-content: center">
                <h2 class="card-title">Grafik Capaian Kerja &
                    Kesjor Per Provinsi</h2>
            </div> --}}
            <div class="card-body">
                <canvas id="kt_chartjs_5" class="mh-400px"></canvas>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="col-md-12">
        <div class="mt-4 col-md-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Grafik Capaian Kerja &
                                Kesjor Per Provinsi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel-2 --}}
    <div class="row">

        {{-- PROVINSI MELAKSANAKAN KESEHATAN KERJA --}}
        <div class="col-md-6">
            <div class="card card-flush shadow-sm mt-5">
                <div class="card-header">
                    <h3 class="card-title" style="padding-top: 10px">PROVINSI MELAKSANAKAN KESEHATAN KERJA</h3>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <label for="" class="col-md-6">Jumlah Total Kabupaten/Kota</label>
                        <div class="col-md-6">
                            <p>34</p>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-md-6">Jumlah Memenuhi</label>
                        <div class="col-md-6">
                            <p>27</p>
                        </div>
                    </div>
                    <div class="table-responsive mb-4">
                        <table class="table table-striped gy-7 gs-7">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                    <th class="min-w-50px">No.</th>
                                    <th class="min-w-200px">Nama Provinsi</th>
                                    <th class="min-w-100px">Status</th>
                                    <th class="min-w-100px">Verifikasi Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1.</td>
                                    <td>ACEH </td>
                                    <td>GRADE 3</td>
                                    <td><input class="form-check-input" type="checkbox" value="1"
                                            id="flexCheckDefault" />
                                    </td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr>
                                    <td>2.</td>
                                    <td>ACEH </td>
                                    <td>GRADE 3</td>
                                    <td><input class="form-check-input" type="checkbox" value="1"
                                            id="flexCheckDefault" />
                                    </td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr>
                                    <td>3.</td>
                                    <td>ACEH </td>
                                    <td>GRADE 3</td>
                                    <td><input class="form-check-input" type="checkbox" value="1"
                                            id="flexCheckDefault" />
                                    </td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr>
                                    <td>4.</td>
                                    <td>ACEH </td>
                                    <td>GRADE 3</td>
                                    <td><input class="form-check-input" type="checkbox" value="1"
                                            id="flexCheckDefault" />
                                    </td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr>
                                    <td>5.</td>
                                    <td>ACEH </td>
                                    <td>GRADE 3</td>
                                    <td><input class="form-check-input" type="checkbox" value="1"
                                            id="flexCheckDefault" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-lg-3">
                        <button class="form-control btn btn-primary btn-sm pura2" type="button">Verifikasi</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- PROVINSI MELAKSANAKAN KESEHATAN OLAHRAGA --}}
        <div class="col-md-6">
            <div class="card card-flush shadow-sm mt-5">
                <div class="card-header">
                    <h3 class="card-title" style="padding-top: 10px">PROVINSI MELAKSANAKAN KESEHATAN OLAHRAGA</h3>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <label for="" class="col-md-6">Jumlah Total Kabupaten/Kota</label>
                        <div class="col-md-6">
                            <p>34</p>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-md-6">Jumlah Memenuhi</label>
                        <div class="col-md-6">
                            <p>4</p>
                        </div>
                    </div>
                    <div class="table-responsive mb-4">
                        <table class="table table-striped gy-7 gs-7">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                    <th class="min-w-50px">No.</th>
                                    <th class="min-w-200px">Nama Provinsi</th>
                                    <th class="min-w-100px">Status</th>
                                    <th class="min-w-100px">Verifikasi Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1.</td>
                                    <td>ACEH </td>
                                    <td>GRADE 3</td>
                                    <td><input class="form-check-input" type="checkbox" value="1"
                                            id="flexCheckDefault" />
                                    </td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr>
                                    <td>2.</td>
                                    <td>ACEH </td>
                                    <td>GRADE 3</td>
                                    <td><input class="form-check-input" type="checkbox" value="1"
                                            id="flexCheckDefault" />
                                    </td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr>
                                    <td>3.</td>
                                    <td>ACEH </td>
                                    <td>GRADE 3</td>
                                    <td><input class="form-check-input" type="checkbox" value="1"
                                            id="flexCheckDefault" />
                                    </td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr>
                                    <td>4.</td>
                                    <td>ACEH </td>
                                    <td>GRADE 3</td>
                                    <td><input class="form-check-input" type="checkbox" value="1"
                                            id="flexCheckDefault" />
                                    </td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr>
                                    <td>5.</td>
                                    <td>ACEH </td>
                                    <td>GRADE 3</td>
                                    <td><input class="form-check-input" type="checkbox" value="1"
                                            id="flexCheckDefault" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-lg-3">
                        <button class="form-control btn btn-primary btn-sm pura2" type="button">Verifikasi</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="col-md-12">
        <div class="mt-4 col-md-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <button class="form-control btn btn-success btn-sm pura2" type="button">Export Excel</button>
                            {{-- <span class="fs-5 fw-bold text-dark lh-1 ls-2">Created with Highcharts 8.1.0Capaian Kerja &
                                Kesjor Per Provinsi</span> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- tabel-3 --}}
    <div class="card card-flush shadow-sm mt-5">
        <div class="table-responsive">
            <table class="table table-hover table-rounded table-striped border gy-7 gs-7" style="padding: 15px;">
                <thead class=" text-center">
                    <tr class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200"
                        style="vertical-align: middle;">
                        <th rowspan="2" width="200" class="text-center">Indikator Output</th>
                        <th colspan="2" width="200" class="text-center">2020</th>
                        <th colspan="2" width="200" class="text-center">2021</th>
                        <th colspan="2" width="200" class="text-center">2022</th>
                        <th colspan="2" width="200" class="text-center">2023</th>
                        <th colspan="2" width="200" class="text-center">2024</th>
                    </tr>
                    <tr>
                        <td>Target</td>
                        <td>Pencapaian</td>
                        <td>Target</td>
                        <td>Pencapaian</td>
                        <td>Target</td>
                        <td>Pencapaian</td>
                        <td>Target</td>
                        <td>Pencapaian</td>
                        <td>Target</td>
                        <td>Pencapaian</td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Jumlah tempat
                            kerja yang
                            melaksanakan
                            kesehatan kerja</td>
                        <td>75.000</td>
                        <td>91,673</td>
                        <td>125.000</td>
                        <td></td>
                        <td>150.000</td>
                        <td></td>
                        <td>175.000</td>
                        <td></td>
                        <td>200.000</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Jumlah instansi
                            pemerintah yang
                            melakukan
                            pengukuran
                            Kebugaran
                            Jasmani</td>
                        <td>2.200</td>

                        <td>22,017</td>
                        <td>3600</td>
                        <td></td>
                        <td>4.400</td>
                        <td></td>
                        <td>5.100</td>
                        <td></td>
                        <td>5.800</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Persentase
                            jemaah haji
                            yang diukur
                            kebugaran
                            jasmaninya</td>
                        <td>70</td>

                        <td></td>
                        <td>75</td>
                        <td></td>
                        <td>80</td>
                        <td></td>
                        <td>80</td>
                        <td></td>
                        <td>80</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Jumlah
                            kelompok
                            masyarakat
                            yang
                            melaksanakan
                            aktivitas fisik</td>
                        <td>10.000</td>
                        <td></td>
                        <td>20.000</td>
                        <td></td>
                        <td>30.000</td>
                        <td></td>
                        <td>40.000</td>
                        <td></td>
                        <td>50.000</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

@section('js.code.private')
    <script>
        var ctx = document.getElementById('kt_amcharts_1');

        var data = {
            labels: ["Red", "Orange", "Green"],
            datasets: [{
                label: 'weekly',
                data: [34, 33, 33],
                backgroundColor: [
                    'rgba(231, 76, 60, 1)',
                    'rgba(255, 164, 46, 1)',
                    'rgba(46, 204, 113, 1)'
                ],
                needleValue: 25,
                borderColor: 'white',
                borderWidth: 2,
                cutout: '75%',
                circumference: 180,
                rotation: 270,
            }]
        };

        //gauge needle
        var gaugeNeedle = {
            id: 'gaugeNeedle',
            afterDatasetDraw(chart, args, options) {
                var {
                    ctx,
                    config,
                    data,
                    chartArea: {
                        top,
                        bottom,
                        left,
                        right,
                        width,
                        height
                    }
                } = chart;

                ctx.save();
                var needleValue = data.datasets[0].needleValue;
                var dataTotal = data.datasets[0].data.reduce((a, b) => a + b, 0);
                var angel = Math.PI + (1 / dataTotal * needleValue * Math.PI);
                // console.log(ctx.canvas.offsetTop);
                // console.log(height);

                var cx = width / 2;
                var cy = chart._metasets[0].data[0].y;

                // needle
                ctx.translate(cx, cy);
                ctx.rotate(angel);
                ctx.beginPath();
                ctx.moveTo(0, -2);
                ctx.lineTo(250, 0);
                ctx.lineTo(0, 2);
                ctx.fillStyle = '##800000';
                ctx.fill();
                ctx.restore();

                // needle dot
                // ctx.translate(-cx, -cy)
                ctx.beginPath();
                ctx.arc(cx, cy, 5, 0, 10);
                ctx.fill();
                ctx.restore();

                ctx.font = '50px Helvetica';
                ctx.fillStyle = '##800000';
                ctx.fillText(needleValue + "%", cx, cy + 50);
                ctx.textAlign = 'center';
                ctx.restore();

            }
        }

        var config = {
            type: 'doughnut',
            data,
            options: {
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        yAlign: 'bottom',
                        displayColors: false,
                    }
                }
            },
            plugins: [gaugeNeedle]
        }

        var myChart = new Chart(ctx, config);
    </script>

    <script>
        var ctx = document.getElementById('kt_amcharts_2');

        var data = {
            labels: ["Red", "Orange", "Green"],
            datasets: [{
                label: 'weekly',
                data: [34, 33, 33],
                backgroundColor: [
                    'rgba(231, 76, 60, 1)',
                    'rgba(255, 164, 46, 1)',
                    'rgba(46, 204, 113, 1)'
                ],
                needleValue: 25,
                borderColor: 'white',
                borderWidth: 2,
                cutout: '75%',
                circumference: 180,
                rotation: 270,
            }]
        };

        //gauge needle
        var gaugeNeedle = {
            id: 'gaugeNeedle',
            afterDatasetDraw(chart, args, options) {
                var {
                    ctx,
                    config,
                    data,
                    chartArea: {
                        top,
                        bottom,
                        left,
                        right,
                        width,
                        height
                    }
                } = chart;

                ctx.save();
                var needleValue = data.datasets[0].needleValue;
                var dataTotal = data.datasets[0].data.reduce((a, b) => a + b, 0);
                var angel = Math.PI + (1 / dataTotal * needleValue * Math.PI);
                // console.log(ctx.canvas.offsetTop);
                // console.log(height);

                var cx = width / 2;
                var cy = chart._metasets[0].data[0].y;

                // needle
                ctx.translate(cx, cy);
                ctx.rotate(angel);
                ctx.beginPath();
                ctx.moveTo(0, -2);
                ctx.lineTo(250, 0);
                ctx.lineTo(0, 2);
                ctx.fillStyle = '##800000';
                ctx.fill();
                ctx.restore();

                // needle dot
                // ctx.translate(-cx, -cy)
                ctx.beginPath();
                ctx.arc(cx, cy, 5, 0, 10);
                ctx.fill();
                ctx.restore();

                ctx.font = '50px Helvetica';
                ctx.fillStyle = '##800000';
                ctx.fillText(needleValue + "%", cx, cy + 50);
                ctx.textAlign = 'center';
                ctx.restore();

            }
        }

        var config = {
            type: 'doughnut',
            data,
            options: {
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        yAlign: 'bottom',
                        displayColors: false,
                    }
                }
            },
            plugins: [gaugeNeedle]
        }

        var myChart = new Chart(ctx, config);
    </script>

    <script>
        //bar chart
        var ctx = document.getElementById('kt_chartjs_5');

        // Chart labels
        var labels = ['KAB. ADM. KEP. SERIBU', 'KOTA ADM. JAKARTA PUSAT', 'KOTA ADM. JAKARTA BARAT',
            'KOTA ADM. JAKARTA TIMUR',
            'KOTA ADM. JAKARTA UTARA', 'KOTA ADM. JAKARTA SELATAN'
        ];

        // Chart data
        var data = {
            labels: labels,
            datasets: [{
                label: 'Total Puskesmas',
                data: [10, 5, 23, 9, 14, 20],
                backgroundColor: 'rgb(0, 0, 225)',
            }, {
                label: 'Capaian Kesja',
                data: [11, 24, 6, 7, 15, 19],
                backgroundColor: 'rgb(1, 1, 1)',
            }, {
                label: 'Capaian Kesjor',
                data: [5, 2, 14, 21, 6, 9],
                backgroundColor: 'rgb(0, 168, 0)',
            }]
        };

        // Chart config
        var config = {
            type: 'bar',
            data: data,
            options: {
                plugins: {
                    title: {
                        display: true,
                        text: 'Capaian Kerja & Kesjor Per Provinsi',
                        padding: {
                            bottom: 30
                        },
                        font: {
                            size: 14
                        }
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
                    y: {
                        title: {
                            display: true,
                            text: 'Jumlah'
                        }
                    }
                },

            }
        };

        // Init ChartJS -- for more info, please visit: https://www.chartjs.org/docs/latest/
        var myChart = new Chart(ctx, config);
    </script>
@endsection

@endsection
