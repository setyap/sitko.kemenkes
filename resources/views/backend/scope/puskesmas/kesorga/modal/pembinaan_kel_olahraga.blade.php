<div class="modal fade" id="mdl_7_2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pembinaan Kelompok Olahraga <span id="bulan_7_2"></h5>
                <input type="hidden" id="input_bulan_7_2" name="bulan" value="">
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#kt_tab_bumil"
                            onclick="get_Kelga_bumil()">Ibu Hamil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_lansia"
                            onclick="get_Kelga_lansia()">Lansia</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_kel_mas" onclick="get_Kelga_masyarakat()">Kelompok Olahraga Masyarakat</a>
                    </li>
                </ul>

                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="kt_tab_bumil" role="tabpanel">
                        <form action="" id="frm_kelga_bumil">
                            <div class="mt-10">
                                <h3>Pembinaan Senam Ibu Hamil</h3>
                                <p>Kegiatan yang dilaksanakan bersama dengan program KIA untuk senam pada kelompok ibu
                                    hamil
                                </p>

                                <div class="form-group row">
                                    <label for="example-text-input" class="col-4 col-form-label">Jumlah Kelompok</label>
                                    <div class="col-6">
                                        <input class="form-control numberOnly" name="senam_hamil_kelompok"
                                            value="" placeholder="0" type="number">
                                    </div>
                                </div>
                                <br>
                                <div class="form-group row">
                                    <label for="example-text-input" class="col-4 col-form-label">Total Peserta</label>
                                    <div class="col-6">
                                        <input class="form-control numberOnly" name="senam_hamil_total" value=""
                                            placeholder="0" type="number">
                                    </div>
                                </div>
                            </div>
                        </form>
                        <button type="submit" class="btn btn-primary mt-10" onclick="save_Bumil()">Save</button>
                    </div>

                    <div class="tab-pane fade" id="kt_tab_lansia" role="tabpanel">
                        <div class="mt-10">
                            <h3>Pembinaan senam lansia</h3>
                            <p>Kegiatan yang dilaksanakan bersama dengan program KIA untuk senam pada kelompok lansia
                            </p>

                            <form action="" id="frm_kelga_lansia">
                                <div class="form-group row">
                                    <label for="example-text-input" class="col-4 col-form-label">Jumlah Kelompok</label>
                                    <div class="col-6">
                                        <input class="form-control numberOnly" name="senam_lansia_kelompok"
                                            value="" placeholder="0" type="number">
                                    </div>
                                </div>
                                <br>
                                <div class="form-group row">
                                    <label for="example-text-input" class="col-4 col-form-label">Total Peserta</label>
                                    <div class="col-6">
                                        <input class="form-control numberOnly" name="senam_lansia_total" value=""
                                            placeholder="0" type="number">
                                    </div>
                                </div>
                            </form>
                        </div>
                        <button type="submit" class="btn btn-primary mt-10" onclick="save_Kelga_lansia()">Save</button>
                    </div>

                    <div class="tab-pane fade" id="kt_tab_kel_mas" role="tabpanel">
                        <div class="mt-10">
                            <h3>Pembinaan Kelompok Olahraga Masyarakat</h3>
                            <p>Jumlah kelompok olahraga di masyarakat yang dibina oleh puskesmas</p>
                            <a href="" class="btn btn-primary" data-bs-toggle="modal" id="btn_create_kelmas"
                                data-bs-target="#modalMasyarakat"><i
                                    class="fa fa-plus-circle"></i>&nbsp;&nbsp;Tambah</a>

                            <div class="table-responsive">
                                <table class="table table-striped gy-7 gs-7 text-center" id="tbl_kelmas">
                                    <thead>
                                        <tr
                                            class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200 ">
                                            <th>#</th>
                                            <th>Jumlah Kelompok yang dibina</th>
                                            <th>Jenis Kelompok</th>
                                            <th>Total Kelompok</th>
                                            <th>Total Anggota yang dibina</th>
                                            <th style="text-align: center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="btn_batal_kelga">Batal</button>
            </div>
        </div>
    </div>
</div>
