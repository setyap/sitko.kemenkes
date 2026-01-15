@extends('backend.parts.master')

@section('app.title', Str::title('Selamat Datang'))

@section('content')
    <?php
    $tahun = $_GET['tahun'] ?? date('Y');
    ?>
    <div class="card card-flush shadow-sm mb-4">
        <div class="card-header">
            <h3 class="card-title">Selamat Datang Operator Pusat</h3>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <form method="GET" action="{{ route('pusat.index') }}">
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

    {{-- Diagram Speedo --}}
    <div class="row mt-5">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="justify-content: center">
                    <h2 class="card-title">Capaian Nasional Puskesmas Melaksanakan
                        Kesehatan Kerja {{ $tahun }}</h2>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="kt_amcharts_1"></canvas>
                    </div>
                    {{-- <h2 class="text-center">(0 Puskesmas)</h2>
                    <h2 class="text-center">Puskesmas Melaksanakan Kesehatan Kerja</h2> --}}
                    <h2 class="text-center">{{ $dashboard['all_kesja'] }} Puskesmas Dari Total
                        {{ $dashboard['all_pkm'] }}
                        Puskesmas
                        Melaksanakan Kesehatan Kerja</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="justify-content: center">
                    <h2 class="card-title">Capaian Nasional Puskesmas Melaksanakan
                        Kesehatan Olahraga {{ $tahun }}</h2>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="kt_amcharts_2"></canvas>
                    </div>
                    {{-- <h2 class="text-center">(0 Puskesmas)</h2>
                    <h2 class="text-center">Puskesmas Melaksanakan Kesehatan Olahraga</h2> --}}
                    <h2 class="text-center">{{ $dashboard['all_kesjor'] }} Puskesmas Dari Total
                        {{ $dashboard['all_pkm'] }}
                        Puskesmas
                        Melaksanakan Kesehatan Olahraga</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <canvas id="kt_chartjs_5" class="mh-400px"></canvas>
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
                    <div class="table-responsive">
                        <table class="table table-striped gy-7 gs-7" id="tbl_kesjor">
                            <thead>
                                <tr class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                    <th>No</th>
                                    <th>Nama Provinsi</th>
                                    <th>Jumlah Memenuhi</th>
                                    <th>Jumlah Tidak Memenuhi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dashboard['list'] as $val)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $val['nama'] }}</td>
                                        <td>{{ $val['count_kesja'] }}</td>
                                        <td>{{ $val['count'] - $val['count_kesja'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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
                    <div class="table-responsive">
                        <table class="table table-striped gy-7 gs-7" id="tbl_kesjor">
                            <thead>
                                <tr class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                    <th>No</th>
                                    <th>Nama Provinsi</th>
                                    <th>Jumlah Memenuhi</th>
                                    <th>Jumlah Tidak Memenuhi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dashboard['list'] as $val)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $val['nama'] }}</td>
                                        <td>{{ $val['count_kesjor'] }}</td>
                                        <td>{{ $val['count'] - $val['count_kesjor'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@section('js.code.private')
    <script>
        $(document).ready(function() {
            $('#tbl_kesjor, #tbl_kesja').DataTable({
                pageLength: 10,
                lengthMenu: [
                    [10, 20, 100],
                    [10, 20, 100]
                ]
            });
        });
    </script>

    <script>
        var ctx = document.getElementById('kt_amcharts_1');
        var total = {{ $dashboard['all_pkm'] }};
        var total_kesja = {{ $dashboard['all_kesja'] }};
        var percent = ((total_kesja / total) * 100).toFixed(2);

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
                needleValue: percent,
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
        var total = {{ $dashboard['all_pkm'] }};
        var total_kesja = {{ $dashboard['all_kesjor'] }};
        var percent = ((total_kesja / total) * 100).toFixed(2);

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
                needleValue: percent,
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
        var labels = [];
        var data_count = [];
        var data_kesja = [];
        var data_kesjor = [];
        var list_arr = <?= json_encode($dashboard['list']) ?>;

        for (var i = 0; i < list_arr.length; i++) {
            var value = list_arr[i];
            var nama = value['nama'];
            var count = value['count'];
            var count_kesja = value['count_kesja'];
            var count_kesjor = value['count_kesjor'];

            labels.push(nama);
            data_count.push(count);
            data_kesja.push(count_kesja);
            data_kesjor.push(count_kesjor);
        }

        // Chart data
        var data = {
            labels: labels,
            datasets: [{
                label: 'Total Puskesmas',
                data: data_count,
                backgroundColor: 'rgb(0, 0, 225)',
            }, {
                label: 'Capaian Kesja',
                data: data_kesja,
                backgroundColor: 'rgb(1, 1, 1)',
            }, {
                label: 'Capaian Kesjor',
                data: data_kesjor,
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
