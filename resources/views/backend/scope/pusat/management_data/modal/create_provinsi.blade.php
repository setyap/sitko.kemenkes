<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="create_provinsi_mdl" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Provinsi</h5>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="post" action="" enctype="multipart/form-data"
                    id="form_data">
                    <div class="">
                        <input type="hidden" name="input_id" id="input_id" value="">
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Kode Provinsi *</label>
                            <div class="col-md-9">
                                <div class="errormsg kode-error form-control-feedback" style="display: none; color: red">Kode Provinsi harus
                                    diisi</div>
                                <input class="form-control mb-5" name="input_kode" value="" id="input_kode" type="number" placeholder="Kode Provinsi Sesuai Kemendagri" required>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Nama *</label>
                            <div class="col-md-9">
                                <div class="errormsg nama-error form-control-feedback" style="display: none;color: red">Nama harus
                                    diisi</div>
                                <input class="form-control mb-5" name="input_nama" value="" id="input_nama" placeholder="Nama Provinsi" style="text-transform:uppercase" required>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Latitude </label>
                            <div class="col-md-9">
                                <input class="form-control mb-5" name="input_latitude" value="" id="input_latitude" type="number" placeholder="contoh: 00.00000">
                                <div class="errormsg latitude-error form-control-feedback" style="display: none;">Latitude harus
                                    diisi</div>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Longitude </label>
                            <div class="col-md-9">
                                <input class="form-control mb-5" name="input_longitude" value="" id="input_longitude" type="number" placeholder="contoh: 00.00000">
                                <div class="errormsg longitude-error form-control-feedback" style="display: none;">Longitude harus
                                    diisi</div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="save_data()">Save</button>
                <button type="button" class="btn btn-secondary" id="btn_batal">Batal</button>
            </div>
        </div>
    </div>
</div>
