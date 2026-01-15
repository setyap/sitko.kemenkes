@extends('backend.parts.master')

@section('app.title', Str::title('Selamat Datang '.$pkm->nama_fasyankes.' - Sistem Informasi Terpadu Kesehatan Kerja'))

@php
    $pop_wanita = isset($kecamatan['populasi_wanita']) ? $kecamatan['populasi_wanita'] : 0;
    $pop_pria = isset($kecamatan['populasi_pria']) ? $kecamatan['populasi_pria'] : 0;
    $pop_produktif = isset($kecamatan['populasi_produktif']) ? $kecamatan['populasi_produktif'] : 0;

    $calon_haji = isset($pkm_profile->membina_calon_haji) ? $pkm_profile->membina_calon_haji : '0';
    $peta_wilayah = isset($pkm_profile->memiliki_peta_wilayah) ? $pkm_profile->memiliki_peta_wilayah : '0';
    $wilayah_risiko = isset($pkm_profile->peta_wilayah_risiko_pk) ? $pkm_profile->peta_wilayah_risiko_pk : '0';
    $tenaga_pak = isset($pkm_profile->tenaga_pak) ? $pkm_profile->tenaga_pak : '0';
    $jumlah_petugas = isset($pkm_profile->jumlah_petugas) ? $pkm_profile->jumlah_petugas : '0';
@endphp

@section('content')

    <div class="card card-flush shadow-sm">
        <div class="card-header">
            <h3 class="card-title">Profile Puskesmas</h3>
        </div>
    </div>

    <br>

    <div class="card shadow-sm mb-4">
        <div class="card-body fs-5">
            <form action="" method="post" id="form_profile">
                {{-- <input type="hidden" name="_token" value="..."> --}}
                <div class="form-group row mb-5">
                    <label class="col-sm-5 col-form-label">Nama Puskesmas</label>
                    <div class="col-sm-7">
                        <input type="text" readonly class="form-control-plaintext" name="nm_faskes"
                            value="{{ $pkm['nama_fasyankes'] }}">
                    </div>
                </div>
                <div class="form-group row mb-5">
                    <label class="col-sm-5 col-form-label">Kode Puskesmas</label>
                    <div class="col-sm-7">
                        <input type="text" readonly class="form-control-plaintext" name="kd_faskes"
                            value="{{ $pkm['kode_fasyankes'] }}">
                    </div>
                </div>
                <div class="form-group row mb-5">
                    <label class="col-sm-5 col-form-label">Alamat</label>
                    <div class="col-sm-7">
                        <input type="textarea" readonly class="form-control-plaintext" name="alamat_faskes"
                            value="{{ $pkm['alamat_fasyankes'] }}">
                    </div>
                </div>
                <div class="form-group row mb-5">
                    <label class="col-sm-5 col-form-label">Kecamatan</label>
                    <div class="col-sm-7">
                        <select class="form-select" name="kecamatan" id="kecamatanid" required>
                            <option disabled selected>-- Pilih Kecamatan --</option>

                        </select>
                        <div class="errormsg kecamatan-error form-control-feedback" style="display: none;">Mohon Diisi
                            Kecamatan diatas</div>
                    </div>
                </div>
                <div class="form-group row mb-5">
                    <label class="col-sm-5 col-form-label">Jumlah Penduduk <div class="text-muted"><small>(Tingkat
                                Kecamatan)</small></div></label>
                    <div class="col-sm-7 row">
                        <div class="col-sm-12 col-md-6">
                            <div class="input-group mb-3">
                                <input type="text" class="form-control numberOnly" placeholder="" aria-label=""
                                    aria-describedby="basic-addon2" name="populasi_pria" value="{{ $pop_pria }}">
                                <div class="input-group-append">
                                    <span class="input-group-text" id="basic-addon2">Laki-laki</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="input-group mb-3">
                                <input type="text" class="form-control numberOnly" placeholder="" aria-label=""
                                    aria-describedby="basic-addon2" name="populasi_wanita" value="{{ $pop_wanita }}">
                                <div class="input-group-append">
                                    <span class="input-group-text" id="basic-addon2">Perempuan</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group row mb-5">
                    <label class="col-sm-5 col-form-label">Jumlah Usia Produktif <div class="text-muted"><small>(Usia 15-64
                                tahun)</small></div></label>
                    <div class="col-sm-7 ">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control numberOnly" placeholder="" aria-label=""
                                aria-describedby="basic-addon2" name="populasi_produktif" value="{{ $pop_produktif }}">
                            <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2">Orang</span>
                            </div>
                        </div>
                        <div class="errormsg jmlprod-error form-control-feedback" style="display: none;">Jumlah tidak
                            dapat
                            melebihi jumlah penduduk laki-laki dan perempuan</div>
                    </div>

                </div>
                <div class="form-group row mb-5">
                    <label class="col-sm-5 col-form-label">Jumlah Petugas puskesmas</label>
                    <div class="col-sm-7 ">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control numberOnly" placeholder="" aria-label=""
                                aria-describedby="basic-addon2" name="jumlah_petugas" value="{{ $jumlah_petugas }}">
                            <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2">Orang</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-5">
                    <label class="col-sm-5 col-form-label">Apakah Membina Calon Haji</label>
                    <div class="col-sm-7 col-form-label">
                        <div class="row">
                            <div class="form-check col-md-2">
                                <input class="form-check-input" type="radio" value="1" id="ya"
                                    name="membina_calon_haji" <?php if ($calon_haji == 1) {
                                        echo 'checked';
                                    } ?> />
                                <label class="form-check-label" for="ya">
                                    Ya
                                </label>
                            </div>
                            <div class="form-check col-md-2">
                                <input class="form-check-input" type="radio" value="0" id="tidak"
                                    name="membina_calon_haji" <?php if ($calon_haji == 0) {
                                        echo 'checked';
                                    } ?> />
                                <label class="form-check-label" for="tidak">
                                    Tidak
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-5">
                    <label class="col-sm-5 col-form-label">Apakah Memiliki Peta Wilayah Kerja</label>
                    <div class="col-sm-7 col-form-label">
                        <div class="row">
                            <div class="form-check col-md-2">
                                <input class="form-check-input" type="radio" value="1" id="ya"
                                    name="memiliki_peta_wilayah" <?php if ($peta_wilayah == 1) {
                                        echo 'checked';
                                    } ?> />
                                <label class="form-check-label" for="ya">
                                    Ya
                                </label>
                            </div>
                            <div class="form-check col-md-2">
                                <input class="form-check-input" type="radio" value="0" id="tidak"
                                    name="memiliki_peta_wilayah" <?php if ($peta_wilayah == 0) {
                                        echo 'checked';
                                    } ?> />
                                <label class="form-check-label" for="tidak">
                                    Tidak
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-5">
                    <label class="col-sm-5 col-form-label">Apakah Memiliki Tenaga Terlatih Diagnosa PAK atau Dokter Magister Kedokteran Kerja?</label>
                    <div class="col-sm-7 col-form-label">
                        <div class="row">
                            <div class="form-check col-md-2">
                                <input class="form-check-input" type="radio" value="1" id="ya"
                                    name="tenaga_pak" <?php if ($tenaga_pak == 1) {
                                        echo 'checked';
                                    } ?> />
                                <label class="form-check-label" for="ya">
                                    Ya
                                </label>
                            </div>
                            <div class="form-check col-md-2">
                                <input class="form-check-input" type="radio" value="0" id="tidak"
                                    name="tenaga_pak" <?php if ($tenaga_pak == 0) {
                                        echo 'checked';
                                    } ?> />
                                <label class="form-check-label" for="tidak">
                                    Tidak
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group row mb-5" hidden>
                    <label class="col-sm-5 col-form-label">Apakah Memiliki Peta Wilayah Risiko Penyakit</label>
                    <div class="col-sm-7 col-form-label">
                        <div class="row">
                            <div class="form-check col-md-2">
                                <input class="form-check-input" type="radio" value="1" id="ya"
                                    name="peta_wilayah_risiko_pk" <?php if ($wilayah_risiko == 1) {
                                        echo 'checked';
                                    } ?> />
                                <label class="form-check-label" for="ya">
                                    Ya
                                </label>
                            </div>
                            <div class="form-check col-md-2">
                                <input class="form-check-input" type="radio" value="0" id="tidak"
                                    name="peta_wilayah_risiko_pk" <?php if ($wilayah_risiko == 0) {
                                        echo 'checked';
                                    } ?> />
                                <label class="form-check-label" for="tidak">
                                    Tidak
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <button type="submit" class="btn-primary btn success-alert button_save">Save</button>
                    </div>
                </div> --}}

            </form>
            <div class="col-sm-2">
                <button type="button" id="btn_save" class="btn btn-primary me-5" style="width: 100%;">Save</button>
            </div>
        </div>
    </div>

@section('js.code.private')
    <script>
        Get_Kecamatan();

        $('#btn_save').click(function() {
            var form = $('#form_profile');
            var data = form.serializeArray();
            // console.log(data);
            // console.log(url_penilaian);
            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            var id_kecamatan = $('#kecamatanid').val();
            var is_valid = id_kecamatan == null ? false : true;

            if (is_valid) {
                $.ajax({
                    url: '{{ route('pkm.profile_Save') }}',
                    type: "POST",
                    data: NewData,
                    dataType: "JSON",
                    contentType: false,
                    cache: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                }).done(function(response) {

                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.msg,
                        });
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: response.msg,
                        });
                    }
                })
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Silahkan Pilih Kecamatan',
                });
            }
        });

        function Get_Kecamatan() {
            <?php $id_kec =  isset($pkm['id_kecamatan']) ? $pkm['id_kecamatan'] : 0; ?>
            var id_Kabupaten = <?php echo $pkm['id_kabupaten']; ?>;
            // var id_kec = <?php echo $pkm['id_kecamatan']; ?>;
            var id_kec = <?php echo $id_kec; ?>;

            var NewData = {
                "id_kab": id_Kabupaten,
            };

            // console.log(NewData);

            $.ajax({
                url: '{{ route('wil.kecamatan') }}',
                type: "POST",
                data: NewData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
            }).done(function(response) {

                var auto = $('#kecamatanid');
                auto.empty();

                if (response.success) {
                    var txt = "<option disabled selected>-- Pilih Kecamatan --</option>";
                    $.each(response.data, function(i, j) {
                        if (j.id == id_kec) {
                            txt += '<option value="' + j.id + '" selected>' + j.nama + '</option>';
                        } else {
                            txt += '<option value="' + j.id + '">' + j.nama + '</option>';
                        }
                    });

                    auto.append(txt);

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            })
        }
    </script>
@endsection

@endsection
