<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="create_user_mdl" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data User</h5>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="post" action="" enctype="multipart/form-data"
                    id="form_data">
                    <div class="">
                        <input type="hidden" name="input_id" id="input_id" value="">
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Nama Depan *</label>
                            <div class="col-md-9">
                                <input class="form-control mb-5" name="input_nama_depan" value="" id="input_nama_depan">
                                <div class="errormsg nama-error form-control-feedback" style="display: none;">Nama  depanharus
                                    diisi</div>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Nama Belakang</label>
                            <div class="col-md-9">
                                <input class="form-control mb-5" name="input_nama_belakang" value="" id="input_nama_belakang">
                                <div class="errormsg nama-error form-control-feedback" style="display: none;">Nama belakang harus
                                    diisi</div>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Email *</label>
                            <div class="col-md-9">
                                <input class="form-control mb-5" type="email" name="input_email" value="" id="input_email">
                                <div class="errormsg nama-error form-control-feedback" style="display: none;">Email harus
                                    diisi</div>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Telepon *</label>
                            <div class="col-md-9">
                                <input class="form-control mb-5" type="number" name="input_telepon" value="" id="input_telepon">
                                <div class="errormsg nama-error form-control-feedback" style="display: none;">Telepon harus
                                    diisi</div>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Password *</label>
                            <div class="col-md-9">
                                <input class="form-control mb-5" type="password" name="input_password" value="" id="input_password">
                                <div class="errormsg nama-error form-control-feedback" style="display: none;">Telepon harus
                                    diisi</div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Tingkat *</label>
                            <div class="col-md-9">
                                <select name="input_tingkat" class="form-select mb-5">
                                    <option disabled selected value="">-- Pilih Tingkat --</option>
                                    {{-- <option value="nasional">Nasional</option> --}}
                                    <option value="provinsi">Provinsi</option>
                                    <option value="kotkab">Kota/Kabupaten</option>
                                    <option value="puskesmas" selected>Puskesmas</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Provinsi *</label>
                            <div class="col-md-9">
                                <select name="input_provinsi" class="form-select mb-5" disabled>
                                    {{-- <option value="">-- Pilih Provinsi --</option> --}}
                                    <?php
                                    foreach ($data_provinsi as $data) {
                                        if ($data['id']== Auth::user()->provinsi_id) {
                                            echo '<option selected value="' . $data['id'] . '">' . $data['nama'] . '</option>';
                                        } else {
                                            // echo '<option value="' . $data['id'] . '">' . $data['nama'] . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Kota/Kabupaten *</label>
                            <div class="col-md-9">
                                <select name="input_kotkab" id="input_kotkab" class="form-select mb-5">
                                    <option disabled selected value="">-- Pilih Kota/Kabupaten --</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Puskesmas *</label>
                            <div class="col-md-9">
                                <select name="input_puskesmas" id="input_puskesmas" class="form-select mb-5">
                                    <option disabled selected value="">-- Pilih Puskesmas --</option>
                                </select>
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
