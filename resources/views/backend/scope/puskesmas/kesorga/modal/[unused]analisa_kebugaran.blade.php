<div class="modal fade" id="analisakebugaranModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Analisis hasil kebugaran jasmani pegawai</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <p>Analisis hasil kebugaran pegawai dengan produktivitas adalah analisis hasil secara sederhana dari 4
                    kali pengukuran kebugaran jasmani yang dilakukan secara berkala (3 - 6 bulan sekali)</p>

                <div class="table-responsive">
                    <table class="table table-striped gy-7 gs-7">
                        <thead>
                            <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200 text-center">
                                <th>Pengukuran</th>
                                <th>Kurang Sekali</th>
                                <th>Kurang</th>
                                <th>Cukup</th>
                                <th>Baik</th>
                                <th>Baik Sekali</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row" class="align-middle">1 kali</th>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_kurang_sekali"
                                            id="bugar_kurang_sekali" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_kurang" id="bugar_kurang"
                                            value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_cukup" id="bugar_cukup"
                                            value="17">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_baik" id="bugar_baik"
                                            value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_sangat_baik"
                                            id="bugar_sangat_baik" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-disabled">
                                        <input class="form-control" id="bugar_total" value="17" disabled="">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                            </tr>
                            <tr class="errormsg bugar_1x-error m--font-danger text-right" style="display:none;">
                                <td colspan="7">Total Jumlah Analisa kebugaran 1x <strong>harus lebih kecil</strong>
                                    dari Pembinaan Kebugaran 1x</td>
                            </tr>
                            <tr>
                                <th scope="row" class="align-middle">2 kali</th>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_kurang_sekali_2x"
                                            id="bugar_kurang_sekali_2x" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_kurang_2x"
                                            id="bugar_kurang_2x" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_cukup_2x" id="bugar_cukup_2x"
                                            value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_baik_2x" id="bugar_baik_2x"
                                            value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_sangat_baik_2x"
                                            id="bugar_sangat_baik_2x" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-disabled">
                                        <input class="form-control" id="bugar_total_2x" value="0"
                                            disabled="">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                            </tr>
                            <tr class="errormsg bugar_2x-error m--font-danger text-right" style="display:none;">
                                <td colspan="7">Total Jumlah Analisa kebugaran 2x <strong>harus lebih kecil</strong>
                                    dari Pembinaan Kebugaran 2x</td>
                            </tr>
                            <tr>
                                <th scope="row" class="align-middle">3 kali</th>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_kurang_sekali_3x"
                                            id="bugar_kurang_sekali_3x" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_kurang_3x"
                                            id="bugar_kurang_3x" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_cukup_3x"
                                            id="bugar_cukup_3x" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_baik_3x"
                                            id="bugar_baik_3x" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_sangat_baik_3x"
                                            id="bugar_sangat_baik_3x" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-disabled">
                                        <input class="form-control" id="bugar_total_3x" value="0"
                                            disabled="">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                            </tr>
                            <tr class="errormsg bugar_3x-error m--font-danger text-right" style="display:none;">
                                <td colspan="7">Total Jumlah Analisa kebugaran 3x <strong>harus lebih kecil</strong>
                                    dari Pembinaan Kebugaran 3x</td>
                            </tr>
                            <tr>
                                <th scope="row" class="align-middle">4 kali</th>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_kurang_sekali_4x"
                                            id="bugar_kurang_sekali_4x" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_kurang_4x"
                                            id="bugar_kurang_4x" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_cukup_4x"
                                            id="bugar_cukup_4x" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_baik_4x"
                                            id="bugar_baik_4x" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input class="form-control numberOnly" name="bugar_sangat_baik_4x"
                                            id="bugar_sangat_baik_4x" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-disabled">
                                        <input class="form-control" id="bugar_total_4x" value="0"
                                            disabled="">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </td>
                            </tr>
                            <tr class="errormsg bugar_4x-error m--font-danger text-right" style="display:none;">
                                <td colspan="7">Total Jumlah Analisa kebugaran 4x <strong>harus lebih kecil</strong>
                                    dari Pembinaan Kebugaran 4x</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="continueAction"
                    data-bs-dismiss="modal">Lanjutkan</button>
                {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button> --}}
            </div>
        </div>
    </div>
</div>
