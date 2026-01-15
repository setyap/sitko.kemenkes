<div class="modal fade" id="senam_bersamaModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Senam Bersama</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <p>Senam bersama setiap 1 minggu sekali adalah kegiatan senam yang diikuti oleh pegawai puskesmas
                    minimal 1 kali setiap minggu</p>

                <div class="form-group row ">
                    <div class="col-lg-4">
                        <label style="font-weight: 600;">Rentang:</label>
                        <select class="form-control" name="senam_type">
                            <option value="">-- Pilih Rentang --</option>
                            <option value="Seminggu Sekali" selected="">Seminggu Sekali</option>
                            <option value="Dua Minggu Sekali">Dua Minggu Sekali</option>
                            <option value="Sebulan Sekali">Sebulan Sekali</option>
                            <option value="Tidak Melakukan">Tidak Melakukan</option>
                        </select>
                    </div>
                    <div class="col-lg-4" id="jml_senam" style="">
                        <label style="font-weight: 600;" class="">Jumlah Peserta:</label>
                        <div class="input-group m-group__noborder">
                            <input class="form-control numberOnly" name="senam_jumlah_peserta" value="16">
                            <div class="input-group-append"><span class="input-group-text"
                                    id="basic-addon2">Orang</span></div>
                        </div>
                    </div>
                    <div class="col-lg-4" style="display:none;">
                        <label style="font-weight: 600;">Total Pegawai:</label>
                        <div class="input-group m-group__noborder">
                            <input class="form-control numberOnly" name="senam_total_pegawai" value="0">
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
