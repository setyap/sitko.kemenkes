<!DOCTYPE html>
<html lang="en">
@php
    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Skrining Pasien {{ $months[$bulan - 1] . ' ' . $tahun }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css"
        integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l" crossorigin="anonymous">
</head>

<body>
    <center>
        <h5>Laporan Skrining Kesehatan Pasien Periode {{ $months[$bulan - 1] . ' ' . $tahun }}
        </h5>
        <h6><a>{{ Str::title($user->nama) }}</a></h6>
    </center>

    <table class='table table-bordered text-center' style="font-size: 9pt">
        <thead>
            <tr style="vertical-align: middle;">
                <th rowspan="2">No.</th>
                <th rowspan="2">Nama Puskesmas</th>
                <th rowspan="2">Jumlah Pasien</th>
                <th rowspan="2">Nama Tempat Kerja</th>
                <th colspan="2">Fisik</th>
                <th colspan="5">Index Massa Tubuh (IMT)</th>
                <th colspan="2">Lingkar Perut</th>
                <th colspan="5">Tekanan Darah</th>
                <th colspan="3">Gula Darah Sewaktu</th>
                <th colspan="2">Gangguan Pendengaran</th>
                <th colspan="2">Gangguan Penglihatan</th>
                <th colspan="2">Skrining PPOK dengan kuesioner PUMA</th>
                <th colspan="3">Pemeriksaan IVA</th>
                <th colspan="3">Pemeriksaan SADANIS</th>
                <th colspan="2">Skrining TBC</th>
                <th colspan="3">Hasil Penegakan Diagnosa </th>
                <th colspan="4">Kebugaran</th>
                <th colspan="2">KESCATIN</th>
            </tr>
            <tr>
                <th>Normal</th>
                <th>Kelainan</th>
                <th>&lt; 17 SD</th>
                <th>17 - 18.5 SD</th>
                <th>18.5 - 25 SD</th>
                <th>25 - 27 SD</th>
                <th>&gt; 27 SD</th>
                <th>Normal (L &le; 90cm, P &le; 80cm)</th>
                <th>Beresiko (L &gt; 90cm, P &gt; 80cm)</th>
                <th>Normal</th>
                <th>Pre HT</th>
                <th>HT Tingkat I</th>
                <th>HT Tingkat II</th>
                <th>HT Sistolik Terisolasi</th>
                <th>Normal</th>
                <th>Pre DM</th>
                <th>Diabetes</th>
                <th>Tidak Ada</th>
                <th>Ada</th>
                <th>Tidak Ada</th>
                <th>Ada</th>
                <th>Score &lt;6</th>
                <th>Score &ge;6</th>
                <th>Negatif/Normal</th>
                <th>Positif</th>
                <th>Curiga Kanker</th>
                <th>Normal</th>
                <th>Ada Benjolan</th>
                <th>Curiga Kanker</th>
                <th>Terduga</th>
                <th>Bukan Terduga</th>
                <th>Terkonfirmasi Bakteriologis</th>
                <th>Terkonfirmasi Klinis</th>
                <th>Ekstraparu</th>
                <th>Kurang</th>
                <th>Cukup</th>
                <th>Baik</th>
                <th>Baik Sekali</th>
                <th>Laik</th>
                <th>Tidak Laik</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data_skrining as $val)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $val['nama_fasyankes'] }}</td>
                    <td style="text-align: center">{{ $val['jumlah_pasien'] }}</td>
                    <td style="text-align: center">{{ $val['nama_tempat_kerja'] }}</td>
                    <td style="text-align: center">{{ $val['fisik1'] }}</td>
                    <td style="text-align: center">{{ $val['fisik2'] }}</td>
                    <td style="text-align: center">{{ $val['index_massa_tubuh1'] }}</td>
                    <td style="text-align: center">{{ $val['index_massa_tubuh2'] }}</td>
                    <td style="text-align: center">{{ $val['index_massa_tubuh3'] }}</td>
                    <td style="text-align: center">{{ $val['index_massa_tubuh4'] }}</td>
                    <td style="text-align: center">{{ $val['index_massa_tubuh5'] }}</td>
                    <td style="text-align: center">{{ $val['lingkar_perut1'] }}</td>
                    <td style="text-align: center">{{ $val['lingkar_perut2'] }}</td>
                    <td style="text-align: center">{{ $val['tekanan_darah1'] }}</td>
                    <td style="text-align: center">{{ $val['tekanan_darah2'] }}</td>
                    <td style="text-align: center">{{ $val['tekanan_darah3'] }}</td>
                    <td style="text-align: center">{{ $val['tekanan_darah4'] }}</td>
                    <td style="text-align: center">{{ $val['tekanan_darah5'] }}</td>
                    <td style="text-align: center">{{ $val['gula_darah1'] }}</td>
                    <td style="text-align: center">{{ $val['gula_darah2'] }}</td>
                    <td style="text-align: center">{{ $val['gula_darah3'] }}</td>
                    <td style="text-align: center">{{ $val['gangguan_pendengaran1'] }}</td>
                    <td style="text-align: center">{{ $val['gangguan_pendengaran2'] }}</td>
                    <td style="text-align: center">{{ $val['gangguan_penglihatan1'] }}</td>
                    <td style="text-align: center">{{ $val['gangguan_penglihatan2'] }}</td>
                    <td style="text-align: center">{{ $val['ppok_puma1'] }}</td>
                    <td style="text-align: center">{{ $val['ppok_puma2'] }}</td>
                    <td style="text-align: center">{{ $val['pemeriksaan_iva1'] }}</td>
                    <td style="text-align: center">{{ $val['pemeriksaan_iva2'] }}</td>
                    <td style="text-align: center">{{ $val['pemeriksaan_iva3'] }}</td>
                    <td style="text-align: center">{{ $val['pemeriksaan_sadanis1'] }}</td>
                    <td style="text-align: center">{{ $val['pemeriksaan_sadanis2'] }}</td>
                    <td style="text-align: center">{{ $val['pemeriksaan_sadanis3'] }}</td>
                    <td style="text-align: center">{{ $val['tbc1'] }}</td>
                    <td style="text-align: center">{{ $val['tbc2'] }}</td>
                    <td style="text-align: center">{{ $val['penegakan_diagnosa1'] }}</td>
                    <td style="text-align: center">{{ $val['penegakan_diagnosa2'] }}</td>
                    <td style="text-align: center">{{ $val['penegakan_diagnosa3'] }}</td>
                    <td style="text-align: center">{{ $val['kebugaran1'] }}</td>
                    <td style="text-align: center">{{ $val['kebugaran2'] }}</td>
                    <td style="text-align: center">{{ $val['kebugaran3'] }}</td>
                    <td style="text-align: center">{{ $val['kebugaran4'] }}</td>
                    <td style="text-align: center">{{ $val['kescatin1'] }}</td>
                    <td style="text-align: center">{{ $val['kescatin2'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
