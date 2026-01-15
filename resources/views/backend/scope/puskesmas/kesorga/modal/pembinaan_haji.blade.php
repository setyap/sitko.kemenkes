<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="modalHaji" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pembinaan Jemaah Haji</h5>
            </div>
            <div class="modal-body">
                <form action="" id="frmcreateHaji">
                    <input type="hidden" name="id_kebjas_haji" id="id_kebjas_haji" value="">

                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Alamat</label>
                        <div class="col-md-9">
                            <input class="form-control" name="alamat" id="alamat" value="">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Jumlah Calon Haji</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="jumlah_calon_haji" id="jumlah_calon_haji"
                                value="" placeholder="0" type="number">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Jumlah Calon Haji Yang diukur</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="jumlah_ukur_calon_haji"
                                id="jumlah_ukur_calon_haji" value="" placeholder="0" type="number">
                        </div>
                    </div>
                    {{-- <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Pengukuran satu kali</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="ukur_satu_kali" id="ukur_satu_kali"
                                value="" placeholder="0" type="number">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Pengukuran minimal dua kali</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="ukur_dua_kali" id="ukur_dua_kali"
                                value="" placeholder="0" type="number">
                        </div>
                    </div> --}}
                    <div class="col-md-12">
                        <div class="p-0 mt-10">
                            <h3>Kondisi Kebugaran Calon Haji</h3>
                        </div>
                        <div class="table-responsive">
                            <table class="table text-center table-striped gy-7 gs-7">
                                <thead>
                                    <tr class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                        <th>Kurang Sekali</th>
                                        <th>Kurang</th>
                                        <th>Cukup</th>
                                        <th>Baik</th>
                                        <th>Baik Sekali</th>
                                        <th colspan="2">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_haji_sangat_kurang"
                                                name="bugar_haji_sangat_kurang" value="" placeholder="0" type="number">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_haji_kurang"
                                                name="bugar_haji_kurang" value="" placeholder="0" type="number">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_haji_cukup"
                                                name="bugar_haji_cukup" value="" placeholder="0" type="number">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_haji_baik"
                                                name="bugar_haji_baik" value="" placeholder="0" type="number">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_haji_sangat_baik"
                                                name="bugar_haji_sangat_baik" value="" placeholder="0" type="number">
                                        </td>
                                        <td><input class="form-control numberOnly" name="bugar_haji_total"
                                                id="bugar_haji_total" value="" placeholder="0" type="number" readonly></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="save_Kebjas_haji()">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="btn_batal_create_haji">Batal</button>
            </div>
        </div>
    </div>
</div>
