@extends('backend.parts.master')

@section('app.title', Str::title('Selamat Datang'))

@section('content')
    <div class="card card-flush shadow-sm">
        <div class="card-header">
            <h3 class="card-title">SELAMAT DATANG KOTA ADM. JAKARTA PUSAT</h3>
        </div>
    </div>

    <br>

    <div class="card shadow-sm mb-4">
        <div class="card-body row">
            <div class="col-sm-5">
                <select name="tahun" id="tahun" class="form-select">
                    <option value="2022">2022</option>
                    <option value="2021">2021</option>
                    <option value="2020">2020</option>
                    <option value="2019">2019</option>
                    <option value="2018">2018</option>
                    <option value="2017">2017</option>
                </select>
            </div>
            <div class="col-sm-5">
                <select name="bulan" id="bulan" class="form-select">
                    <option value="1">Januari</option>
                    <option value="2">Pebruari</option>
                    <option value="3">Maret</option>
                    <option value="4">April</option>
                    <option value="5">Mei</option>
                    <option value="6">Juni</option>
                    <option value="7">Juli</option>
                    <option value="8">Agustus</option>
                    <option value="9">September</option>
                    <option value="10" selected>Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select>
            </div>
            <div class="col-sm-2">
                <button type="submit" class="btn btn-primary me-5" style="width: 100%;">Cari</button>
            </div>
        </div>
    </div>

    {{-- Leveling --}}
    <div class="row g-5" hidden>

        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="fs-2hx fw-bold text-dark text-xxl-center lh-xxl ls-n2">BELUM MEMENUHI</div>
                    <div class="fw-bolder text-gray-700 text-xxl-center fs-5">Leveling Kesehatan Kerja - Kotkab</div>
                </div>
            </div>
        </div>


        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="fs-2hx fw-bold text-dark text-xxl-center lh-xxl ls-n2">BELUM MEMENUHI</div>
                    <div class="fw-bolder text-gray-700 text-xxl-center fs-5">Leveling Kesehatan Olahraga - Kotkab</div>
                </div>
            </div>
        </div>

    </div>

    <br>

    {{-- Variable --}}
    <div class="row" hidden>

        {{-- kesja --}}
        <div class="col-md-6">
            <div class="mt-4 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="card-title d-flex flex-column">
                            <div class="d-flex align-items-center">
                                <span class="fs-5 fw-bold text-dark lh-1 ls-2">Checklist Indikator Kesehatan Kerja</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="card-table table table-borderless perencanaan_table">
                            <thead>
                                <tr class="fw-bold fs-5 text-dark">
                                    <th>Indikator</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Minimal 30% Puskesmas di wilayah kerja kabupaten/kota melaksanakan kesehatan kerja.
                                    </td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#">
                                            <u>Tidak</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Adanya SE/SK terkait pelaksanaan kesehatan kerja</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#">
                                            <u>Tidak</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Impelementasi SE/SK Kesehatan Kerja</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#">
                                            <u>Tidak</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pendataan kesehatan kerja sektor formal (perusahaan/perkantoran)</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#">
                                            <u>Tidak</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pembinaan kesehatan kerja sektor formal (perusahaan/perkantoran)</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#">
                                            <u>Tidak</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pendataan K3 Fasyankes (RS/Puskesmas/ dan lain-lain)</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#">
                                            <u>Tidak</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pembinaan K3 Fasyankes (RS/Puskesmas/ dan lain-lain)</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#">
                                            <u>Tidak</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Tersedia jabfung pembimbing Kesehatan kerja</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#">
                                            <u>Tidak</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Tersedia hasil analisis dan intervensi kegiatan program Kesehatan kerja</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#">
                                            <u>Tidak</u>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- kesorga --}}
        <div class="col-md-6">
            <div class="mt-4 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="card-title d-flex flex-column">
                            <div class="d-flex align-items-center">
                                <span class="fs-5 fw-bold text-dark lh-1 ls-2">Checklist Indikator Kesehatan Olahraga</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="card-table table table-borderless perencanaan_table">
                            <thead>
                                <tr class="fw-bold fs-5 text-dark">
                                    <th>Indikator</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Minimal 30 % Puskesmas di kabupaten/kota melaksanakan kesehatan olahraga.
                                    </td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#">
                                            <u>Tidak</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Adanya SE/SK tentang pelaksanaan kesehatan olahraga</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#">
                                            <u>Tidak</u>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Pembinaan kebugaran jasmani pekerja tingkat kabupaten/kota</td>
                                    <td>
                                        <a href="" data-bs-toggle="modal" data-bs-target="#">
                                            <u>Tidak</u>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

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
                    <h2 class="text-center">5 Puskesmas dari total 12 puskesmas di wilayah Kota Adm. Jakarta Pusat melaksanakan kesehatan kerja</h2>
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
                    <h2 class="text-center">(0 Puskesmas)</h2>
                    <h2 class="text-center">Minimal 30% Puskesmas di kabupaten/kota melaksanakan kesehatan olahraga</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- tabel-1 --}}
    <div class="card card-flush shadow-sm mt-5">
        <div class="card-header">
            <h3 class="card-title">Daftar Puskesmas Melaksanakan Kesehatan Kerja Dan Olahraga</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive mb-4">
                <table class="table table-striped gy-7 gs-7">
                    <thead>
                        <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                            <th>No.</th>
                            <th>Nama Fasyankes</th>
                            <th>Level Kesehatan Kerja</th>
                            <th>Level Kesehatan Olahraga</th>
                            <th>Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1.</td>
                            <td>PUSKESMAS KEC. CEMPAKA PUTIH</td>
                            <td>Belum memenuhi</td>
                            <td>Belum memenuhi</td>
                            <td><input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" />
                            </td>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <td>2.</td>
                            <td>PUSKESMAS KEC. CEMPAKA PUTIH</td>
                            <td>Belum memenuhi</td>
                            <td>Belum memenuhi</td>
                            <td><input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" />
                            </td>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <td>3.</td>
                            <td>PUSKESMAS KEC. CEMPAKA PUTIH</td>
                            <td>Belum memenuhi</td>
                            <td>Belum memenuhi</td>
                            <td><input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" />
                            </td>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <td>4.</td>
                            <td>PUSKESMAS KEC. CEMPAKA PUTIH</td>
                            <td>Belum memenuhi</td>
                            <td>Belum memenuhi</td>
                            <td><input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" />
                            </td>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <td>5.</td>
                            <td>PUSKESMAS KEC. CEMPAKA PUTIH</td>
                            <td>Belum memenuhi</td>
                            <td>Belum memenuhi</td>
                            <td><input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="row">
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

    {{-- Tabel-2 --}}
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
                        <h1>81</h1>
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
                        <h1>180</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- tabel-2 --}}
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
                        <h1>363</h1>
                        <h1>( 5 Puskesmas )</h1>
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
                        <h1>6</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- tabel-3 --}}
    <div class="card card-flush shadow-sm mt-5">
        <div class="card-header">
            <h3 class="card-title">Persebaran Pos UKK</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive mb-4">
                <table class="table table-striped gy-7 gs-7">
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
                        <tr>
                            <td>1.</td>
                            <td>JP 23 Pasar Ikan Hias Gunung Sahari Utara</td>
                            <td>PUSKESMAS KEC. SAWAH BESAR</td>
                            <td>Sawah Besar</td>
                            <td>Lainnya</td>
                            <td>84</td>
                            <td>1</td>
                            <td>Biologi</td>
                            <td>2022</td>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <td>2.</td>
                            <td>JP 23 Pasar Ikan Hias Gunung Sahari Utara</td>
                            <td>PUSKESMAS KEC. SAWAH BESAR</td>
                            <td>Sawah Besar</td>
                            <td>Lainnya</td>
                            <td>84</td>
                            <td>1</td>
                            <td>Biologi</td>
                            <td>2022</td>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <td>3.</td>
                            <td>JP 23 Pasar Ikan Hias Gunung Sahari Utara</td>
                            <td>PUSKESMAS KEC. SAWAH BESAR</td>
                            <td>Sawah Besar</td>
                            <td>Lainnya</td>
                            <td>84</td>
                            <td>1</td>
                            <td>Biologi</td>
                            <td>2022</td>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <td>4.</td>
                            <td>JP 23 Pasar Ikan Hias Gunung Sahari Utara</td>
                            <td>PUSKESMAS KEC. SAWAH BESAR</td>
                            <td>Sawah Besar</td>
                            <td>Lainnya</td>
                            <td>84</td>
                            <td>1</td>
                            <td>Biologi</td>
                            <td>2022</td>
                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <td>5.</td>
                            <td>JP 23 Pasar Ikan Hias Gunung Sahari Utara</td>
                            <td>PUSKESMAS KEC. SAWAH BESAR</td>
                            <td>Sawah Besar</td>
                            <td>Lainnya</td>
                            <td>84</td>
                            <td>1</td>
                            <td>Biologi</td>
                            <td>2022</td>
                        </tr>
                    </tbody>
                </table>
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
@endsection

@endsection
