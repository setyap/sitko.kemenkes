<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="modalMasyarakat" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kelompok Masyarat</h5>
            </div>
            <div class="modal-body">
                <form action="" id="frmcreateKelmas">
                    <input type="hidden" name="id_kelga_kelmas" id="id_kelga_kelmas" value="">

                    <div class="form-group row mb-5">
                        <label class="col-md-6 col-form-label fw-bolder">Jumlah Kelompok yang dibina</label>
                        <div class="col-md-6">
                            <input class="form-control" type="number" name="jumlah_kelompok_bina"
                                id="jumlah_kelompok_bina" value="" placeholder="0" type="number">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-6 col-form-label fw-bolder">Jenis Kelompok yang dibina</label>
                        <div class="col-md-6">
                            <input class="form-control" name="jenis_kelompok_bina" id="jenis_kelompok_bina"
                                value="" placeholder="Jenis Kelompok Dibina">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-6 col-form-label fw-bolder">Total Kelompok Olahraga</label>
                        <div class="col-md-6">
                            <input class="form-control" name="total_kelompok" id="total_kelompok" value="" placeholder="0" type="number">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-6 col-form-label fw-bolder">Total Anggota Kelompok</label>
                        <div class="col-md-6">
                            <input class="form-control" name="total_anggota" id="total_anggota" value="" placeholder="0" type="number">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="save_Kelga_masyarakat()">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="btn_batal_create_kelmas">Batal</button>
            </div>
        </div>
    </div>
</div>
