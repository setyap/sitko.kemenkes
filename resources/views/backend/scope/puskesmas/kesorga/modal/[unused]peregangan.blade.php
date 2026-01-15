<div class="modal fade" id="pereganganModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Peregangan</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <p>Peregangan adalah kegiatan yang dilakukan diantara waktu kerja untuk menghilangkan kelelahan,
                    kebosanan dan meningkatkan konsentrasi bekerja</p>

                <div class="form-group row ">
                    <div class="col-lg-4">
                        <label style="font-weight: 600;">Rentang:</label>
                        <select class="form-select" name="peregangan_type">
                            <option value="">-- Pilih Rentang --</option>
                            <option value="Sehari Dua Kali">Sehari Dua Kali</option>
                            <option value="Sehari Sekali" selected="">Sehari Sekali</option>
                            <option value="Seminggu Sekali">Seminggu Sekali</option>
                            <option value="Dua Minggu Sekali">Dua Minggu Sekali</option>
                            <option value="Sebulan Sekali">Sebulan Sekali</option>
                            <option value="Tidak Melakukan">Tidak Melakukan</option>
                        </select>
                    </div>
                    <div class="col-lg-4" id="juml_peserta" style="">
                        <label class="" style="font-weight: 600;">Jumlah Peserta:</label>
                        <div class="input-group">
                            <input class="form-control numberOnly" name="peregangan_jumlah_peserta" value="16">
                            <div class="input-group-append"><span class="input-group-text"
                                    id="basic-addon2">Orang</span></div>
                        </div>
                    </div>
                    <div class="col-lg-4" id="juml_pegawai" style="">
                        <label style="font-weight: 600;">Total Pegawai:</label>
                        <div class="input-group">
                            <input class="form-control numberOnly" name="peregangan_total_pegawai" value="17">
                            <div class="input-group-append"><span class="input-group-text"
                                    id="basic-addon2">Orang</span></div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="errormsg jmlperegangan-error m--font-danger form-control-feedback text-right"
                            style="display: none;">Jumlah Peserta harus lebih kecil dari Total Pegawai</div>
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
