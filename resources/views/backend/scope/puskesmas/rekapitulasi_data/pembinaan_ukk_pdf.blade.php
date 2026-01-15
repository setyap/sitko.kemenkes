<!DOCTYPE html>
<html lang="en">
@php
    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>UKK {{ $months[$bulan - 1] . ' ' . $tahun }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css"
        integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
</head>

<body>
    <center>
        <h5>Laporan Pembentukan / Pembinaan Pos UKK Periode {{ $months[$bulan - 1] . ' ' . $tahun }}</h5>
        <h6><a>{{ Str::title($pkm->nama_fasyankes) }}</a></h6>
    </center>

    <table class='table table-bordered' style="font-size: 9pt">
        <thead>
            <tr>
                <th>Pos UKK</th>
                <th>Kecamatan</th>
                <th>Jenis Usaha</th>
                <th>Jumlah Anggota</th>
                <th>Jumlah Kader</th>
                <th>Risiko Kesehatan</th>
                <th class="text-center">Terakhir Dibina</th>
            </tr>
        </thead>
        <tbody>
            @php $i=1 @endphp
            @foreach ($pak['data'] as $p)
                <tr>
                    {{-- <td>{{ $i++ }}</td> --}}
                    <td>{{ $p['nama_ukk'] }}</td>
                    <td>{{ $p['kecamatan'] }}</td>
                    <td>{{ $p['jenis_usaha'] }}</td>
                    <td>{{ $p['jumlah_anggota'] }}</td>
                    <td>{{ $p['jumlah_kader'] }}</td>
                    <td>{{ $p['potensi_risiko'] }}</td>
                    @php
                        if ($p['pembinaan']==1) {
                            echo '<td class="text-center">' .$months[$p['bulan'] - 1].' '.$p['tahun'] . '</td>';
                        } else {
                            echo '<td class="text-center">-</td>';
                        }
                    @endphp
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
