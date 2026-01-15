{{-- @section('kerja_perencanaan_modal') --}}
<div class="modal fade" id="mdl_3_1" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Jabfung Pembimbing Kesehatan Kerja</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <form action="" id="modalForm3_1">
                    <p>Adanya tenaga jabatan fungsional pembimbing kesehatan kerja, minimal 1 (satu) orang Jabfung
                        Pembimbing Kesehatan Kerja</p>
                    <input type="hidden" id="indikator" name="indikator" value="3_1">
                    <input type="hidden" id="type_indikator" name="type_indikator" value="2">

                    <div class="row">
                        <div class="form-check col-md-2">
                            <input class="form-check-input" type="radio" value="1" id="ya3_1"
                                name="data_indikator" />
                            <label class="form-check-label" for="ya3_1">
                                Ya
                            </label>
                        </div>
                        <div class="form-check col-md-2">
                            <input class="form-check-input" type="radio" value="0" id="tidak3_1"
                                name="data_indikator" checked />
                            <label class="form-check-label" for="tidak3">
                                Tidak
                            </label>
                        </div>
                    </div>

                    <br>
                    <label class="form-check form-check-label">
                        <input class="form-check-input" id="reff3_1" name="reff_indikator" type="checkbox" value="1" checked>Petugas Pengelola
                        Program Kesehatan Kerja
                    </label>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="save_indikator"data-bs-dismiss="modal" onclick="indikator_Save('3_1')">Save</button>
                {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button> --}}
            </div>
        </div>
    </div>
</div>
{{-- @endsection --}}
