<div class="modal fade" id="kebugaranModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pembinaan kebjas pegawai Puskesmas</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <p>Pembinaan kebugaran jasmani bagi pegawai Puskesmas adalah kegiatan pengukuran kebugaran jasmani.</p>

                <div class="form-group row ">
                    <div class="col-lg-3">
                        <label style="font-weight: 600;">Pengukuran <strong>satu</strong> kali:</label>
                        <div class="input-group">
                            <input class="form-control numberOnly" name="bina_ukur_satukali" value="17">
                            <div class="input-group-append"><span class="input-group-text"
                                    id="basic-addon2">Orang</span></div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <label style="font-weight: 600;" class="">Pengukuran <strong>dua</strong>
                            kali:</label>
                        <div class="input-group">
                            <input class="form-control numberOnly" name="bina_ukur_duakali" value="0">
                            <div class="input-group-append"><span class="input-group-text"
                                    id="basic-addon2">Orang</span></div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <label style="font-weight: 600;">Pengukuran <strong>tiga</strong> kali:</label>
                        <div class="input-group">
                            <input class="form-control numberOnly" name="bina_ukur_tigakali" value="0">
                            <div class="input-group-append"><span class="input-group-text"
                                    id="basic-addon2">Orang</span></div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <label style="font-weight: 600;">Pengukuran <strong>empat</strong>
                            kali:</label>
                        <div class="input-group">
                            <input class="form-control numberOnly" name="bina_ukur_empatkali" value="0">
                            <div class="input-group-append"><span class="input-group-text"
                                    id="basic-addon2">Orang</span></div>
                        </div>
                    </div>
                    <div class="col-lg-4" style="display:none;">
                        <label style="font-weight: 600;">Total Pegawai:</label>
                        <div class="input-group">
                            <input class="form-control numberOnly" name="bina_total_pegawai" value="0">
                            <div class="input-group-append"><span class="input-group-text"
                                    id="basic-addon2">Orang</span></div>
                        </div>
                    </div>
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
