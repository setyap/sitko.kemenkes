<div class="modal fade" id="create_skriningModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Skrining Kesehatan Pasien</h5>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="post" action="" enctype="multipart/form-data"
                    id="frm_skrining">
                    <div class="">
                        <input type="hidden" name="bulan" id="bulan" value="">
                        <input type="hidden" name="tahun" id="tahun" value="">
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-bold fs-5 text-gray-800">Nama Pasien</label>
                            <div class="col-md-7">
                                <input class="form-control" name="nama_pasien" value="" id="nama_pasien"style="text-transform: capitalize;"
                                    placeholder="Nama Pasien" required >
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-bold fs-5 text-gray-800">Jenis Kelamin</label>
                            <div class="col-md-7">
                                <select class="form-select" name="jenis_kelamin" id="jenis_kelamin" required>
                                    <option disabled selected>-- Pilih Jenis Kelamin --</option>
                                    <option value="1">Laki-laki</option>
                                    <option value="2">Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-bold fs-5 text-gray-800">Usia</label>
                            <div class="col-md-7">
                                <input class="form-control" type="number" name="usia" value="" id="usia"
                                    placeholder="0" required>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-bold fs-5 text-gray-800">Nama Tempat Kerja</label>
                            <div class="col-md-7">
                                <input class="form-control" type="text" name="nama_tempat_kerja" value=""style="text-transform: capitalize;"
                                    id="nama_tempat_kerja" placeholder="Nama Tempat Kerja" required>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-bold fs-5 text-gray-800">Jenis Tempat Kerja</label>
                            <div class="col-md-7">
                                <select class="form-select" name="jenis_tempat_kerja" id="jenis_tempat_kerja" required>
                                    <option disabled selected>-- Pilih Jenis Tempat Kerja --</option>
                                    <option value="1">Formal</option>
                                    <option value="2">Informal</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-bold fs-5 text-gray-800">Fisik</label>
                            <div class="col-md-7">
                                <select class="form-select" name="fisik" id="fisik" required>
                                    <option disabled selected>-- Pilih Salah Satu --</option>
                                    <option value="1">Normal</option>
                                    <option value="2">Kelainan</option>
                                </select>
                            </div>
                        </div>
                        <br>
                        <div class="form-group row ">
                            <div class="col-md-9 fw-bold fs-5 text-gray-800">Pemeriksaan Kesehatan Wajib</div>
                            {{-- <div class="col-md-3 fw-bold fs-5 text-gray-800">Jumlah Pekerja</div> --}}
                        </div>
                        <div class="col-md-12 mb-5">
                            <div class="table-responsive">
                                <table class="table text-center table-striped gy-7 gs-7">
                                    <thead>
                                        <tr class="fw-semibold fs-7 text-gray-800 border-bottom-2 border-gray-200">
                                            <th>Tinggi Badan (Centimeter/cm)</th>
                                            <th>Berat Badan (Kilogram/kg)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="">
                                                <input class="form-control numberOnly" id="tinggi_badan"
                                                    name="tinggi_badan" value="" placeholder="0 cm" type="number"required>
                                            </td>
                                            <td class="">
                                                <input class="form-control numberOnly" id="berat_badan"
                                                    name="berat_badan" value="" placeholder="0 kg" type="number"required>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-semibold fs-7 text-gray-800">Indeks Massa Tubuh
                                (IMT)</label>
                            <div class="col-md-7">
                                <select class="form-select" name="index_massa_tubuh" id="index_massa_tubuh" required>
                                    <option disabled selected>-- Pilih Salah Satu --</option>
                                    <option value="1">&lt; 17 SD</option>
                                    <option value="2">17 - 18.5 SD</option>
                                    <option value="3">18.5 - 25 SD</option>
                                    <option value="4">25 - 27 SD</option>
                                    <option value="5">&gt; 27 SD</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-semibold fs-7 text-gray-800">Lingkar Perut</label>
                            <div class="col-md-7">
                                <select class="form-select" name="lingkar_perut" id="lingkar_perut" required>
                                    <option disabled selected>-- Pilih Salah Satu --</option>
                                    <option value="1">Normal (L &le; 90cm, P &le; 80cm)</option>
                                    <option value="2">Beresiko (L &gt; 90cm, P &gt; 80cm)</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-semibold fs-7 text-gray-800">Tekanan Darah</label>
                            <div class="col-md-7">
                                <select class="form-select" name="tekanan_darah" id="tekanan_darah" required>
                                    <option disabled selected>-- Pilih Salah Satu --</option>
                                    <option value="1">Normal (120/&lt;80 mmHg)</option>
                                    <option value="2">Pre HT (120-139/80-89 mmHg)</option>
                                    <option value="3">HT Tingkat I (140-159/90-99 mmHg)</option>
                                    <option value="4">HT Tingkat II (&ge;160/100 mmHg)</option>
                                    <option value="5">HT Sistolik Terisolasi (&ge;140/&lt;90 mmHg)</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-semibold fs-7 text-gray-800">Gula Darah Sewaktu</label>
                            <div class="col-md-7">
                                <select class="form-select" name="gula_darah" id="gula_darah" required>
                                    <option disabled selected>-- Pilih Salah Satu --</option>
                                    <option value="1">GDS Normal (&lt;200 mg/dl)</option>
                                    <option value="2">Pre DM (140 mg/dl - 199 mg/dl)</option>
                                    <option value="3">Diabetes (&gt; 200 mg/dl)</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-semibold fs-7 text-gray-800">Gangguan Pendengaran</label>
                            <div class="col-md-7">
                                <select class="form-select" name="gangguan_pendengaran" id="gangguan_pendengaran" required>
                                    <option disabled selected>-- Pilih Salah Satu --</option>
                                    <option value="1">Tidak Ada Gangguan</option>
                                    <option value="2">Ada Gangguan</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-semibold fs-7 text-gray-800">Gangguan Penglihatan</label>
                            <div class="col-md-7">
                                <select class="form-select" name="gangguan_penglihatan" id="gangguan_penglihatan" required>
                                    <option disabled selected>-- Pilih Salah Satu --</option>
                                    <option value="1">Tidak Ada Gangguan</option>
                                    <option value="2">Ada Gangguan</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-semibold fs-7 text-gray-800">Skrining PPOK dengan kuesioner PUMA</label>
                            <div class="col-md-7">
                                <select class="form-select" name="ppok_puma" id="ppok_puma" required>
                                    <option disabled selected>-- Pilih Salah Satu --</option>
                                    <option value="1">Score &lt;6</option>
                                    <option value="2">Score &ge;6</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12 mb-5">
                            <div class="p-0">
                                <div class="col-form-label fs-7">Pemeriksaan IVA dan SADANIS</div>
                            </div>
                            <div class="table-responsive">
                                <table class="table text-center table-striped gy-7 gs-7">
                                    <thead>
                                        <tr class="fw-semibold fs-7 text-gray-800 border-bottom-2 border-gray-200">
                                            <th>Pemeriksaan IVA</th>
                                            <th>Pemeriksaan SADANIS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="">
                                                <select class="form-select" name="pemeriksaan_iva" id="pemeriksaan_iva" required>
                                                    <option disabled selected>-- Pilih Salah Satu --</option>
                                                    <option value="1">IVA Negatif/Normal</option>
                                                    <option value="2">IVA Positif</option>
                                                    <option value="3">Curiga Kanker</option>
                                                </select>
                                            </td>
                                            <td class="">
                                                <select class="form-select" name="pemeriksaan_sadanis" id="pemeriksaan_sadanis" required>
                                                    <option disabled selected>-- Pilih Salah Satu --</option>
                                                    <option value="1">Normal</option>
                                                    <option value="2">Ada Benjolan</option>
                                                    <option value="3">Curiga Kanker</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-12 mb-5">
                            <div class="p-0">
                                <div class="col-form-label fs-7">TBC</div>
                            </div>
                            <div class="table-responsive">
                                <table class="table text-center table-striped gy-7 gs-7">
                                    <thead>
                                        <tr class="fw-semibold fs-7 text-gray-800 border-bottom-2 border-gray-200">
                                            <th>Skrining TBC</th>
                                            <th style="color: red">Hasil Penegakan Diagnosa <i
                                                class="fa fa-question-circle" id="swal_mdl_diagnosa_tbc"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="">
                                                <select class="form-select" name="tbc" id="tbc" required>
                                                    <option disabled selected>-- Pilih Salah Satu --</option>
                                                    <option value="1">Terduga TBC</option>
                                                    <option value="2">Tidak Terduga TBC</option>
                                                </select>
                                            </td>
                                            <td class="">
                                                <select class="form-select" name="penegakan_diagnosa" id="penegakan_diagnosa" required>
                                                    <option disabled selected>-- Pilih Salah Satu --</option>
                                                    <option value="1">TBC Terkonfirmasi Bakteriologis</option>
                                                    <option value="2">TBC Terdiagnosis Klinis</option>
                                                    <option value="3">TBC Ekstraparu</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-bold fs-5 text-gray-800">Kebugaran</label>
                            <div class="col-md-7">
                                <select class="form-select" name="kebugaran" id="kebugaran" required>
                                    <option disabled selected>-- Pilih Salah Satu --</option>
                                    <option value="1">Kurang</option>
                                    <option value="2">Cukup</option>
                                    <option value="3">Baik</option>
                                    <option value="4">Baik Sekali</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <label class="col-md-5 col-form-label fw-bold fs-5 text-gray-800">KESCATIN</label>
                            <div class="col-md-7">
                                <select class="form-select" name="kescatin" id="kescatin" required>
                                    <option disabled selected>-- Pilih Salah Satu --</option>
                                    <option value="1">Laik</option>
                                    <option value="2">Tidak Laik</option>
                                </select>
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
