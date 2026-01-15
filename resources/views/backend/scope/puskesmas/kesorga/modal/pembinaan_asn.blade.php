<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="modalAsn" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pembinaan Kebugaran ASN Tingkat Kecamatan</h5>
            </div>
            <div class="modal-body">
                <form action="" id="frmcreateASN">
                    <input type="hidden" name="id_kebjas_asn" id="id_kebjas_asn" value="">
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Jenis Instansi</label>
                        <div class="col-md-9">
                            <select class="form-control" name="jenis_instansi">
                                <option value="" selected="">--Pilih Jenis Instansi --</option>
                                <option value="PEMDA">PEMDA</option>
                                <option value="KESEHATAN">KESEHATAN</option>
                                <option value="PENDIDIKAN">PENDIDIKAN</option>
                                <option value="PERTANIAN/PERKEBUNAN">PERTANIAN/PERKEBUNAN</option>
                                <option value="LAIN-LAIN">LAIN-LAIN</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Lokasi Kegiatan (SKPD 1-5)</label>
                        <div class="col-md-9">
                            <textarea class="form-control" name="lokasi_kegiatan" id="select-map-address"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Jumlah yang diukur</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="jumlah_ukur" id="jumlah_ukur"
                                value="" placeholder="0">
                            <div class="errormsg jmlukur-error form-control-feedback mt-3" style="display: none;">Jumlah
                                yang diukur harus lebih kecil dibanding Total Pegawai.</div>
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Total Pegawai</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="total_pegawai" id="total_pegawai"
                                value="" placeholder="0">
                        </div>
                    </div>
                    {{-- <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Pengukuran satu kali</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="ukur_satu_kali" id="ukur_satu_kali"
                                value="" placeholder="0">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-md-3 col-form-label fw-bolder">Pengukuran minimal dua kali</label>
                        <div class="col-md-9">
                            <input class="form-control" type="number" name="ukur_dua_kali" id="ukur_dua_kali"
                                value="" placeholder="0">
                        </div>
                    </div> --}}
                    <div class="col-md-12">
                        <div class="p-0 mt-10">
                            <h3>Kondisi Kebugaran Pegawai</h3>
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
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_pegawai_sangat_kurang"
                                                name="bugar_pegawai_sangat_kurang" value="" placeholder="0">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_pegawai_kurang"
                                                name="bugar_pegawai_kurang" value="" placeholder="0">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_pegawai_cukup"
                                                name="bugar_pegawai_cukup" value="" placeholder="0">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_pegawai_baik"
                                                name="bugar_pegawai_baik" value="" placeholder="0">
                                        </td>
                                        <td class="">
                                            <input class="form-control numberOnly" id="bugar_pegawai_sangat_baik"
                                                name="bugar_pegawai_sangat_baik" value="" placeholder="0">
                                        </td>
                                        <td><input class="form-control numberOnly" name="bugar_pegawai_total"
                                                id="bugar_pegawai_total" value="" placeholder="0" readonly>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="save_Kebjas_pekerja()">Simpan</button>
                <button type="button" class="btn btn-secondary" id="btn_batal_create_Asn">Batal</button>
            </div>
        </div>
    </div>
</div>
