<div class="modal fade" id="mdl_8_2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog">
    <div class="modal-dialog " role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pelayanan Kesehatan Olahraga <span id="bulan_8_2"></h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <form action="" id="modalForm8_2">
                    {{-- <p>Kegiatan yang dilaksanakan bersama dengan program KIA untuk senam pada kelompok ibu hamil</p> --}}

                    <input type="hidden" id="indikator" name="indikator" value="8_2">
                    <input type="hidden" id="input_bulan_8_2" name="bulan" value="">

                    <div class="form-group row">
                        <label for="example-text-input" class="col-8 col-form-label">Jumlah orang yang dilayani penanganan cidera olahraga</label>
                        <div class="col-4">
                            <input class="form-control numberOnly" name="cidera_olahraga" value="" placeholder="0" type="number">
                        </div>
                    </div>
                    <br>
                    <div class="form-group row">
                        <label for="example-text-input" class="col-8 col-form-label">Jumlah orang yang diedukasi latihan fisik BBTT</label>
                        <div class="col-4">
                            <input class="form-control numberOnly" name="edukasi_bbtt" value="" placeholder="0" type="number">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="save_Pel_Kesorga()">Save</button>
                <button type="button" class="btn btn-secondary" id="btn_batal_pel_kesorga">Batal</button>
            </div>
        </div>
    </div>
</div>
