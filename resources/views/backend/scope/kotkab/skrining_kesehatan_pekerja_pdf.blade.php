<!DOCTYPE html>
<html lang="en">
@php
    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Skrining pekerja {{ $months[$bulan - 1] . ' ' . $tahun }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css"
        integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
</head>

<body>
    <center>
        <h5>Laporan Skrining Kesehatan Pekerja Periode {{ $months[$bulan - 1] . ' ' . $tahun }}
        </h5>
        <h6><a>{{ Str::title($user->nama) }}</a></h6>
    </center>

    <table class='table table-bordered text-center' style="font-size: 9pt">
        <thead>
            <tr style="vertical-align: middle;">
                <th rowspan="2">No.</th>
                <th rowspan="2">Nama Institusi</th>
                <th rowspan="2" style="text-align: center">Jumlah Pekerja yang Diskrining Kesehatan</th>
                <th colspan="5" style="text-align: center">Tinggi Badan &amp; Berat Badan</th>
                <th colspan="5" style="text-align: center">Tekanan Darah</th>
                <th colspan="3" style="text-align: center">Kadar Gula Darah</th>
                <th colspan="5" style="text-align: center">Pemeriksaan Kesehatan Lainnya </th>
            </tr>
            <tr>
                <th style="text-align: center">Sangat Kurus</th>
                <th style="text-align: center">Kurus</th>
                <th style="text-align: center">Normal</th>
                <th style="text-align: center">Gemuk(Overweight)</th>
                <th style="text-align: center">Obesitas</th>
                <th style="text-align: center">Normal</th>
                <th style="text-align: center">Prehipertensi</th>
                <th style="text-align: center">Hipertensi Derajat 1</th>
                <th style="text-align: center">Hipertensi Derajat 2</th>
                <th style="text-align: center">Hipertensi Sistolik Terisolasi</th>
                <th style="text-align: center">Diabetes</th>
                <th style="text-align: center">Prediabetes</th>
                <th style="text-align: center">Normal</th>
                <th style="text-align: center">Peng. Kebjas</th>
                <th style="text-align: center">Kadar Kolesterol</th>
                <th style="text-align: center">Kanker Leher Rahim</th>
                <th style="text-align: center">Payudara Klinis</th>
                <th style="text-align: center">Penglihatan &amp; Pendengaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data_skrining as $val)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $val['nama_institusi'] }}</td>
                    <td style="text-align: center">{{ $val['jumlah_skrining'] }}</td>
                    <td style="text-align: center">{{ $val['ttbb_sangat_kurus'] }}</td>
                    <td style="text-align: center">{{ $val['ttbb_kurus'] }}</td>
                    <td style="text-align: center">{{ $val['ttbb_normal'] }}</td>
                    <td style="text-align: center">{{ $val['ttbb_gemuk'] }}</td>
                    <td style="text-align: center">{{ $val['ttbb_obesitas'] }}</td>
                    <td style="text-align: center">{{ $val['tekdar_normal'] }}</td>
                    <td style="text-align: center">{{ $val['tekdar_prehipertensi'] }}</td>
                    <td style="text-align: center">{{ $val['tekdar_hipertensi_1'] }}</td>
                    <td style="text-align: center">{{ $val['tekdar_hipertensi_2'] }}</td>
                    <td style="text-align: center">{{ $val['tekdar_hipertensi_sistolik'] }}</td>
                    <td style="text-align: center">{{ $val['guldar_diabetes'] }}</td>
                    <td style="text-align: center">{{ $val['guldar_prediabetes'] }}</td>
                    <td style="text-align: center">{{ $val['guldar_normal'] }}</td>
                    <td style="text-align: center">{{ $val['kebjas'] }}</td>
                    <td style="text-align: center">{{ $val['kadar_kolesterol'] }}</td>
                    <td style="text-align: center">{{ $val['kanker_leher'] }}</td>
                    <td style="text-align: center">{{ $val['payudara_klinis'] }}</td>
                    <td style="text-align: center">{{ $val['ketajaman_penglihatan'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
