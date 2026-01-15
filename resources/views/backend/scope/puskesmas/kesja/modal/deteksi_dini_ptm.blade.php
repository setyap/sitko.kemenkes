<div class="modal fade" id="mdl_2_2" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Deteksi dini Penyakit Tidak Menular <span id="bulan_2_2"></span> </h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <form action="" id="modalForm2_2">
                    <p>Deteksi Dini Penyakit Tidak menular (PTM) dan Penyakit Menular (PM), KAK bagi petugas Puskesmas
                    </p>
                    <input type="hidden" id="indikator" name="indikator" value="2_2">
                    <input type="hidden" id="input_bulan_2_2" name="bulan" value="">

                    <div class="row">
                        <div class="form-check col-md-2">
                            <input class="form-check-input" type="checkbox" value="1" id="ya2_2"
                                name="data_indikator" />
                            <label class="form-check-label" for="ya2_2">
                                Ada
                            </label>
                        </div>
                        {{-- <div class="form-check col-md-2">
                            <input class="form-check-input" type="radio" value="0" id="tidak2_2"
                                name="data_indikator" />
                            <label class="form-check-label" for="tidak2_2">
                                Tidak
                            </label>
                        </div> --}}
                    </div>
                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal"
                    onclick="indikator_Save('2_2')">Save</button>
                {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button> --}}
            </div>
        </div>
    </div>
</div>
