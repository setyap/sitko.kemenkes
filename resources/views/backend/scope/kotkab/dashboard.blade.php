@extends('backend.parts.master')

@section('app.title', Str::title('Selamat Datang'))

@section('content')
    <?php
    $tahun = $_GET['tahun'] ?? date('Y');
    ?>

    <div class="card card-flush shadow-sm mb-4">
        <div class="card-header">
            <h3 class="card-title">Selamat Datang {{ Str::title($profile->nama) }}</h3>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <form method="GET" action="{{ route('kotkab.index') }}">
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
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="justify-content: center">
                    <h2 class="card-title">Puskesmas Melaksanakan Kesehatan
                        Kerja</h2>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="kt_amcharts_1"></canvas>
                    </div>
                    {{-- <h2 class="text-center">(0 Puskesmas)</h2> --}}
                    {{-- <h2 class="text-center">Minimal 30% Puskesmas di wilayah kerja kabupaten/kota melaksanakan kesehatan
                        kerja</h2> --}}
                    <h2 class="text-center">{{ $dashboard['count_kesja'] }} Puskesmas dari total {{ $dashboard['count'] }}
                        puskesmas di wilayah {{ Str::title($profile->nama) }}
                        melaksanakan kesehatan kerja</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header" style="justify-content: center">
                    <h2 class="card-title">Puskesmas Melaksanakan Kesehatan
                        Olahraga</h2>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="kt_amcharts_2"></canvas>
                    </div>
                    {{-- <h2 class="text-center">(0 Puskesmas)</h2>
                    <h2 class="text-center">Minimal 30% Puskesmas di kabupaten/kota melaksanakan kesehatan olahraga</h2> --}}
                    <h2 class="text-center">{{ $dashboard['count_kesjor'] }} Puskesmas dari total {{ $dashboard['count'] }}
                        puskesmas di wilayah {{ Str::title($profile->nama) }}
                        melaksanakan kesehatan olahraga</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Puskesmas --}}
    <div class="card card-flush shadow-sm mt-5">
        <div class="card-header">
            <h3 class="card-title">Daftar Puskesmas Melaksanakan Kesehatan Kerja Dan Olahraga</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive mb-4">
                <table class="table table-striped gy-7 gs-7" id="tbl_pkm">
                    <thead>
                        <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                            <th>No.</th>
                            <th>Nama Fasyankes</th>
                            <th>Level Kesehatan Kerja</th>
                            <th>Level Kesehatan Olahraga</th>
                            {{-- <th>Verifikasi</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dashboard['list'] as $val)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $val['nama_fasyankes'] }}</td>
                                <td>@php
                                    if ($val['lvl_kesja'] <= 0) {
                                        echo 'Belum Memenuhi';
                                    } else {
                                        echo 'Level ' . $val['lvl_kesja'];
                                    }
                                @endphp</td>
                                <td>@php
                                    if ($val['lvl_kesjor'] <= 0) {
                                        echo 'Belum Memenuhi';
                                    } else {
                                        echo 'Level ' . $val['lvl_kesjor'];
                                    }
                                @endphp</td>
                                {{-- <td><input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" />
                                </td> --}}
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="row" hidden>
                <div class="col-lg-10">
                    <div class="form-check form-check-custom form-check-solid">
                        <input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" />
                        <label class="form-check-label" for="flexCheckDefault">
                            Check All
                        </label>
                    </div>
                </div>
                <div class="col-lg-2">
                    <button class="form-control btn btn-primary btn-sm pura2" type="button">Verifikasi</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Kelompok Olahraga Binaan & Tempat Kerja Sehat --}}
    <div class="row mt-5">

        {{-- Kelompok Olahraga Binaan --}}
        <div class="col-md-6">
            <div class="card shadow-sm bg-warning" style="height:100%;">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Kelompok Olahraga Binaan</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="m-portlet__body text-center" style="padding-top:30px;">
                        <h1>{{ $kelompok_olahraga['jumlah_kelompok_bina'] }}</h1>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tempat Kerja Sehat --}}
        <div class="col-md-6">
            <div class="card shadow-sm bg-warning" style="height:100%;">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Tempat Kerja Sehat</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="m-portlet__body text-center" style="padding-top:30px;">
                        <h1>{{ $bina_kerja['pembinaan'] }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Calon Haji yang dibina & Jumlah Pos UKK --}}
    <div class="row mt-5">

        {{-- Calon Haji yang dibina --}}
        <div class="col-md-6">
            <div class="card shadow-sm bg-warning" style="height:100%;">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Calon Haji yang dibina</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="m-portlet__body text-center" style="padding-top:30px;">
                        <h1>{{ $pemb_haji['jumlah_calon_haji'] }}</h1>
                        <h1>( {{ $pemb_haji['total_puskesmas'] }} Puskesmas )</h1>
                    </div>
                </div>
            </div>
        </div>

        {{-- Jumlah Pos UKK --}}
        <div class="col-md-6">
            <div class="card shadow-sm bg-warning" style="height:100%;">
                <div class="card-header">
                    <div class="card-title d-flex flex-column">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark lh-1 ls-2">Jumlah Pos UKK</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="m-portlet__body text-center" style="padding-top:30px;">
                        <h1>{{ $pos_ukk['count'] }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Pos UKK --}}
    <div class="card card-flush shadow-sm mt-5">
        <div class="card-header">
            <h3 class="card-title">Persebaran Pos UKK</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive mb-4">
                <table class="table table-striped gy-7 gs-7" id="tbl_ukk">
                    <thead>
                        <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                            <th class="min-w-50px">No.</th>
                            <th class="min-w-300px">Pos UKK</th>
                            <th class="min-w-300px">Nama Puskesmas</th>
                            <th class="min-w-100px">Kecamatan</th>
                            <th class="min-w-100px">Jenis Usaha</th>
                            <th class="min-w-100px">Jumlah Anggota</th>
                            <th class="min-w-100px">Jumlah Kader</th>
                            <th class="min-w-100px">Resiko Kesehatan</th>
                            <th class="min-w-100px">Tahun Pembentukan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pos_ukk['list'] as $val)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $val['nama_ukk'] }}</td>
                                <td>{{ $val['nama_fasyankes'] }}</td>
                                <td>{{ $val['nama'] }}</td>
                                <td>{{ $val['sektor_jenis_usaha'] }}</td>
                                <td>{{ $val['jumlah_anggota'] }}</td>
                                <td>{{ $val['jumlah_kader'] }}</td>
                                <td>{{ $val['potensi_risiko'] }}</td>
                                <td>{{ $val['tanggal_pembentukan'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@section('js.code.private')
    <script>
        var ctx = document.getElementById('kt_amcharts_1');
        var total = {{ $dashboard['count'] }};
        var total_kesja = {{ $dashboard['count_kesja'] }};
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
        var total = {{ $dashboard['count'] }};
        var total_kesjor = {{ $dashboard['count_kesjor'] }};
        var percent = ((total_kesjor / total) * 100).toFixed(2);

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
        $(document).ready(function() {
            $('#tbl_pkm').DataTable({
                pageLength: 5,
                lengthMenu: [
                    [5, 10, 20, 100],
                    [5, 10, 20, 100]
                ]
            });
            $('#tbl_ukk').DataTable({
                pageLength: 5,
                lengthMenu: [
                    [5, 10, 20, 100],
                    [5, 10, 20, 100]
                ]
            });
        });
    </script>
@endsection

@endsection
