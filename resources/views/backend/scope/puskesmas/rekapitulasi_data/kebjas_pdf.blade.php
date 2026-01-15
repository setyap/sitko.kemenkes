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
        <h6><a>{{ Str::title($pkm->nama_fasyankes) }}</a></h6>
    </center>

    <table class='table table-bordered text-center' style="font-size: 9pt">
        <thead>
            <tr>
                <th>Tingkat Pembinaan</th>
                <th class="text-center">Baik Sekali</th>
                <th class="text-center">Baik</th>
                <th class="text-center">Cukup</th>
                <th class="text-center">Kurang</th>
                <th class="text-center">Kurang Sekali</th>
            </tr>
        </thead>
        <tbody>

            @php $i=1 @endphp
            @foreach ($pak['data'] as $p)
                <?php if ($p['tingkat'] == 'Haji') {
                    if ($bina_haji == 1){ ?>
                    <tr>
                        <td>{{ $p['tingkat'] }}</td>
                        <td>{{ $p['jumlah_sangat_baik'] }}</td>
                        <td>{{ $p['jumlah_baik'] }}</td>
                        <td>{{ $p['jumlah_cukup'] }}</td>
                        <td>{{ $p['jumlah_kurang'] }}</td>
                        <td>{{ $p['jumlah_sangat_kurang'] }}</td>
                    </tr>
                <?php }} else { ?>
                    <tr>
                        <td>{{ $p['tingkat'] }}</td>
                        <td>{{ $p['jumlah_sangat_baik'] }}</td>
                        <td>{{ $p['jumlah_baik'] }}</td>
                        <td>{{ $p['jumlah_cukup'] }}</td>
                        <td>{{ $p['jumlah_kurang'] }}</td>
                        <td>{{ $p['jumlah_sangat_kurang'] }}</td>
                    </tr>
                <?php  } ?>
            @endforeach
        </tbody>
    </table>

</body>

</html>
