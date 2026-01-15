@extends('backend.parts.master')

@section('app.title', Str::title('Pembentukan UKK - Sistem Informasi Terpadu Kesehatan Kerja'))



@section('content')

    <div class="card card-flush shadow-sm">
        <div class="card-header">
            <h3 class="card-title">Data UKKS</h3>
        </div>
    </div>

    <br>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <div class="card-title">
                <h3>
                    <a href="" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createModal">
                        <i class="fa fa-plus-circle"></i>&nbsp;&nbsp;
                        Tambah
                    </a>
                </h3>
            </div>
        </div>

        <div class="card-body fs-5">
            <div class="table-responsive">
                <table class="table table-striped gy-7 gs-7">
                    <thead>
                        <tr class="fw-bold fs-5 text-gray-800">
                            <th>Pos UKK</th>
                            <th>Kecamatan</th>
                            <th>Jenis usaha</th>
                            <th>Jumlah anggota</th>
                            <th>Jumlah kader</th>
                            <th>Risiko kesehatan</th>
                            <th>Tahun pembentukan</th>
                            <th class="action" style="width: 80px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="fs-5 text-gray-800">
                        <tr>
                            <td>PRIMKOPTI 1</td>
                            <td>Jagakarsa</td>
                            <td>UMKM</td>
                            <td>47</td>
                            <td>5</td>
                            <td>fisika</td>
                            <td>2021</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="#" class="btn btn-success btn-xs" data-toggle="" data-placement="left"
                                        title="" data-original-title="View"><i class="fa-solid fa-eye"></i></a>
                                    <a href="#" class="btn btn-primary btn-xs" data-toggle="m-tooltip"
                                        data-placement="center" title="" data-original-title="Edit"><i
                                            class="fa-solid fa-pencil"></i></a>
                                    <a href="#" class="btn btn-xs btn-danger" data-target="#deleteModal22976"
                                        data-toggle="modal"><i class="fa-solid fa-trash-can"></i></a>
                                </div>

                                <!-- modal starts -->
                                <div class="modal fade" id="deleteModal22976">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form class="form-horizontal" method="post" action="">
                                                <input type="hidden" name="_token"
                                                    value="PjtV8fwl9naq1CMTTbYloHCP6w9dXkJYO47Mq1lU">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Delete: PRIMKOPTI 1</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Delete <strong>PRIMKOPTI 1 ?</strong>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default"
                                                        data-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- modal ends -->
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Pos UKK</h5>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </div>
                </div>
                <div class="modal-body">
                    <form class="needs-validation" method="post" action="" enctype="multipart/form-data"
                        id="puskesmasukk_form">
                        <input type="hidden" name="_token" value="PjtV8fwl9naq1CMTTbYloHCP6w9dXkJYO47Mq1lU">
                        <div class="">
                            <input type="hidden" name="id" value="">
                            <input type="hidden" name="provinsi_id" value="11" />
                            <input type="hidden" name="kotkab_id" value="159" />
                            <input type="hidden" name="puskesmas_id" value="2512" />
                            <div class="form-group row ">
                                <label class="col-md-3 col-form-label">Nama Pos UKK</label>
                                <div class="col-md-9">
                                    <input class="form-control mb-5" name="nama_ukk" value="" id="namaukk_id">
                                    <div class="errormsg ukk-error form-control-feedback" style="display: none;">UKK harus
                                        diisi</div>
                                </div>
                            </div>

                            <div class="form-group row " id="kecamatan_div">
                                <label class="col-3 col-form-label">Kecamatan <span class="required">*</span></label>
                                <div class="col-9">
                                    <select class="form-control js-select2 kecamatanclass mb-5" name="kecamatan_id"
                                        id="kecamatan">
                                        <option value="">-- Pilih Kecamatan --</option>
                                    </select>
                                    <div class="errormsg kecamatan-error form-control-feedback" style="display: none;">
                                        Kecamatan harus
                                        diisi</div>
                                </div>
                            </div>
                            <div class="form-group row ">
                                <label class="col-md-3 col-form-label">Alamat</label>
                                <div class="col-md-9">
                                    <textarea class="form-control mb-5" name="alamat" id="select-map-address"></textarea>
                                </div>
                            </div>



                            <div class="form-group row">
                                <label class="col-md-3 col-form-label">Sektor Jenis Usaha</label>
                                <div class="col-md-5">
                                    <select class="form-control js-select2 mb-5" name="sektor_jenis_usaha">
                                        <option value="" selected>-- Pilih Sektor Jenis
                                            Usaha--</option>
                                        <option value="Nelayan">Nelayan
                                        </option>
                                        <option value="Pertanian">
                                            Pertanian</option>
                                        <option value="UMKM">UMKM</option>
                                        <!-- <option value="Pengrajin" >Pengrajin</option> -->
                                        <option value="Lainnya">Lainnya
                                        </option>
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
                                                    aria-describedby="basic-addon2" name="jumlah_anggota" value="">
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
                                                    aria-describedby="basic-addon2" name="jumlah_kader" value="">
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
                                        <option value="" selected>-- Pilih Potensi Risiko
                                            Kesehatan--</option>
                                        <option value="fisika">Fisika</option>
                                        <option value="kimia">Kimia</option>
                                        <option value="biologi">Biologi
                                        </option>
                                        <option value="ergonomi">Ergonomi
                                        </option>
                                        <option value="psikososial">
                                            Psikososial</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label">Dilakukan Pembinaan Pos UKK</label>
                                <div class="col-md-9" style="align-self: center">
                                    <div class="row">
                                        <div class="form-check col-md-2">
                                            <input class="form-check-input" type="radio" value="Ya"
                                                id="flexCheckDefault1" name="radio1" />
                                            <label class="form-check-label" for="flexCheckDefault1">
                                                Ya
                                            </label>
                                        </div>
                                        <div class="form-check col-md-2">
                                            <input class="form-check-input" type="radio" value="Tidak"
                                                id="flexCheckChecked1" name="radio1" checked />
                                            <label class="form-check-label" for="flexCheckChecked1">
                                                Tidak
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label">Tahun Pembentukan</label>
                                <div class="col-md-9">
                                    <div class="form-group row">
                                        <div class="col-md-5">
                                            <div class="input-group date">
                                                <select class="form-control m-input js-select2 tahunclass mb-5"
                                                    name="tanggal_pembentukan" id="tanggal_pembentukan">
                                                    <option value="2022">
                                                        2022</option>
                                                    <option value="2021">
                                                        2021</option>
                                                    <option value="2020">
                                                        2020</option>
                                                    <option value="2019">
                                                        2019</option>
                                                    <option value="2018">
                                                        2018</option>
                                                    <option value="2017">
                                                        2017</option>
                                                    <option value="2016">
                                                        2016</option>
                                                    <option value="2015">
                                                        2015</option>
                                                    <option value="2014">
                                                        2014</option>
                                                    <option value="2013">
                                                        2013</option>
                                                    <option value="2012">
                                                        2012</option>
                                                    <option value="2011">
                                                        2011</option>
                                                    <option value="2010">
                                                        2010</option>
                                                    <option value="2009">
                                                        2009</option>
                                                    <option value="2008">
                                                        2008</option>
                                                    <option value="2007">
                                                        2007</option>
                                                    <option value="2006">
                                                        2006</option>
                                                    <option value="2005">
                                                        2005</option>
                                                    <option value="2004">
                                                        2004</option>
                                                    <option value="2003">
                                                        2003</option>
                                                    <option value="2002">
                                                        2002</option>
                                                    <option value="2001">
                                                        2001</option>
                                                    <option value="2000">
                                                        2000</option>
                                                    <option value="1999">
                                                        1999</option>
                                                    <option value="1998">
                                                        1998</option>
                                                    <option value="1997">
                                                        1997</option>
                                                    <option value="1996">
                                                        1996</option>
                                                    <option value="1995">
                                                        1995</option>
                                                    <option value="1994">
                                                        1994</option>
                                                    <option value="1993">
                                                        1993</option>
                                                    <option value="1992">
                                                        1992</option>
                                                    <option value="1991">
                                                        1991</option>
                                                    <option value="1990">
                                                        1990</option>
                                                    <option value="1989">
                                                        1989</option>
                                                    <option value="1988">
                                                        1988</option>
                                                    <option value="1987">
                                                        1987</option>
                                                    <option value="1986">
                                                        1986</option>
                                                    <option value="1985">
                                                        1985</option>
                                                    <option value="1984">
                                                        1984</option>
                                                    <option value="1983">
                                                        1983</option>
                                                    <option value="1982">
                                                        1982</option>
                                                    <option value="1981">
                                                        1981</option>
                                                    <option value="1980">
                                                        1980</option>
                                                    <option value="1979">
                                                        1979</option>
                                                    <option value="1978">
                                                        1978</option>
                                                    <option value="1977">
                                                        1977</option>
                                                    <option value="1976">
                                                        1976</option>
                                                    <option value="1975">
                                                        1975</option>
                                                    <option value="1974">
                                                        1974</option>
                                                    <option value="1973">
                                                        1973</option>
                                                    <option value="1972">
                                                        1972</option>
                                                    <option value="1971">
                                                        1971</option>
                                                    <option value="1970">
                                                        1970</option>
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
                    <button type="button" class="btn btn-primary" id="continueAction">Save</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>

@section('js.code.private')



@endsection

@endsection
