<div class="modal fade" id="mdl_5_1" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Peta identifikasi bahaya dan risiko di Puskesmas</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <form action="" id="modalForm5_1">
                    <p>Apakah Memiliki Peta Wilayah Risiko Penyakit</p>
                    <input type="hidden" id="indikator" name="indikator" value="5_1">

                    <div class="row">
                        <div class="form-check col-md-2">
                            <input class="form-check-input" type="radio" value="1" id="ya5_1"
                                name="data_indikator" />
                            <label class="form-check-label" for="ya5_1">
                                Ya
                            </label>
                        </div>
                        <div class="form-check col-md-2">
                            <input class="form-check-input" type="radio" value="0" id="tidak5_1"
                                name="data_indikator" checked />
                            <label class="form-check-label" for="tidak5_1">
                                Tidak
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="continueAction"
                    data-bs-dismiss="modal" onclick="indikator_Save('5_1')">Save</button>
                {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button> --}}
            </div>
        </div>
    </div>
</div>
