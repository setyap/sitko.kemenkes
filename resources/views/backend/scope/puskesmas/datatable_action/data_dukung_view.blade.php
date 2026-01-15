{{-- @section('kerja_perencanaan_modal') --}}
<div class="modal fade" id="mdl_data_dukung" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Dukung <span id="bulan_data_dukung"></span></h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <embed id="viewPDF" type="application/pdf" src="{{ url('data_dukung/2512_012023.pdf') }}" width="100%" height="500px"></embed>
            </div>
            <div class="modal-footer">
                {{-- <button type="button" class="btn btn-primary" id="save_indikator" data-bs-dismiss="modal" onclick="indikator_Save('1_1')">Save</button> --}}
                {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button> --}}
            </div>
        </div>
    </div>
</div>
{{-- @endsection --}}
