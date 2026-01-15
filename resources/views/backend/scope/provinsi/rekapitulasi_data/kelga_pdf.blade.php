<!DOCTYPE html>
<html lang="en">
@php
    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kelompok Olahraga {{ $months[$bulan - 1] . ' ' . $tahun }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css"
        integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
</head>

<body>
    <center>
        <h5>Laporan Pembinaan Kelompok Olahraga Periode {{ $months[$bulan - 1] . ' ' . $tahun }}
        </h5>
        <h6><a>{{ Str::title($user->nama) }}</a></h6>
    </center>

    <table class='table table-bordered text-center' style="font-size: 9pt">
        <thead>
            <tr style="vertical-align: middle;">
                <th rowspan="2">No.</th>
                <th rowspan="2">Nama Puskesmas</th>
                <th colspan="2">Ibu Hamil</th>
                <th colspan="2">Lansia</th>
                <th colspan="2">Kelompok Olahraga Masyarakat</th>
            </tr>
            <tr>
                <th>Jumlah Kelompok Dibina</th>
                <th>Total Peserta</th>
                <th>Jumlah Kelompok Dibina</th>
                <th>Total Peserta</th>
                <th>Jumlah Kelompok Dibina</th>
                <th>Total Peserta</th>
            </tr>
        </thead>
        <tbody>
            @php $i=1 @endphp
            @foreach ($pak['data'] as $p)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $p['nama_fasyankes'] }}</td>
                    <td>{{ $p['senam_hamil_kelompok'] }}</td>
                    <td>{{ $p['senam_hamil_total'] }}</td>
                    <td>{{ $p['senam_lansia_kelompok'] }}</td>
                    <td>{{ $p['senam_lansia_total'] }}</td>
                    <td>{{ $p['jumlah_kelompok_bina'] }}</td>
                    <td>{{ $p['total_anggota'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
