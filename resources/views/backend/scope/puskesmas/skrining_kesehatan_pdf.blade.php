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
        <h6><a>{{ Str::title($pkm->nama_fasyankes) }}</a></h6>
    </center>

    <table class='table table-bordered text-center' style="font-size: 9pt">
        <thead>
            <tr style="vertical-align: middle;">
                <th rowspan="2">No.</th>
                <th rowspan="2">Nama Pasien</th>
                <th rowspan="2" >Jenis Kelamin</th>
                <th rowspan="2" >Usia</th>
                <th rowspan="2" >Nama Tempat Kerja</th>
                <th rowspan="2" >Jenis Tempat Kerja</th>
                <th colspan="2" >Fisik</th>
                <th rowspan="2" >Tinggi Badan (cm)</th>
                <th rowspan="2" >Berat Badan (kg)</th>
                <th colspan="5" >Index Massa Tubuh (IMT)</th>
                <th colspan="2" >Lingkar Perut</th>
                <th colspan="5" >Tekanan Darah</th>
                <th colspan="3" >Gula Darah Sewaktu</th>
                <th colspan="2" >Gangguan Pendengaran</th>
                <th colspan="2" >Gangguan Penglihatan</th>
                <th colspan="2" >Skrining PPOK dengan kuesioner PUMA</th>
                <th colspan="3" >Pemeriksaan IVA</th>
                <th colspan="3" >Pemeriksaan SADANIS</th>
                <th colspan="2" >Skrining TBC</th>
                <th colspan="3" >Hasil Penegakan Diagnosa </th>
                <th colspan="4" >Kebugaran</th>
                <th colspan="2" >KESCATIN</th>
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
                            @php
                                ($val['jenis_kelamin'] == 1) ? $val['jenis_kelamin']="Laki-laki" :$val['jenis_kelamin']="Perempuan";
                                ($val['jenis_tempat_kerja'] == 1)? $val['jenis_tempat_kerja']="Formal" : $val['jenis_tempat_kerja']="Informal";
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $val['nama_pasien'] }}</td>
                                <td style="text-align: center">{{ $val['jenis_kelamin'] }}</td>
                                <td style="text-align: center">{{ $val['usia'] }}</td>
                                <td style="text-align: center">{{ $val['nama_tempat_kerja'] }}</td>
                                <td style="text-align: center">{{ $val['jenis_tempat_kerja'] }}</td>
                                @php
                                    if ($val['fisik'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td> <td style="text-align: center">-</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td> <td style="text-align: center">&#10003;</td>';
                                    }

                                @endphp
                                <td style="text-align: center">{{ $val['tinggi_badan'] }}</td>
                                <td style="text-align: center">{{ $val['berat_badan'] }}</td>
                                @php
                                    if ($val['index_massa_tubuh'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['index_massa_tubuh'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['index_massa_tubuh'] == 3) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['index_massa_tubuh'] == 4) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['index_massa_tubuh'] == 5) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['lingkar_perut'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['lingkar_perut'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['tekanan_darah'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['tekanan_darah'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['tekanan_darah'] == 3) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['tekanan_darah'] == 4) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['tekanan_darah'] == 5) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['gula_darah'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['gula_darah'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['gula_darah'] == 3) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['gangguan_pendengaran'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['gangguan_pendengaran'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['gangguan_penglihatan'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['gangguan_penglihatan'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['ppok_puma'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['ppok_puma'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['pemeriksaan_iva'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['pemeriksaan_iva'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['pemeriksaan_iva'] == 3) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['pemeriksaan_sadanis'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['pemeriksaan_sadanis'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['pemeriksaan_sadanis'] == 3) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['tbc'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['tbc'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['penegakan_diagnosa'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['penegakan_diagnosa'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['penegakan_diagnosa'] == 3) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['kebugaran'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['kebugaran'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['kebugaran'] == 3) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['kebugaran'] == 4) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                    if ($val['kescatin'] == 1) {
                                        echo '<td style="text-align: center">&#10003;</td>
                                        <td style="text-align: center">-</td>';
                                    } elseif ($val['kescatin'] == 2) {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">&#10003;</td>';
                                    } else {
                                        echo '<td style="text-align: center">-</td>
                                        <td style="text-align: center">-</td>';
                                    }

                                @endphp
                            </tr>
                        @endforeach
        </tbody>
    </table>

</body>

</html>
