<div class="modal fade" id="create_skriningModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Skrining Kesehatan Pada Pekerja</h5>
            </div>
            <div class="modal-body">
                {{-- <form class="needs-validation" method="post" action="" enctype="multipart/form-data"
                    id="frm_skrining">
                    <div class="">
                        <input type="hidden" name="id_ukk" id="id_ukk" value="">
                        <input type="hidden" name="bulan_int" id="bulan_int" value="">
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label fw-bold fs-5 text-gray-800">Tahun</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="tahun" value="" id="tahun" readonly>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label fw-bold fs-5 text-gray-800">Bulan</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="bulan" value="" id="bulan" readonly>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label fw-bold fs-5 text-gray-800">Nama Institusi</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="institusi" value="" id="institusi">
                            </div>
                        </div>
                        <br>
                        <div class="form-group row ">
                            <div class="col-md-9 fw-bold fs-5 text-gray-800">Pemeriksaan Kesehatan Wajib</div>
                            <div class="col-md-3 fw-bold fs-5 text-gray-800">Jumlah Pekerja</div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label">Tinggi Badan / Berat Badan</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="tb_bb" value="" placeholder="0"
                                    id="tb_bb" type="number">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label">Tekanan Darah</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="Tekanan Darah" value="" placeholder="0"
                                    id="Tekanan Darah">
                            </div>
                        </div>
                        <br>
                        <div class="form-group row ">
                            <div class="col-md-9 fw-bold fs-5 text-gray-800">Pemeriksaan Kesehatan Lainnya</div>
                            <div class="col-md-3 fw-bold fs-5 text-gray-800">Jumlah Pekerja</div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label">Pengukuran Kebugaran Jasmani</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="kebjas" value="" placeholder="0"
                                    id="kebjas" type="number">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label">Pemeriksaan Kadar Gula Darah</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="kadar_gula_darah" value="" placeholder="0"
                                    id="kadar_gula_darah" type="number">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label">Pemeriksaan Kadar Kolesterol</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="kadar_kolesterol" value="" placeholder="0"
                                    id="kadar_kolesterol" type="number">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label">Deteksi Kanker Leher <br> *Dengan infeksi Visual Asam
                                Asetat (IVA) bagi perempuas usia 30 - 50tahun atau sudah menikah atau sudah berhubungan
                                seksual</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="kanker_leher" value="" placeholder="0"
                                    id="kanker_leher" type="number">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label">Payudara Klinis</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="payudara_klinis" value="" placeholder="0"
                                    id="payudara_klinis" type="number">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label">Pemeriksaan Tajam Penglihatan dan
                                Pendengaran</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="ketajaman_penglihatan" value="" placeholder="0"
                                    id="ketajaman_penglihatan" type="number">
                            </div>
                        </div>
                    </div>
                </form> --}}
                <form class="needs-validation" method="post" action="" enctype="multipart/form-data"
                    id="frm_skrining">
                    <div class="">
                        <input type="hidden" name="id_skrining" id="id_skrining" value="">
                        <input type="hidden" name="bulan_int" id="bulan_int" value="">
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label fw-bold fs-5 text-gray-800">Tahun</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="tahun" value="" id="tahun" readonly>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label fw-bold fs-5 text-gray-800">Bulan</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="bulan" value="" id="bulan" readonly>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label fw-bold fs-5 text-gray-800">Nama Institusi</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="institusi" value="" id="institusi">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label fw-bold fs-5 text-gray-800">Jumlah Pekerja Yang Diskrining</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5 numberOnly" name="jumlah_skrining" value="" id="jumlah_skrining" type="number">
                            </div>
                        </div>
                        <br>
                        <div class="form-group row ">
                            <div class="col-md-9 fw-bold fs-5 text-gray-800">Pemeriksaan Kesehatan Wajib</div>
                            {{-- <div class="col-md-3 fw-bold fs-5 text-gray-800">Jumlah Pekerja</div> --}}
                        </div>
                        <div class="col-md-12">
                            <div class="p-0 mt-10">
                                <div class="col-form-label">Kategori Tinggi Badan & Berat Badan</div>
                            </div>
                            <div class="table-responsive">
                                <table class="table text-center table-striped gy-7 gs-7">
                                    <thead>
                                        <tr class="fw-semibold fs-7 text-gray-800 border-bottom-2 border-gray-200">
                                            <th>Sangat Kurus</th>
                                            <th>Kurus</th>
                                            <th>Normal</th>
                                            <th>Gemuk(Overweight)</th>
                                            <th>Obesitas</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="">
                                                <input class="form-control numberOnly" id="ttbb_sangat_kurus"
                                                    name="ttbb_sangat_kurus" value="" placeholder="0" type="number">
                                            </td>
                                            <td class="">
                                                <input class="form-control numberOnly" id="ttbb_kurus"
                                                    name="ttbb_kurus" value="" placeholder="0" type="number">
                                            </td>
                                            <td class="">
                                                <input class="form-control numberOnly" id="ttbb_normal"
                                                    name="ttbb_normal" value="" placeholder="0" type="number">
                                            </td>
                                            <td class="">
                                                <input class="form-control numberOnly" id="ttbb_gemuk"
                                                    name="ttbb_gemuk" value="" placeholder="0" type="number">
                                            </td>
                                            <td class="">
                                                <input class="form-control numberOnly" id="ttbb_obesitas"
                                                    name="ttbb_obesitas" value="" placeholder="0" type="number">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="p-0 mt-10">
                                <div class="col-form-label">Kategori Tekanan Darah</div>
                            </div>
                            <div class="table-responsive">
                                <table class="table text-center table-striped gy-7 gs-7">
                                    <thead>
                                        <tr class="fw-semibold fs-7 text-gray-800 border-bottom-2 border-gray-200">
                                            <th>Normal (120/80 mmHg)</th>
                                            <th>Prehipertensi (120-139/80-90 mmHg)</th>
                                            <th>Hipertensi derajat 1 (140-150/90-99 mmHg)</th>
                                            <th>Hipertensi derajat 2 (160/100 mmHg)</th>
                                            <th>Hipertensi Sistolik Terisolasi (>140/<90 mmHg)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="">
                                                <input class="form-control numberOnly" id="tekdar_normal"
                                                    name="tekdar_normal" value="" placeholder="0" type="number">
                                            </td>
                                            <td class="">
                                                <input class="form-control numberOnly" id="tekdar_prehipertensi"
                                                    name="tekdar_prehipertensi" value="" placeholder="0" type="number">
                                            </td>
                                            <td class="">
                                                <input class="form-control numberOnly" id="tekdar_hipertensi_1"
                                                    name="tekdar_hipertensi_1" value="" placeholder="0" type="number">
                                            </td>
                                            <td class="">
                                                <input class="form-control numberOnly" id="tekdar_hipertensi_2"
                                                    name="tekdar_hipertensi_2" value="" placeholder="0" type="number">
                                            </td>
                                            <td class="">
                                                <input class="form-control numberOnly" id="tekdar_hipertensi_sistolik"
                                                    name="tekdar_hipertensi_sistolik" value="" placeholder="0" type="number">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <br>
                        <div class="form-group row ">
                            <div class="col-md-9 fw-bold fs-5 text-gray-800">Pemeriksaan Kesehatan Lainnya</div>
                            {{-- <div class="col-md-3 fw-bold fs-5 text-gray-800">Jumlah Pekerja</div> --}}
                        </div>
                        <div class="col-md-12">
                            <div class="p-0 mt-10">
                                <div class="col-form-label">Kategori Kadar Gula Darah</div>
                            </div>
                            <div class="table-responsive">
                                <table class="table text-center table-striped gy-7 gs-7">
                                    <thead>
                                        <tr class="fw-semibold fs-7 text-gray-800 border-bottom-2 border-gray-200">
                                            <th>Diabetes</th>
                                            <th>Prediabetes</th>
                                            <th>Normal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="">
                                                <input class="form-control numberOnly" id="guldar_diabetes"
                                                    name="guldar_diabetes" value="" placeholder="0" type="number">
                                            </td>
                                            <td class="">
                                                <input class="form-control numberOnly" id="guldar_prediabetes"
                                                    name="guldar_prediabetes" value="" placeholder="0" type="number">
                                            </td>
                                            <td class="">
                                                <input class="form-control numberOnly" id="guldar_normal"
                                                    name="guldar_normal" value="" placeholder="0" type="number">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <div class="col-md-9"></div>
                            <div class="col-md-3 fw-bold fs-5 text-gray-800">Jumlah Pekerja</div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label">Pengukuran Kebugaran Jasmani</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="kebjas" value="" placeholder="0"
                                    id="kebjas" type="number">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label">Pemeriksaan Kadar Kolesterol</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="kadar_kolesterol" value="" placeholder="0"
                                    id="kadar_kolesterol" type="number">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label">Deteksi Kanker Leher <br> *Dengan infeksi Visual Asam
                                Asetat (IVA) bagi perempuas usia 30 - 50tahun atau sudah menikah atau sudah berhubungan
                                seksual</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="kanker_leher" value="" placeholder="0"
                                    id="kanker_leher" type="number">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label">Payudara Klinis</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="payudara_klinis" value="" placeholder="0"
                                    id="payudara_klinis" type="number">
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-9 col-form-label">Pemeriksaan Tajam Penglihatan dan
                                Pendengaran</label>
                            <div class="col-md-3">
                                <input class="form-control mb-5" name="ketajaman_penglihatan" value="" placeholder="0"
                                    id="ketajaman_penglihatan" type="number">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="saveSkrining()">Save</button>
                <button type="button" class="btn btn-secondary" id="btn_batal_create">Batal</button>
            </div>
        </div>
    </div>
</div>
