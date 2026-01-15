<div class="modal fade" id="mdl_3_2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data UKKS <span id="bulan_3_2"></span></h5>
                {{-- <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div> --}}
                <h3>
                    <a href="" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#create_ukkModal" id="btn_create_ukk">
                        <i class="fa fa-plus-circle"></i>&nbsp;&nbsp;
                        Tambah
                    </a>
                </h3>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <input type="hidden" id="input_bulan_3_2" name="bulan" value="">
                    </div>
                    <div class="col-md-4">
                        <div class="input-group mb-5">
                            <button type="button" class="input-group-text" id="btn_cari_3_2">Cari</button>
                            <input type="text" class="form-control" aria-label="UKK" id="input_cari_3_2" />
                        </div>
                    </div>

                </div>

                <div class="table-responsive mt-10">
                    <table class="table table-striped gy-7 gs-7" id="tbl_UKK">
                        <thead>
                            <tr class="fw-bold fs-5 text-gray-800">
                                <th>Pos UKK</th>
                                <th>Kecamatan</th>
                                <th>Jenis usaha</th>
                                <th>Jumlah anggota</th>
                                <th>Jumlah kader</th>
                                <th>Risiko kesehatan</th>
                                <th>Pembinaan UKK</th>
                                <th class="action text-center" >Aksi</th>
                            </tr>
                        </thead>

                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="location.reload();">Tutup</button>
            </div>
        </div>
    </div>
</div>
