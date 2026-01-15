<!DOCTYPE html>
<html lang="en">
@php
    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kebugaran Jasmani {{ $months[$bulan - 1] . ' ' . $tahun }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css"
        integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
</head>

<body>
    <center>
        <h5>Laporan Pembinaan Kebugaran Jasmani Periode {{ $months[$bulan - 1] . ' ' . $tahun }}
        </h5>
        <h6><a>{{ Str::title($user->nama) }}</a></h6>
    </center>

    <table class='table table-bordered text-center' style="font-size: 9pt">
        <thead>
            <tr>
                <th rowspan="2">No.</th>
                <th rowspan="2">Nama Puskesmas</th>
                <th colspan="5">Sekolah</th>
                <th colspan="5">Pekerja</th>
                <th colspan="5">Haji</th>
            </tr>
            <tr>
                <th>Baik Sekali</th>
                <th>Baik</th>
                <th>Cukup</th>
                <th>Kurang</th>
                <th>Kurang Sekali</th>
                <th>Baik Sekali</th>
                <th>Baik</th>
                <th>Cukup</th>
                <th>Kurang</th>
                <th>Kurang Sekali</th>
                <th>Baik Sekali</th>
                <th>Baik</th>
                <th>Cukup</th>
                <th>Kurang</th>
                <th>Kurang Sekali</th>
            </tr>
        </thead>
        <tbody>

            @php $i=1 @endphp
            @foreach ($pak['data'] as $p)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $p['nama_fasyankes'] }}</td>
                    <td>{{ $p['sekolah_jumlah_sangat_kurang'] }} Orang</td>
                    <td>{{ $p['sekolah_jumlah_kurang'] }} Orang</td>
                    <td>{{ $p['sekolah_jumlah_cukup'] }} Orang</td>
                    <td>{{ $p['sekolah_jumlah_baik'] }} Orang</td>
                    <td>{{ $p['sekolah_jumlah_sangat_baik'] }} Orang</td>
                    <td>{{ $p['asn_jumlah_sangat_kurang'] }} Orang</td>
                    <td>{{ $p['asn_jumlah_kurang'] }} Orang</td>
                    <td>{{ $p['asn_jumlah_cukup'] }} Orang</td>
                    <td>{{ $p['asn_jumlah_baik'] }} Orang</td>
                    <td>{{ $p['asn_jumlah_sangat_baik'] }} Orang</td>
                    <td>{{ $p['haji_jumlah_sangat_kurang'] }} Orang</td>
                    <td>{{ $p['haji_jumlah_kurang'] }} Orang</td>
                    <td>{{ $p['haji_jumlah_cukup'] }} Orang</td>
                    <td>{{ $p['haji_jumlah_baik'] }} Orang</td>
                    <td>{{ $p['haji_jumlah_sangat_baik'] }} Orang</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
