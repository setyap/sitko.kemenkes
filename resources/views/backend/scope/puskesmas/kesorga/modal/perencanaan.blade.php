<div class="modal fade" id="mdl_8_1" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Perencanaan</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <form action="" id="modalForm8_1">
                    <p>Perencanaan yang dilakukan oleh Puskesmas yang dibahas pada pertemuan perencanaan dan tertuang
                        dalam
                        dokumen RUK puskesmas.
                        Dan akan dibahas pada mini lokakarya</p>
                    <input type="hidden" id="indikator" name="indikator" value="8_1">


                    <div class="row">
                        <div class="form-check col-md-2">
                            <input class="form-check-input" type="radio" value="1" id="ya8_1"
                                name="data_indikator" checked />
                            <label class="form-check-label" for="ya8_1">
                                Ya
                            </label>
                        </div>
                        <div class="form-check col-md-2">
                            <input class="form-check-input" type="radio" value="0" id="tidak8_1"
                                name="data_indikator" />
                            <label class="form-check-label" for="tidak8_1">
                                Tidak
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="continueAction" data-bs-dismiss="modal"
                    onclick="indikator_Save('8_1')"">Save</button>
                {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button> --}}
            </div>
        </div>
    </div>
</div>
