<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="create_ukkModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Data Pos UKK</h5>
            </div>
            <div class="modal-body">
                <form class="needs-validation" method="post" action="" enctype="multipart/form-data"
                    id="modalForm3_2">
                    <div class="">
                        <input type="hidden" name="id_ukk" id="id_ukk" value="">
                        {{-- <input type="hidden" name="provinsi_id" value="{{ $pkm['id_provinsi'] }}" />
                        <input type="hidden" name="kotkab_id" value="{{ $pkm['id_kabupaten'] }}" />
                        <input type="hidden" name="puskesmas_id" value="{{ $pkm['id'] }}" /> --}}
                        {{-- <input type="hidden" id="indikator" name="indikator" value="3_2"> --}}
                        {{-- <input type="hidden" id="input_bulan_3_2" name="bulan" value=""> --}}
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Nama Pos UKK</label>
                            <div class="col-md-9">
                                <input class="form-control mb-5" name="nama_ukk" value="" id="nama_ukk">
                                <div class="errormsg ukk-error form-control-feedback" style="display: none;">UKK harus
                                    diisi</div>
                            </div>
                        </div>

                        <div class="form-group row " id="kecamatan_div">
                            <label class="col-3 col-form-label required">Kecamatan </label>
                            <div class="col-9">
                                <select class="form-control js-select2 kecamatanclass mb-5" name="kecamatan_id"
                                    id="kecamatan_id">
                                    <option  selected>-- Pilih Kecamatan --</option>
                                </select>
                                <div class="errormsg kecamatan-error form-control-feedback" style="display: none;">
                                    Kecamatan harus
                                    diisi</div>
                            </div>
                        </div>
                        <div class="form-group row ">
                            <label class="col-md-3 col-form-label">Alamat</label>
                            <div class="col-md-9">
                                <textarea class="form-control mb-5" name="alamat" id="alamat"></textarea>
                            </div>
                        </div>



                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Sektor Jenis Usaha</label>
                            <div class="col-md-5">
                                <select class="form-control js-select2 mb-5" name="sektor_jenis_usaha">
                                    <option value=""  selected>-- Pilih Sektor Jenis Usaha--</option>
                                    <option value="Nelayan">Nelayan</option>
                                    <option value="Pertanian">Pertanian</option>
                                    <option value="UMKM">UMKM</option>
                                    <!-- <option value="Pengrajin" >Pengrajin</option> -->
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Jumlah Anggota</label>
                            <div class="col-md-9">
                                <div class="form-group row">
                                    <div class="col-md-5">
                                        <div class="input-group">
                                            <input type="text" class="form-control mb-5" placeholder="0"
                                                aria-describedby="basic-addon2" name="jumlah_anggota" id="jumlah_anggota" value="">
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Jumlah Kader</label>
                            <div class="col-md-9">
                                <div class="form-group row">
                                    <div class="col-md-5">
                                        <div class="input-group">
                                            <input type="text" class="form-control mb-5" placeholder="0"
                                                aria-describedby="basic-addon2" name="jumlah_kader" id="jumlah_kader" value="">
                                            <div class="input-group-append"><span class="input-group-text"
                                                    id="basic-addon2">Orang</span></div>
                                        </div>
                                        <div class="errormsg jmlkader-error form-control-feedback"
                                            style="display: none;">Jumlah
                                            kader tidak dapat melebihi jumlah anggota</div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Potensi Risiko Kesehatan di Tempat Kerja yang paling
                                Dominan</label>
                            <div class="col-md-5" style="align-self: center">
                                <select class="form-control m-input js-select2 mb-5" name="potensi_risiko">
                                    <option value="" selected>-- Pilih Potensi Risiko Kesehatan--</option>
                                    <option value="fisika">Fisika</option>
                                    <option value="kimia">Kimia</option>
                                    <option value="biologi">Biologi</option>
                                    <option value="ergonomi">Ergonomi</option>
                                    <option value="psikososial">Psikososial</option>
                                </select>
                            </div>
                        </div>
                        {{-- <div class="form-group row">
                            <label class="col-md-3 col-form-label">Dilakukan Pembinaan Pos UKK</label>
                            <div class="col-md-9" style="align-self: center">
                                <div class="row">
                                    <div class="form-check col-md-2">
                                        <input class="form-check-input" type="radio" value="Ya"
                                            id="flexCheckDefault1" name="aktivitas_ukk" />
                                        <label class="form-check-label" for="flexCheckDefault1">
                                            Ya
                                        </label>
                                    </div>
                                    <div class="form-check col-md-2">
                                        <input class="form-check-input" type="radio" value="Tidak"
                                            id="flexCheckChecked1" name="aktivitas_ukk" checked />
                                        <label class="form-check-label" for="flexCheckChecked1">
                                            Tidak
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Tahun Pembentukan</label>
                            <div class="col-md-9">
                                <div class="form-group row">
                                    <div class="col-md-5">
                                        <div class="input-group date">
                                            <select class="form-control m-input js-select2 tahunclass mb-5"
                                                name="tanggal_pembentukan" id="tanggal_pembentukan">
                                                @php
                                                    $yearnow = date('Y');
                                                    $yearmin = '1970';

                                                    for ($i = $yearnow; $i >= $yearmin; $i--) {
                                                        if ($tahun == $i) {
                                                            echo '<option value="' . $i . '" selected>' . $i . '</option>';
                                                        } else {
                                                            echo '<option value="' . $i . '">' . $i . '</option>';
                                                        }
                                                    }

                                                @endphp
                                            </select>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="saveUKK()">Save</button>
                <button type="button" class="btn btn-secondary" id="btn_batal_create">Batal</button>
            </div>
        </div>
    </div>
</div>
