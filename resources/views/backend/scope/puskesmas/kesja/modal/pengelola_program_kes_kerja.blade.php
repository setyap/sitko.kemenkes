{{-- @section('kerja_perencanaan_modal') --}}
<div class="modal fade" id="mdl_2_1" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pengelola Program Kesehatan Kerja</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <form action="" id="modalForm2_1">
                    <input type="hidden" id="indikator" name="indikator" value="2_1">
                    <input type="hidden" id="type_indikator" name="type_indikator" value="1">
                    <label class="form-check form-check-label">
                        <input class="form-check-input" name="data_indikator" type="checkbox" value="1" id="penjabkk" checked>Petugas
                        Pengelola Program Kesehatan Kerja
                    </label>
                    <div id="petugasterlatih" class="mt-3" style="margin-left: 30px;">
                        <p>Apakah petugas terlatih kesehatan kerja?</p>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" value="1" id="ya2_1"
                                name="reff_indikator" />
                            <label class="form-check-label" for="ya2_1">
                                Ya
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="0" id="tidak2_1"
                                name="reff_indikator" checked />
                            <label class="form-check-label" for="tidak2">
                                Tidak
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="save_indikator"data-bs-dismiss="modal" onclick="indikator_Save('2_1')">Save</button>
                {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button> --}}
            </div>
        </div>
    </div>
</div>
{{-- @endsection --}}
