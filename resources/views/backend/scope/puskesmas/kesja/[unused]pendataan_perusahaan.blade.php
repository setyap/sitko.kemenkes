@extends('backend.parts.master')

@section('app.title', Str::title('Pendataan Perusahaan - Sistem Informasi Terpadu Kesehatan Kerja'))



@section('content')

    <div class="card card-flush shadow-sm">
        <div class="card-header">
            <h3 class="card-title">PENDATAAN PERUSAHAAN</h3>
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
                <table class="table table-striped table-bordered table-hover text-center mt-3">
                    <thead>
                        <tr>
                            <th rowspan="2">#</th>
                            <th rowspan="2">Nama Tempat Kerja</th>
                            <th rowspan="2">Alamat</th>
                            <th rowspan="2">Jenis</th>
                            <th rowspan="2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Kelurahan Lenteng Agung</td>
                            <td></td>
                            <td>Instansi pemerintah</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-xs btn-primary" data-toggle="modal"
                                        data-target="#modalPerusahaan" data-pengemudi-id="24728"><i
                                            class="fa-solid fa-pencil"></i></button>
                                    <form
                                        action="https://sitko.kemkes.go.id/puskesmas/kesehatan_kerja_eksternal_perusahaan/24728"
                                        method="post">
                                        <input type="hidden" name="_token"
                                            value="PjtV8fwl9naq1CMTTbYloHCP6w9dXkJYO47Mq1lU"> <input type="hidden"
                                            name="_method" value="delete"> <button class="btn btn-xs btn-danger"
                                            onclick="return confirm('Apakah yakin akan menghapus data Pemeriksaan Perusahaan Kelurahan Lenteng Agung?')">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Kelurahan Lenteng Agung</td>
                            <td></td>
                            <td>Instansi pemerintah</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-xs btn-primary" data-toggle="modal"
                                        data-target="#modalPerusahaan" data-pengemudi-id="24729"><i
                                            class="fa-solid fa-pencil"></i></button>
                                    <form
                                        action="https://sitko.kemkes.go.id/puskesmas/kesehatan_kerja_eksternal_perusahaan/24729"
                                        method="post">
                                        <input type="hidden" name="_token"
                                            value="PjtV8fwl9naq1CMTTbYloHCP6w9dXkJYO47Mq1lU"> <input type="hidden"
                                            name="_method" value="delete"> <button class="btn btn-xs btn-danger"
                                            onclick="return confirm('Apakah yakin akan menghapus data Pemeriksaan Perusahaan Kelurahan Lenteng Agung?')">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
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
                    <h5 class="modal-title">Tambah Pembinaan Tempat Kerja</h5>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </div>
                </div>
                <div class="modal-body">
                    <form method="post" class="m-form--label-align-left" action="" enctype="multipart/form-data"
                        id="periksaperusahaan_form">
                        <input type="hidden" name="_token" value="uei3TAcWP7W9u2017Dq7FKLG4CyzDxt8kZTf7xVd">
                        <input type="hidden" name="id" value="">
                        <div class="col-md-12">
                            <div class="form-group row ">
                                <label class="col-md-4 col-form-label">Nama Tempat Kerja</label>
                                <div class="col-md-8">
                                    <input class="form-control mb-5" name="nama" value="">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-4 col-form-label">Alamat</label>
                                <div class="col-md-8">
                                    <input class="form-control mb-5" id="select-map-address" name="alamat" value="">

                                </div>
                            </div>
                            <div class="form-group row ">
                                <label class="col-md-4 col-form-label">Jenis Tempat Kerja</label>
                                <div class="col-md-8">
                                    <select name="jenis" id="jenis" class="form-control mb-5">
                                        <option value="" selected="">--Pilih Jenis Tempat Kerja --</option>
                                        <option value="Perkantoran">Perkantoran</option>
                                        <option value="Instansi pemerintah">Instansi pemerintah</option>
                                        <option value="Perdagangan">Perdagangan (pasar)</option>
                                        <option value="Pelayanan kesehatan">Pelayanan kesehatan</option>
                                        <option value="Pelayanan jasa lainnya">Pelayanan jasa lainnya</option>
                                        <option value="Terminal">Terminal</option>
                                        <option value="Makanan">Makanan</option>
                                        <option value="Minuman">Minuman</option>
                                        <option value="Pengolahan tembakau">Pengolahan tembakau</option>
                                        <option value="Tekstil">Tekstil</option>
                                        <option value="Pakaian jadi">Pakaian jadi</option>
                                        <option value="Kulit, barang dari kulit dan alas kaki">Kulit, barang dari kulit dan
                                            alas kaki</option>
                                        <option
                                            value="Kayu, barang dari kayu dan gabus (tidak termasuk furnitur) dan barang anyaman dari bambu, rotan dan sejenisnya">
                                            Kayu, barang dari kayu dan gabus (tidak termasuk furnitur) dan barang anyaman
                                            dari bambu, rotan dan sejenisnya</option>
                                        <option value="Kertas dan barang dari kertas">Kertas dan barang dari kertas
                                        </option>
                                        <option value="Pencetakan dan reproduksi media rekaman">Pencetakan dan reproduksi
                                            media rekaman</option>
                                        <option value="Produk dari batu bara dan pengilangan minyak bumi">Produk dari batu
                                            bara dan pengilangan minyak bumi</option>
                                        <option value="Bahan kimia dan barang dari bahan kimia">Bahan kimia dan barang dari
                                            bahan kimia</option>
                                        <option value="Farmasi, produk obat kimia dan obat tradisional">Farmasi, produk
                                            obat kimia dan obat tradisional</option>
                                        <option value="Karet, barang dari karet dan plastik">Karet, barang dari karet dan
                                            plastik</option>
                                        <option value="Barang galian bukan logam">Barang galian bukan logam</option>
                                        <option value="Logam dasar">Logam dasar</option>
                                        <option value="Barang logam, bukan mesin dan peralatannya">Barang logam, bukan
                                            mesin dan peralatannya</option>
                                        <option value="Komputer, barang elektronik dan dan optik">Komputer, barang
                                            elektronik dan dan optik</option>
                                        <option value="Peralatan listrik">Peralatan listrik</option>
                                        <option value="Mesin dan perlengkapan ytdl">Mesin dan perlengkapan ytdl</option>
                                        <option value="Kendaraan bermotor, trailer dan semi trailer">Kendaraan bermotor,
                                            trailer dan semi trailer</option>
                                        <option value="Alat angkutan lainnya">Alat angkutan lainnya</option>
                                        <option value="Furnitur">Furnitur</option>
                                        <option value="Pengolahan lainnya">Pengolahan lainnya</option>
                                        <option value="Jasa reparasi dan pemasangan mesin dan peralatan">Jasa reparasi dan
                                            pemasangan mesin dan peralatan</option>

                                    </select>
                                </div>
                            </div>
                            <div class="form-group row ">
                                <label class="col-md-4 col-form-label">Jumlah Pekerja</label>
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <input class="form-control numberOnly mb-5" name="jumlah_pekerja" value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row" id="pekerjaperempuan">
                                <label class="col-md-4 col-form-label">Jumlah Pekerja Perempuan</label>
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <input class="form-control numberOnly mb-5" name="jumlah_pekerja_perempuan"
                                            value="0">
                                        <div class="input-group-append"><span class="input-group-text"
                                                id="basic-addon2">Orang</span></div>
                                    </div>
                                    <div class="jmlpekper-error form-control-feedback" style="display: none;">Jumlah
                                        Pekerja Perempuan harus lebih kecil dibanding jumlah Pekerja.</div>
                                </div>
                            </div>
                            <div class="form-group row " style="display:none">
                                <label class="col-md-4 col-form-label">Jumlah Yang Dibina</label>
                                <div class="col-md-8">
                                    <input class="form-control numberOnly" name="jumlah_bina" value="0">
                                </div>
                            </div>
                            <div class="form-group row " style="display:none">
                                <label class="col-md-4 col-form-label">Total Perusahaan</label>
                                <div class="col-md-8">
                                    <input class="form-control numberOnly" name="total_perusahaan" value="0">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Upaya Kesehatan Kerja</label>
                                <div class="col-sm-8">
                                    <div class="mb-4">
                                        <label class="form-control-label">Melaksanakan upaya promotif kesehatan
                                            di tempat
                                            kerja :</label>
                                        <div class="">
                                            <label class="form-check form-check-label">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="pelaksanaan5r" name="pelaksanaan5r">Pelaksanaan
                                                5R (Rapih, Resik, Rajin, Ringkas, Rawat)
                                            </label>
                                            <label class="form-check form-check-label">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="pengetahuan_kesehatan" name="pengetahuan_kesehatan">Peningkatan
                                                pengetahuan kesehatan (penyuluhan, banner, poster)
                                            </label>
                                            <label class="form-check form-check-label">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="kespro" name="kespro">Pelayanan kesehatan
                                                reproduksi di tempat kerja (KB, ANC, kelas ibu hamil)
                                            </label>
                                            <label class="form-check form-check-label">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="ruang_asi" name="ruang_asi">Penyediaan Ruang
                                                ASI
                                            </label>
                                            <label class="form-check form-check-label">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="perilaku_sehat" name="perilaku_sehat">Penerapan
                                                Germas di Tempat Kerja (penyediaan makanan sehat, Kawasan Tanpa Rokok,
                                                olahraga, dll)
                                            </label>
                                            <label class="form-check form-check-label">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="gizi_pekerja" name="gizi_pekerja">Gizi Pekerja
                                            </label>
                                        </div>
                                    </div>
                                    <div class="">
                                        <label class="form-control-label">Melaksanakan upaya preventif di tempat kerja,
                                            diantaranya :</label>
                                        <div class="">
                                            <label class="form-check form-check-label">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="k3" name="k3">Penerapan Sistem
                                                Manajemen K3
                                            </label>
                                            <label class="form-check form-check-label">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="identifikasi_bahaya" name="identifikasi_bahaya">Identifikasi
                                                potensi bahaya di tempat kerja
                                            </label>
                                            <label class="form-check form-check-label">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="penyediaan_apd" name="penyediaan_apd">Penyediaan
                                                Alat Pelindung Diri (APD)
                                            </label>
                                            <label class="form-check form-check-label">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="periksa_berkala" name="periksa_berkala">Pemeriksaan
                                                kesehatan berkala
                                            </label>
                                            <label class="form-check form-check-label">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="periksa_bugar" name="periksa_bugar">Pemeriksaan
                                                kebugaran jasmani
                                            </label>
                                            <label class="form-check form-check-label">
                                                <input class="form-check-input" type="checkbox" value="1"
                                                    id="dll" name="dll">Dan lain-lain
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-4 col-form-label">Apakah sudah melaksanakan GP2SP?</label>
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
