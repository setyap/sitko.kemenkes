<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="mdl_bulanan" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mdl_title">SOP </h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <form action="" id="modalBulanan">
                    <p>Apakah anda ingin melakukan pengisian <span id="title_qust"></span>?</p>
                    <input type="Hidden" id="indikator_id" name="indikator" value="">
                    <input type="hidden" id="input_bulan" name="bulan" value="">


                    <label class="form-check form-check-label">
                        <input class="form-check-input" name="data_indikator" type="checkbox" value="1" id="cb_bulan" >Ya
                    </label>


                    {{-- <div class="row">
                        <div class="form-check col-md-2">
                            <input class="form-check-input" type="radio" value="1" id="ya4_1"
                                name="data_indikator" checked/>
                            <label class="form-check-label" for="ya4_1">
                                Ya
                            </label>
                        </div>
                        <div class="form-check col-md-2">
                            <input class="form-check-input" type="radio" value="0" id="tidak4_1"
                                name="data_indikator" />
                            <label class="form-check-label" for="tidak4_1">
                                Tidak
                            </label>
                        </div>
                    </div> --}}
                </form>
            </div>
            <div class="modal-footer">
                {{-- <button type="button" class="btn btn-primary" id="save_indikator" data-bs-dismiss="modal" onclick="">Save</button> --}}
                <button type="button" class="btn btn-primary" id="save_indikator" data-bs-dismiss="modal" onclick="save_bulanan()">Lanjutkan</button>
                {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button> --}}
            </div>
        </div>
    </div>
</div>
