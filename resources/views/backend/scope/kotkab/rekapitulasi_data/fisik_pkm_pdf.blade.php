<!DOCTYPE html>
<html lang="en">
@php
    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Fisik {{ $months[$bulan - 1] . ' ' . $tahun }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css"
        integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
</head>

<body>
    <center>
        <h5>Laporan Kegiatan Peningkatan Aktifitas Fisik di Puskesmas Periode {{ $months[$bulan - 1] . ' ' . $tahun }}
        </h5>
        <h6><a>{{ Str::title($user->nama) }}</a></h6>
    </center>

    <table class='table table-bordered text-center' style="font-size: 9pt">
        <thead>
            <tr style="vertical-align: middle;">
                <th rowspan="2">Nama Puskesmas</th>
                <th colspan="1">Peregangan</th>
                <th colspan="1">Senam Bersama</th>
                <th colspan="6" class="text-center">Pemeriksaan Kebugaran</th>
            </tr>
            <tr>
                <th>Rentang</th>
                <th>Rentang</th>
                <th>Kurang Sekali</th>
                <th>Kurang</th>
                <th>Cukup</th>
                <th>Baik</th>
                <th>Sangat Baik</th>
                <th>Jumlah Peserta</th>
            </tr>
        </thead>
        <tbody>
            @php $i=1 @endphp
            @foreach ($pak['data'] as $p)
                <tr>
                    <td>{{ $p['nama_fasyankes'] }}</td>
                    <td>{{ $p['peregangan_type'] }}</td>
                    <td>{{ $p['senam_type'] }}</td>
                    <td>{{ $p['bugar_kurang_sekali'] }} Orang</td>
                    <td>{{ $p['bugar_kurang'] }} Orang</td>
                    <td>{{ $p['bugar_cukup'] }} Orang</td>
                    <td>{{ $p['bugar_baik'] }} Orang</td>
                    <td>{{ $p['bugar_sangat_baik'] }} Orang</td>
                    <td>{{ $p['bugar_total'] }} Orang</td>
                </tr>
            @endforeach

        </tbody>
    </table>

</body>

</html>
