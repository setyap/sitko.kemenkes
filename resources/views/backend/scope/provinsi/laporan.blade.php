@extends('backend.parts.master')

@section('app.title', Str::title('Rekapitulasi Data - Sistem Informasi Terpadu Kesehatan Kerja'))

@section('content')

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <div class="card-title d-flex flex-column">
                <div class="d-flex align-items-center">
                    <span class="fs-5 fw-bold text-dark lh-1 ls-2">Laporan Pelaksanaan Kesehatan Kerja dan Olahraga
                        Puskesmas</span>
                </div>
            </div>
        </div>
        <div class="card-body fs-5">
            <div class="table-responsive">
                <table class="table table-striped gy-7 gs-7" id="">
                    <thead class="">
                        <tr class="fw-bold fs-5 text-gray-800">
                            <th>No</th>
                            <th>Variabel</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1.</td>
                            <td>Pelayanan Penyakit Akibat Kerja</td>
                            <td>
                                <a href="{{ route('provinsi.RekapPAK') }}" class="btn btn-icon btn-primary" onclick="">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </a>
                                {{-- <a href="javascript:void(0)" class="btn btn-icon btn-success" onclick="">
                                    <i class="fa fa-print" aria-hidden="true"></i>
                                </a> --}}
                            </td>
                        </tr>
                        <tr>
                            <td>2.</td>
                            <td>Pembentukan / Pembinaan Pos UKK</td>
                            <td>
                                <a href="{{ route('provinsi.RekapUKK') }}" class="btn btn-icon btn-primary" onclick="">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>3.</td>
                            <td>Pendataan / Pembinaan Perusahaan</td>
                            <td>
                                <a href="{{ route('provinsi.RekapKerjas') }}" class="btn btn-icon btn-primary" onclick="">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>4.</td>
                            <td>Kegiatan Peningkatan Aktifitas Fisik di Puskesmas</td>
                            <td>
                                <a href="{{ route('provinsi.RekapFisikPKM') }}" class="btn btn-icon btn-primary" onclick="">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>5.</td>
                            <td>Pembinaan Kebugaran Jasmani</td>
                            <td>
                                <a href="{{ route('provinsi.RekapKebjas') }}" class="btn btn-icon btn-primary" onclick="">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>6.</td>
                            <td>Pembinaan Kelompok Olahraga</td>
                            <td>
                                <a href="{{ route('provinsi.RekapKelga') }}" class="btn btn-icon btn-primary" onclick="">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>7.</td>
                            <td>Pelayanan Kesehatan Olahraga</td>
                            <td>
                                <a href="{{ route('provinsi.RekapPelKesga') }}" class="btn btn-icon btn-primary" onclick="">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

@section('js.code.private')

@endsection

@endsection
