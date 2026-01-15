@extends('backend.parts.master')

@section('app.title', Str::title('Pembinaan Kelompok Olahraga - Sistem Informasi Terpadu Kesehatan Kerja'))

@section('content')

    <div class="card card-flush shadow-sm">
        <div class="card-header">
            <h3 class="card-title">PEMBINAAN KELOMPOK OLAHRAGA</h3>
        </div>
    </div>

    <br>

    <div class="card shadow-sm mb-4">
        <div class="card-body fs-5">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#kt_tab_pane_1">Ibu Hamil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_2">Lansia</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_3">Kelompok Olahraga Masyarakat</a>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel">
                    <div class="mt-10">
                        <h3>Pembinaan Senam Ibu Hamil</h3>
                        <p>Kegiatan yang dilaksanakan bersama dengan program KIA untuk senam pada kelompok ibu hamil</p>

                        <div class="form-group row">
                            <label for="example-text-input" class="col-4 col-form-label">Jumlah Kelompok</label>
                            <div class="col-6">
                                <input class="form-control numberOnly" name="senam_hamil_kelompok" value="1">
                            </div>
                        </div>
                        <br>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-4 col-form-label">Total Peserta</label>
                            <div class="col-6">
                                <input class="form-control numberOnly" name="senam_hamil_kelompok" value="1">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-10">Save</button>
                </div>
                <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel">
                    <div class="mt-10">
                        <h3>Pembinaan senam lansia</h3>
                        <p>Kegiatan yang dilaksanakan bersama dengan program KIA untuk senam pada kelompok lansia</p>

                        <div class="form-group row">
                            <label for="example-text-input" class="col-4 col-form-label">Jumlah Kelompok</label>
                            <div class="col-6">
                                <input class="form-control numberOnly" name="senam_hamil_kelompok" value="1">
                            </div>
                        </div>
                        <br>
                        <div class="form-group row">
                            <label for="example-text-input" class="col-4 col-form-label">Total Peserta</label>
                            <div class="col-6">
                                <input class="form-control numberOnly" name="senam_hamil_kelompok" value="1">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-10">Save</button>
                </div>

                <div class="tab-pane fade" id="kt_tab_pane_3" role="tabpanel">
                    <div class="mt-10">
                        <h3>Pembinaan Kelompok Olahraga Masyarakat</h3>
                        <p>Jumlah kelompok olahraga di masyarakat yang dibina oleh puskesmas</p>
                        <a href="" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#modalMasyarakat"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Tambah</a>

                        <div class="table-responsive">
                            <table class="table table-striped gy-7 gs-7">
                                <thead>
                                    <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200 text-center">
                                        <th rowspan="2">#</th>
                                        <th rowspan="2">Jumlah Kelompok yang dibina</th>
                                        <th rowspan="2">Jenis Kelompok</th>
                                        <th rowspan="2">Total Kelompok</th>
                                        <th rowspan="2">Total Anggota yang dibina</th>
                                        <th rowspan="2">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-10">Save</button>
                </div>
            </div>

            {{-- <button type="submit" class="btn btn-primary mt-10">Save</button> --}}
        </div>
    </div>

    <div class="modal fade" id="modalMasyarakat" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kelompok Masyarat</h5>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="form-group row mb-5">
                        <label class="col-md-6 col-form-label fw-bolder">Jumlah Kelompok yang dibina</label>
                        <div class="col-md-6">
                            <input class="form-control" type="number" name="jumlah_kelompok_bina" id="jumlah_kelompok_bina"
                                value="0">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-6 col-form-label fw-bolder">Jenis Kelompok yang dibina</label>
                        <div class="col-md-6">
                            <input class="form-control" name="jenis_kelompok_bina" id="jenis_kelompok_bina"
                                value="0">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-6 col-form-label fw-bolder">Total Kelompok Olahraga</label>
                        <div class="col-md-6">
                            <input class="form-control" name="total_kelompok" id="total_kelompok" value="0">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-6 col-form-label fw-bolder">Total Anggota Kelompok</label>
                        <div class="col-md-6">
                            <input class="form-control" name="total_anggota" id="total_anggota" value="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="continueAction">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>

@section('js.code.private')

    <script>
        $(document).ready(function() {
            if ($('#penjabkk').is(":checked")) {
                $("#petugasterlatih").show();
            } else {
                $("#petugasterlatih").hide();
            }

            $("#penjabkk").click(function() {
                if ($(this).is(":checked")) {
                    $("#petugasterlatih").show();
                } else {
                    $("#petugasterlatih").hide();
                }
            });

        });
    </script>

@endsection

@endsection
