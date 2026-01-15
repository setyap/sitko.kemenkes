<div class="modal fade" id="mdl_1_2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pelayanan Penyakit Akibat Kerja <span id="bulan_1_2"></span></h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <form action="" id="modalForm1_2">

                    <input type="hidden" id="indikator" name="indikator" value="1_2">
                    <input type="hidden" id="input_bulan_1_2" name="bulan" value="">

                    <div class="table-responsive">
                        <table class="table text-center table-striped gy-7 gs-7" id="pak_table">
                            <thead class="text-center">
                                <tr class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                    <th>Diagnosa Okupasi</th>
                                    <th>Jumlah <strong>Penyakit Akibat Kerja</strong></th>
                                    <th>Jumlah Terduga <strong>Penyakit Akibat Kerja</strong>
                                    </th>
                                    <th>Jumlah yang dirujuk <strong>Penyakit Akibat Kerja</strong></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="savePAK()">Save</button>
                {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button> --}}
            </div>
        </div>
    </div>
</div>
