<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="create_puskesmas_mdl" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Puskesmas</h5>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="post" action="" enctype="multipart/form-data"
                    id="form_data">
                    <div class="">
                        <input type="hidden" name="input_id" id="input_id" value="">
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Kode Fasyankes *</label>
                            <div class="col-md-9">
                                <input class="form-control mb-5" type="number" name="input_kode" value="" id="input_kode">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Nama Fasyankes *</label>
                            <div class="col-md-9">
                                <input class="form-control mb-5" name="input_nama" value="" id="input_nama">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Alamat Fasyankes *</label>
                            <div class="col-md-9">
                                <input class="form-control mb-5" name="input_alamat" value="" id="input_alamat">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Provinsi *</label>
                            <div class="col-md-9">
                                <select name="input_provinsi" class="form-select mb-5" disabled>
                                    <option value="">-- Pilih Provinsi --</option>
                                    <?php
                                    foreach ($data_provinsi as $data) {
                                        if ($data['id']== Auth::user()->provinsi_id) {
                                            echo '<option selected value="' . $data['id'] . '">' . $data['nama'] . '</option>';
                                        } else {
                                            echo '<option value="' . $data['id'] . '">' . $data['nama'] . '</option>';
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
