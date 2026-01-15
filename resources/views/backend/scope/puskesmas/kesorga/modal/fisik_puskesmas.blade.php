<div class="modal fade" id="mdl_5_2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Kegiatan Peningkatan aktivitas fisik di Puskesmas <span id="bulan_5_2"></span>
                </h5>
            </div>
            <div class="modal-body">
                <form action="" id="modalForm5_2">
                    <h3>Peregangan</h3>
                    <p>Peregangan adalah kegiatan yang dilakukan diantara waktu kerja untuk menghilangkan kelelahan,
                        kebosanan dan meningkatkan konsentrasi bekerja</p>

                    <input type="hidden" id="indikator" name="indikator" value="5_2">
                    <input type="hidden" id="input_bulan_5_2" name="bulan" value="">

                    <div class="form-group row mb-10">
                        <div class="col-lg-4">
                            <label style="font-weight: 600;">Rentang:</label>
                            <select class="form-select" name="peregangan_type">
                                <option value="" selected>-- Pilih Rentang --</option>
                                <option value="Sehari Dua Kali">Sehari Dua Kali</option>
                                <option value="Sehari Sekali">Sehari Sekali</option>
                                <option value="Seminggu Sekali">Seminggu Sekali</option>
                                <option value="Dua Minggu Sekali">Dua Minggu Sekali</option>
                                <option value="Sebulan Sekali">Sebulan Sekali</option>
                                <option value="Tidak Melakukan">Tidak Melakukan</option>
                            </select>
                        </div>
                        {{-- <div class="col-lg-4" id="juml_peserta" style="">
                            <label class="" style="font-weight: 600;">Jumlah Peserta:</label>
                            <div class="input-group">
                                <input class="form-control numberOnly" type="number" name="peregangan_jumlah_peserta" value="" placeholder="0">
                                <div class="input-group-append"><span class="input-group-text"
                                        id="basic-addon2">Orang</span></div>
                            </div>
                        </div>
                        <div class="col-lg-4" id="juml_pegawai" style="">
                            <label style="font-weight: 600;">Total Pegawai:</label>
                            <div class="input-group">
                                <input class="form-control numberOnly" type="number" name="peregangan_total_pegawai" value="" placeholder="0">
                                <div class="input-group-append"><span class="input-group-text"
                                        id="basic-addon2">Orang</span></div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="errormsg jmlperegangan-error m--font-danger form-control-feedback text-right"
                                style="display: none;">Jumlah Peserta harus lebih kecil dari Total Pegawai</div>
                        </div> --}}
                    </div>

                    <h3>Senam Bersama</h3>
                    <p>Senam bersama setiap 1 minggu sekali adalah kegiatan senam yang diikuti oleh pegawai puskesmas
                        minimal 1 kali setiap minggu</p>

                    <div class="form-group row mb-10">
                        <div class="col-lg-4">
                            <label style="font-weight: 600;">Rentang:</label>
                            <select class="form-select" name="senam_type">
                                <option value="" selected>-- Pilih Rentang --</option>
                                <option value="Seminggu Sekali">Seminggu Sekali</option>
                                <option value="Dua Minggu Sekali">Dua Minggu Sekali</option>
                                <option value="Sebulan Sekali">Sebulan Sekali</option>
                                <option value="Tidak Melakukan">Tidak Melakukan</option>
                            </select>
                        </div>
                        {{-- <div class="col-lg-4" id="jml_senam" style="">
                            <label style="font-weight: 600;" class="">Jumlah Peserta:</label>
                            <div class="input-group m-group__noborder">
                                <input class="form-control numberOnly" type="number" name="senam_jumlah_peserta" value="" placeholder="0">
                                <div class="input-group-append"><span class="input-group-text"
                                        id="basic-addon2">Orang</span></div>
                            </div>
                        </div>
                        <div class="col-lg-4" style="display:none;">
                            <label style="font-weight: 600;">Total Pegawai:</label>
                            <div class="input-group m-group__noborder">
                                <input class="form-control numberOnly" type="number" name="senam_total_pegawai" value="" placeholder="0">
                                <div class="input-group-append"><span class="input-group-text"
                                        id="basic-addon2">Orang</span></div>
                            </div>
                        </div> --}}
                    </div>

                    <h3>Pemeriksaan Kebugaran</h3>
                    <p>Pembinaan kebugaran jasmani bagi pegawai Puskesmas adalah kegiatan pengukuran kebugaran jasmani.
                    </p>

                    <div class="form-group row">
                        <div class="col-lg-4" id="juml_peserta" style="">
                            <label class="" style="font-weight: 600;">Jumlah Peserta Yang Diukur Kebugaran:</label>
                            <div class="input-group">
                                <input class="form-control numberOnly" type="number" name="bugar_jumlah_peserta" value="" placeholder="0">
                                <div class="input-group-append"><span class="input-group-text"
                                        id="basic-addon2">Orang</span></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-10">
                        <div class="table-responsive">
                            <table class="table table-striped gy-7 gs-7">
                                <thead>
                                    <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200 text-center">
                                        <th>Kurang Sekali</th>
                                        <th>Kurang</th>
                                        <th>Cukup</th>
                                        <th>Baik</th>
                                        <th>Baik Sekali</th>
                                        {{-- <th>Total</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="input-group">
                                                <input class="form-control numberOnly" name="bugar_kurang_sekali"
                                                    id="bugar_kurang_sekali" type='number' placeholder="0" value="">
                                                <div class="input-group-append"><span class="input-group-text"
                                                        id="basic-addon2">Orang</span></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input class="form-control numberOnly" name="bugar_kurang"
                                                    id="bugar_kurang" type='number' placeholder="0" value="">
                                                <div class="input-group-append"><span class="input-group-text"
                                                        id="basic-addon2">Orang</span></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input class="form-control numberOnly" name="bugar_cukup"
                                                    id="bugar_cukup" type='number' placeholder="0" value="">
                                                <div class="input-group-append"><span class="input-group-text"
                                                        id="basic-addon2">Orang</span></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input class="form-control numberOnly" name="bugar_baik"
                                                    id="bugar_baik" type='number' placeholder="0" value="">
                                                <div class="input-group-append"><span class="input-group-text"
                                                        id="basic-addon2">Orang</span></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input class="form-control numberOnly" name="bugar_sangat_baik"
                                                    id="bugar_sangat_baik" type='number' placeholder="0" value="">
                                                <div class="input-group-append"><span class="input-group-text"
                                                        id="basic-addon2">Orang</span></div>
                                            </div>
                                        </td>
                                        {{-- <td>
                                            <div class="input-group input-disabled">
                                                <input class="form-control" id="bugar_total" type='number' placeholder="0" value=""
                                                    disabled="">
                                                <div class="input-group-append"><span class="input-group-text"
                                                        id="basic-addon2">Orang</span></div>
                                            </div>
                                        </td> --}}
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- <div class="form-group row mb-10">
                        <div class="col-lg-3">
                            <label style="font-weight: 600;">Pengukuran <strong>satu</strong> kali:</label>
                            <div class="input-group">
                                <input class="form-control numberOnly" type="number" name="bina_ukur_satukali" value="" placeholder="0">
                                <div class="input-group-append"><span class="input-group-text"
                                        id="basic-addon2">Orang</span></div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <label style="font-weight: 600;" class="">Pengukuran <strong>dua</strong>
                                kali:</label>
                            <div class="input-group">
                                <input class="form-control numberOnly" type="number" name="bina_ukur_duakali" value="" placeholder="0">
                                <div class="input-group-append"><span class="input-group-text"
                                        id="basic-addon2">Orang</span></div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <label style="font-weight: 600;">Pengukuran <strong>tiga</strong> kali:</label>
                            <div class="input-group">
                                <input class="form-control numberOnly" type="number" name="bina_ukur_tigakali" value="" placeholder="0">
                                <div class="input-group-append"><span class="input-group-text"
                                        id="basic-addon2">Orang</span></div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <label style="font-weight: 600;">Pengukuran <strong>empat</strong>
                                kali:</label>
                            <div class="input-group">
                                <input class="form-control numberOnly" type="number" name="bina_ukur_empatkali" value="" placeholder="0">
                                <div class="input-group-append"><span class="input-group-text"
                                        id="basic-addon2">Orang</span></div>
                            </div>
                        </div>
                        <div class="col-lg-4" style="display:none;">
                            <label style="font-weight: 600;">Total Pegawai:</label>
                            <div class="input-group">
                                <input class="form-control numberOnly" type="number" name="bina_total_pegawai" value="" placeholder="0">
                                <div class="input-group-append"><span class="input-group-text"
                                        id="basic-addon2">Orang</span></div>
                            </div>
                        </div>
                    </div> --}}

                    {{-- <div>
                        <h3>Analisis hasil kebugaran pegawai dengan produktivitas</h3>
                        <p>Analisis hasil kebugaran pegawai dengan produktivitas adalah analisis hasil secara sederhana
                            dari
                            4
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
                                                <input class="form-control numberOnly" name="bugar_kurang"
                                                    id="bugar_kurang" value="0">
                                                <div class="input-group-append"><span class="input-group-text"
                                                        id="basic-addon2">Orang</span></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input class="form-control numberOnly" name="bugar_cukup"
                                                    id="bugar_cukup" value="17">
                                                <div class="input-group-append"><span class="input-group-text"
                                                        id="basic-addon2">Orang</span></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input class="form-control numberOnly" name="bugar_baik"
                                                    id="bugar_baik" value="0">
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
                                                <input class="form-control" id="bugar_total" value="17"
                                                    disabled="">
                                                <div class="input-group-append"><span class="input-group-text"
                                                        id="basic-addon2">Orang</span></div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="errormsg bugar_1x-error m--font-danger text-right"
                                        style="display:none;">
                                        <td colspan="7">Total Jumlah Analisa kebugaran 1x <strong>harus lebih
                                                kecil</strong>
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
                                                <input class="form-control numberOnly" name="bugar_cukup_2x"
                                                    id="bugar_cukup_2x" value="0">
                                                <div class="input-group-append"><span class="input-group-text"
                                                        id="basic-addon2">Orang</span></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input class="form-control numberOnly" name="bugar_baik_2x"
                                                    id="bugar_baik_2x" value="0">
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
                                    <tr class="errormsg bugar_2x-error m--font-danger text-right"
                                        style="display:none;">
                                        <td colspan="7">Total Jumlah Analisa kebugaran 2x <strong>harus lebih
                                                kecil</strong>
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
                                    <tr class="errormsg bugar_3x-error m--font-danger text-right"
                                        style="display:none;">
                                        <td colspan="7">Total Jumlah Analisa kebugaran 3x <strong>harus lebih
                                                kecil</strong>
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
                                    <tr class="errormsg bugar_4x-error m--font-danger text-right"
                                        style="display:none;">
                                        <td colspan="7">Total Jumlah Analisa kebugaran 4x <strong>harus lebih
                                                kecil</strong>
                                            dari Pembinaan Kebugaran 4x</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div> --}}

                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="Save_FisikKesmas()">Save</button>
                <button type="button" class="btn btn-secondary" id="btn_batal_fisik_kesmas">Batal</button>
            </div>
        </div>
    </div>
</div>
