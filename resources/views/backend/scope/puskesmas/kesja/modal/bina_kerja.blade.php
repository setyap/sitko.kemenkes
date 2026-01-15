<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="bina_kerja" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pembinaan Tempat Kerja</h5>
            </div>
            <div class="modal-body">
                <form method="post" class="m-form--label-align-left" action="" enctype="multipart/form-data"
                    id="bina_kerja_form">
                    {{-- <input type="hidden" name="_token" value="uei3TAcWP7W9u2017Dq7FKLG4CyzDxt8kZTf7xVd"> --}}
                    <input type="hidden" name="id_bina_kerja" id="id_bina_kerja" value="">
                    {{-- <input type="text" name="bulan_bina_kerja" id="bulan_bina_kerja" value=""> --}}
                    <div class="col-md-12">
                        <div>
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Upaya Kesehatan Kerja</label>
                                <div class="col-sm-8">
                                    <div class="mb-4">
                                        <label class="form-control-label" style="font-weight: 800">Melaksanakan upaya promotif kesehatan
                                            di tempat
                                            kerja :</label>
                                        <div class="">
                                            <label class="form-check form-check-label mb-5">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="pelaksanaan5r" name="pelaksanaan5r">Pelaksanaan
                                                5R (Rapih, Resik, Rajin, Ringkas, Rawat)
                                            </label>
                                            <label class="form-check form-check-label mb-5">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="pengetahuan_kesehatan" name="pengetahuan_kesehatan">Peningkatan
                                                pengetahuan kesehatan (penyuluhan, banner, poster)
                                            </label>
                                            <label class="form-check form-check-label mb-5">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="kespro" name="kespro">Pelayanan kesehatan
                                                reproduksi di tempat kerja (KB, ANC, kelas ibu hamil)
                                            </label>
                                            <label class="form-check form-check-label mb-5">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="ruang_asi" name="ruang_asi">Penyediaan Ruang
                                                ASI
                                            </label>
                                            <label class="form-check form-check-label mb-5">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="perilaku_sehat" name="perilaku_sehat">Penerapan
                                                Germas di Tempat Kerja (penyediaan makanan sehat, Kawasan Tanpa Rokok,
                                                olahraga, dll)
                                            </label>
                                            <label class="form-check form-check-label mb-5">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="gizi_pekerja" name="gizi_pekerja">Gizi Pekerja
                                            </label>
                                        </div>
                                    </div>
                                    <div class="">
                                        <label class="form-control-label"  style="font-weight: 800">Melaksanakan upaya preventif di tempat kerja,
                                            diantaranya :</label>
                                        <div class="">
                                            <label class="form-check form-check-label mb-5">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="k3" name="k3">Penerapan Sistem
                                                Manajemen K3
                                            </label>
                                            <label class="form-check form-check-label mb-5">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="identifikasi_bahaya" name="identifikasi_bahaya">Identifikasi
                                                potensi bahaya di tempat kerja
                                            </label>
                                            <label class="form-check form-check-label mb-5">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="penyediaan_apd" name="penyediaan_apd">Penyediaan
                                                Alat Pelindung Diri (APD)
                                            </label>
                                            <label class="form-check form-check-label mb-5">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="periksa_berkala" name="periksa_berkala">Pemeriksaan
                                                kesehatan berkala
                                            </label>
                                            <label class="form-check form-check-label mb-5">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="periksa_bugar" name="periksa_bugar">Pemeriksaan
                                                kebugaran jasmani
                                            </label>
                                            <label class="form-check form-check-label mb-5">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="dll" name="dll">Dan lain-lain
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="form-group">
                                <label class="col-md-4 col-form-label">Apakah sudah melaksanakan GP2SP?</label>
                                <div class="row">
                                    <div class="form-check col-md-2">
                                        <input class="form-check-input" type="checkbox" value="1"
                                            id="gp2sp_ya" name="gp2sp" />
                                        <label class="form-check-label" for="gp2sp_ya">
                                            Ya
                                        </label>
                                    </div>
                                    <div class="form-check col-md-2">
                                        <input class="form-check-input" type="radio" value="Tidak"
                                            id="gp2sp_tidak" name="radio1" checked />
                                        <label class="form-check-label" for="gp2sp_tidak">
                                            Tidak
                                        </label>
                                    </div>
                                </div>
                            </div> --}}
                        </div>

                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="Save_Bina_kerja()" data-bs-dismiss="modal">Save</button>
                <button type="button" class="btn btn-secondary" id="btn_batal_bina">Batal</button>
            </div>
        </div>
    </div>
</div>
