<!DOCTYPE html>
<html lang="en">
@php
    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PAK {{ $months[$bulan - 1] . ' ' . $tahun }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css"
        integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
</head>

<body>
    <center>
        <h5>Laporan Pelayanan Penyakit Akibat Kerja Periode {{ $months[$bulan - 1] . ' ' . $tahun }}</h5>
        <h6><a>{{ Str::title($pkm->nama_fasyankes) }}</a></h6>
    </center>

    <table class='table table-bordered' style="font-size: 9pt">
        <thead>
            <tr>
                <th>No</th>
                <th>Diagnosa Okupasi</th>
                <th>Jumlah Penyakit Akibat Kerja</th>
                <th>Jumlah Terduga Penyakit Akibat Kerja
                </th>
                <th>Jumlah yang dirujuk Penyakit Akibat Kerja</th>
            </tr>
        </thead>
        <tbody>
            @php $i=1 @endphp
            @foreach ($pak['data'] as $p)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $p['dx_okupasi'] }}</td>
                    <td>{{ $p['jumlah'] }}</td>
                    <td>{{ $p['jumlah_terduga'] }}</td>
                    <td>{{ $p['jumlah_rujuk'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

{{-- <body>
    <div class="container mt-4">

        <h5 class="alert alert-success">Laporan Pelayanan Penyakit Akibat Kerja Periode
            {{ $months[$bulan - 1] . ' ' . $tahun }} </h5>
        <div class="table-responsive">
            <table class="table table-striped gy-7 gs-7" id="tbl_PAK">
                <thead class="">
                    <tr class="text-gray-800">
                        <th>No</th>
                        <th>Diagnosa Okupasi</th>
                        <th>Jumlah Penyakit Akibat Kerja</th>
                        <th>Jumlah Terduga Penyakit Akibat Kerja
                        </th>
                        <th>Jumlah yang dirujuk Penyakit Akibat Kerja</th>
                    </tr>
                </thead>
                <tbody>
                    @php $i=1 @endphp
                    @foreach ($pak['data'] as $p)
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $p['dx_okupasi'] }}</td>
                            <td>{{ $p['jumlah'] }}</td>
                            <td>{{ $p['jumlah_terduga'] }}</td>
                            <td>{{ $p['jumlah_rujuk'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body> --}}

</html>
