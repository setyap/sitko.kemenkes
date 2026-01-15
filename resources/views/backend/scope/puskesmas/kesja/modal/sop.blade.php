<div class="modal fade" id="mdl_4_1" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">SOP</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <form action="" id="modalForm4_1">
                    {{-- <p>Adanya perencanaan kegiatan kesehatan kerja internal dan external di Puskesmas yang tercantum
                    dalam dokumen Rencanaan Usulan Kegiatan (RUK) dan dibahas dalam minilokakarya dalam
                    pelaksanaan kegiatan</p> --}}
                    <input type="hidden" id="indikator" name="indikator" value="4_1">


                    <div class="row">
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
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="save_indikator" data-bs-dismiss="modal" onclick="indikator_Save('4_1')">Save</button>
                {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button> --}}
            </div>
        </div>
    </div>
</div>
