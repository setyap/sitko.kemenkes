@extends('backend.parts.master')

@section('app.title', Str::title('Selamat Datang'))

@section('content')
    <div class="card card-flush shadow-sm">
        <div class="card-header">
            <h3 class="card-title">Selamat Datang Provinsi</h3>
        </div>
    </div>

    <br>

    {{-- Leveling --}}
    <div class="row g-5 mb-4">

        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body bg-danger">
                    <div class="fs-2hx fw-bold text-dark text-xxl-center lh-xxl ls-n2" style="color: black;">GRADE 1 </div>
                    <div class="fw-bolder text-white-700 text-xxl-center fs-5" style="color: white;">Grading Kesehatan Kerja</div>
                </div>
            </div>
        </div>


        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body bg-danger">
                    <div class="fs-2hx fw-bold text-dark text-xxl-center lh-xxl ls-n2" style="color: black;">GRADE 1 </div>
                    <div class="fw-bolder text-white-700 text-xxl-center fs-5" style="color: white;">Grading Kesehatan Olahraga</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header" style="justify-content: center">
                    <h3 class="card-title">KAB/KOTA MELAKSANAKAN KESEHATAN KERJA</h3>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <label for="" class="col-md-6">Jumlah Total Kabupaten/Kota</label>
                        <div class="col-md-6">
                            <p>6</p>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-md-6">Jumlah Memenuhi</label>
                        <div class="col-md-6">
                            <p>0</p>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped gy-7 gs-7">
                            <thead>
                                <tr class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                    <th>No</th>
                                    <th>Nama Kota/Kabupaten</th>
                                    <th>Status</th>
                                    <th>Verifikasi Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $data = 6;
                                $no = 1;
                                for ($i=0; $i < $data; $i++) {?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td><a href="">KOTA ADM. JAKARTA BARAT</a></td>
                                    <td>Belum Memenuhi</td>
                                    <td><label class="form-check form-check-label">
                                            <input class="form-check-input" type="checkbox" value="">
                                        </label></td>
                                </tr>
                                <?php $no++;}?>
                                {{-- <tr>
                                    <td>1</td>
                                    <td><a href="">KOTA ADM. JAKARTA BARAT</a></td>
                                    <td>Belum Memenuhi</td>
                                    <td><label class="form-check form-check-label">
                                        <input class="form-check-input" type="checkbox" value="" >
                                    </label></td>
                                </tr> --}}
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-lg-4">
                            <button class="form-control btn btn-primary btn-sm" type="button">Verifikasi</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header" style="justify-content: center">
                    <h3 class="card-title">KAB/KOTA MELAKSANAKAN KESEHATAN OLAHRAGA</h3>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <label for="" class="col-md-6">Jumlah Total Kabupaten/Kota</label>
                        <div class="col-md-6">
                            <p>6</p>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-md-6">Jumlah Memenuhi</label>
                        <div class="col-md-6">
                            <p>0</p>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped gy-7 gs-7">
                            <thead>
                                <tr class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                    <th>No</th>
                                    <th>Nama Kota/Kabupaten</th>
                                    <th>Status</th>
                                    <th>Verifikasi Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $data = 6;
                                $no = 1;
                                for ($i=0; $i < $data; $i++) {?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td><a href="">KOTA ADM. JAKARTA BARAT</a></td>
                                    <td>Belum Memenuhi</td>
                                    <td><label class="form-check form-check-label">
                                            <input class="form-check-input" type="checkbox" value="">
                                        </label></td>
                                </tr>
                                <?php $no++;}?>
                                {{-- <tr>
                                    <td>1</td>
                                    <td><a href="">KOTA ADM. JAKARTA BARAT</a></td>
                                    <td>Belum Memenuhi</td>
                                    <td><label class="form-check form-check-label">
                                        <input class="form-check-input" type="checkbox" value="" >
                                    </label></td>
                                </tr> --}}
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-lg-4">
                            <button class="form-control btn btn-primary btn-sm" type="button">Verifikasi</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="justify-content: center">
                    <h2 class="card-title">Capaian Provinsi Melaksanakan
                        Kesehatan Kerja 2022</h2>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="kt_amcharts_1"></canvas>
                    </div>
                    <h2 class="text-center">(0 Kabupaten/Kota)</h2>
                    <h2 class="text-center">Minimal 30% Puskesmas di wilayah kerja kabupaten/kota melaksanakan kesehatan
                        kerja</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="justify-content: center">
                    <h2 class="card-title">Capaian Provinsi Melaksanakan
                        Kesehatan Olahraga 2022</h2>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="kt_amcharts_2"></canvas>
                    </div>
                    <h2 class="text-center">(0 Kabupaten/Kota)</h2>
                    <h2 class="text-center">Minimal 30% Puskesmas di kabupaten/kota melaksanakan kesehatan olahraga</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <canvas id="kt_chartjs_5" class="mh-400px"></canvas>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped gy-7 gs-7">
                        <thead class=" text-center">
                            <tr
                                class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200"style="vertical-align: middle;">
                                <th rowspan="2">Indikator Output</th>
                                <th colspan="2">2020</th>
                                <th colspan="2">2021</th>
                                <th colspan="2">2022</th>
                                <th colspan="2">2023</th>
                                <th colspan="2">2024</th>
                            </tr>
                            <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                <th>Target</th>
                                <th>Pencapaian</th>
                                <th>Target</th>
                                <th>Pencapaian</th>
                                <th>Target</th>
                                <th>Pencapaian</th>
                                <th>Target</th>
                                <th>Pencapaian</th>
                                <th>Target</th>
                                <th>Pencapaian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Jumlah tempat kerja yang melaksanakan kesehatan kerja</td>
                                <td>75.000</td>
                                <td>0</td>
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
                                <td>Jumlah instansi pemerintah yang melakukan pengukuran Kebugaran Jasmani</td>
                                <td>2.200</td>
                                <td>554</td>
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
                                <td>Persentase jemaah haji yang diukur kebugaran jasmaninya</td>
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
                                <td>Jumlah kelompok masyarakat yang melaksanakan aktivitas fisik</td>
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
                        text: 'Capaian Kerja & Kesjor Kabupaten/Kota',
                        padding: {
                            bottom: 30
                        },
                        font: {
                            size: 20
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
