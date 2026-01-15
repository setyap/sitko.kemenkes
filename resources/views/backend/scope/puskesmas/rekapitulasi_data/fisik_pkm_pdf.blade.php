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
        <h6><a>{{ Str::title($pkm->nama_fasyankes) }}</a></h6>
    </center>

    <table class='table table-bordered text-center' style="font-size: 9pt">
        <thead>
            <tr style="vertical-align: middle;">
                <th colspan="3">Peregangan</th>
                <th colspan="2">Senam Bersama</th>
                <th colspan="4">Pemeriksaan Kebugaran</th>
            </tr>
            <tr>
                <th>Rentang</th>
                <th>Jumlah Peserta</th>
                <th>Jumlah Pegawai</th>
                <th>Rentang</th>
                <th>Jumlah Peserta</th>
                <th>Pengukuran Satu Kali</th>
                <th>Pengukuran Dua Kali</th>
                <th>Pengukuran Tiga Kali</th>
                <th>Pengukuran Empat Kali</th>
            </tr>
        </thead>
        <tbody>

            <tr>
                <?php if (count($pak)!=0) { ?>
                    <td>{{ $pak['peregangan_type'] }}</td>
                    <td>{{ $pak['peregangan_jumlah_peserta'] }}</td>
                    <td>{{ $pak['peregangan_total_pegawai'] }}</td>
                    <td>{{ $pak['senam_type'] }}</td>
                    <td>{{ $pak['senam_jumlah_peserta'] }}</td>
                    <td>{{ $pak['bina_ukur_satukali'] }}</td>
                    <td>{{ $pak['bina_ukur_duakali'] }}</td>
                    <td>{{ $pak['bina_ukur_tigakali'] }}</td>
                    <td>{{ $pak['bina_ukur_empatkali'] }}</td>
                <?php } else { ?>
                    <td>--</td>
                    <td>--</td>
                    <td>--</td>
                    <td>--</td>
                    <td>--</td>
                    <td>--</td>
                    <td>--</td>
                    <td>--</td>
                    <td>--</td>
                <?php  } ?>

            </tr>
        </tbody>
    </table>

</body>

</html>
