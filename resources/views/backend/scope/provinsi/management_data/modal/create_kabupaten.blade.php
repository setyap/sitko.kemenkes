<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="create_kabupaten_mdl" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Kabupaten</h5>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="post" action="" enctype="multipart/form-data"
                    id="form_data">
                    <div class="">
                        <input type="hidden" name="input_id" id="input_id" value="">
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Nama </label>
                            <div class="col-md-9">
                                <div class="errormsg nama-error form-control-feedback" style="display: none; color:red">Nama harus
                                    diisi</div>
                                <input class="form-control mb-5" name="input_nama" value="" id="input_nama" placeholder="Kota Contoh / Kab. Contoh" style="text-transform:uppercase">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Kode Kabupaten </label>
                            <div class="col-md-9">
                                <div class="errormsg nama-error form-control-feedback" style="display: none; color:red">Kode harus
                                    diisi</div>
                                <input type="number" class="form-control mb-5" name="input_kode" value="" id="input_kode" placeholder="Kode Kabupaten Sesuai Kemendagri. Cth : 1111">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Provinsi </label>
                            <div class="col-md-9">
                                <div class="errormsg nama-error form-control-feedback" style="display: none; color:red">Provinsi harus
                                    diisi</div>
                                <select name="input_provinsi" class="form-select" id="input_provinsi" disabled>
                                    <option value="">-- Pilih Provinsi --</option>
                                    <?php
                                    foreach ($data_provinsi as $data) {
                                        echo '<option value="' . $data['id'] . '">' . $data['nama'] . '</option>';
                                    }
                                    ?>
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
