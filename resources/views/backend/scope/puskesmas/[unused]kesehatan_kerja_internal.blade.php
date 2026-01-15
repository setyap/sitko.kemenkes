@extends('backend.parts.master')

@section('app.title', Str::title('Kesehatan Kerja Internal - Sistem Informasi Terpadu Kesehatan Kerja'))

@section('content')

    <div class="card card-flush shadow-sm">
        <div class="card-header">
            <h3 class="card-title">Kesehatan Kerja Internal</h3>
        </div>
    </div>

    <br>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <div class="card-title">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#manageModal">Tambah/Edit
                    Data Kesehatan kerja internal</button>
                &nbsp;
                <a href="https://sitko.kemkes.go.id/assets/docs/draft_pertanyaan_pkm_kk.xlsx" class="btn btn-info"
                    download="">
                    <i class="bi bi-download">
                    </i> Export Form
                </a>
                &nbsp;
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#uploadNilai">
                    <i class="bi bi-upload">
                    </i> Import Form
                </button>
            </div>
        </div>

        <div class="card-body fs-5">
            <div class="table-responsive">
                <table class="table table-striped gy-7 gs-7">
                    <thead>
                        <tr class="fw-bold fs-5 text-gray-800">
                            <th>#</th>
                            <th>Data Kesehatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="fs-5 text-gray-800">
                        <tr>
                            <td>1</td>
                            <td class="text-left">Kesehatan kerja internal <strong>Tahun 2020</strong></td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('pkm.kesehatan_kerja_internal.input', [2020]) }}"
                                        class="btn btn-icon btn-primary"><i class="bi bi-pencil fs-4 me-2"></i></a>
                                    <a href="#" class="btn btn-icon btn-danger btn-trim-end"
                                        onclick="return confirm('Apakah yakin akan menghapus data kesehatan kerja internal Tahun 2020?')"><i
                                            class="bi bi-trash fs-4 me-2"></i></a>

                                    {{-- <form action="" method="post">
                                        <input type="hidden" name="_token"
                                            value="LQZft4Fn61oqdDSojzdBtIgKGmhJmJSmrsKKd9vd">
                                        <input type="hidden" name="_method" value="delete">
                                        <button type="submit"
                                            onclick="return confirm('Apakah yakin akan menghapus data kesehatan kerja internal Tahun 2020?')"
                                            class="btn btn-icon btn-danger">
                                            <i class="bi bi-trash fs-4 me-2"></i>
                                        </button>
                                    </form> --}}
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="manageModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Atur Data Kesehatan kerja Internal</h5>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="form-group row ">
                        <label class="col-md-4 col-form-label">Pilih Tahun</label>
                        <div class="col-md-8">
                            <select name="tahun" id="tahun" class="form-select">
                                <option value="2022">2022</option>
                                <option value="2021">2021</option>
                                <option value="2020">2020</option>
                                <option value="2019">2019</option>
                                <option value="2018">2018</option>
                                <option value="2017">2017</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="continueAction">Lanjutkan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="uploadNilai" tabindex="-1" role="dialog">
        <form action="https://sitko.kemkes.go.id/puskesmas/uploadkk" method="post" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="iH9piv9YvjGdeFTanxao2bYwmccNQ9yBk8GTjxXY">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Upload Penilaian</h5>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="bi bi-x-lg"></i>
                        </div>
                    </div>
                    <div class="modal-body">

                        <div class="form-group row mb-5">
                            <label class="col-md-4 col-form-label">Bulan</label>
                            <div class="col-md-8">
                                <select name="bulan" class="form-select">
                                    <option value="01">Januari</option>
                                    <option value="02">Februari</option>
                                    <option value="03">Maret</option>
                                    <option value="04">April</option>
                                    <option value="05">Mei</option>
                                    <option value="06">Juni</option>
                                    <option value="07">Juli</option>
                                    <option value="08">Agustus</option>
                                    <option value="09">September</option>
                                    <option value="10">Oktober</option>
                                    <option value="11" selected>November</option>
                                    <option value="12">Desember</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mb-5">
                            <label class="col-md-4 col-form-label">Tahun</label>
                            <div class="col-md-8">
                                <select name="tahun" class="form-select">
                                    <option>2024</option>
                                    <option>2023</option>
                                    <option selected>2022</option>
                                    <option>2021</option>
                                    <option>2020</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mb-5">
                            <label class="col-md-4 col-form-label">Pilih File (.xlsx)</label>
                            <div class="col-md-8">
                                <input type="file" class="form-control" name="file"
                                    accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                                    required>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </div>
            </div>
        </form>
    </div>


@endsection
