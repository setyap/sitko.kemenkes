@extends('backend.parts.master')

@section('app.title', Str::title('Data User - Sistem Informasi Terpadu Kesehatan Kerja'))

@section('content')
    <style>
        .swal-wide {
            width: 850px !important;
        }
    </style>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <div class="card-title d-flex flex-column">
                <div class="d-flex align-items-center">
                    <span class="fs-5 fw-bold text-dark lh-1 ls-2">Data Pengguna</span>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#create_user_mdl"
                    id="create_user">
                    <i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Tambah
                </button>
            </div>
        </div>
        <div class="card-body">
            {{-- <div id="kt_datatable"></div> --}}
            <div class="row">
                <div class="col-md-8">
                    {{-- <input type="hidden" id="input_bulan_3_2" name="bulan" value=""> --}}
                </div>
                <div class="col-md-4">
                    <div class="input-group mb-5">
                        <button type="button" class="input-group-text" id="btn_cari">Cari</button>
                        <input type="text" class="form-control" aria-label="UKK" id="input_cari" />
                    </div>
                </div>

            </div>
            <div class="table-responsive">
                <table class="table table-striped gy-7 gs-7" id="tbl_data">
                    <thead class=" text-center">
                        <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200"
                            style="vertical-align: middle;">
                            <th>No.</th>
                            <th>Nama </th>
                            <th>Email</th>
                            <th>Scope</th>
                            <th>Wilayah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @foreach ($data_user as $val)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $val['first_name']." ".$val['last_name'] }}</td>
                        </tr>
                        @endforeach --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.scope.provinsi.management_data.modal.create_user')

@section('js.code.private')
    <script>
        $(document).ready(function() {
            DataTable();
            // $('.form-select').select2();
            Set_Tingkat();
        });

        $('#btn_cari').on('click', function(e) {
            DataTable();
        });

        $('#input_cari').keyup(function(e) {
            DataTable();
        });

        $('#btn_batal, #create_user').on('click', function(e) {
            $("#create_user_mdl").modal("hide");
            $("#input_id").val('');
            $("#input_nama_depan").val('');
            $("#input_nama_belakang").val('');
            $("#input_email").val('');
            $("#input_telepon").val('');
            $("#input_password").val('');

            $('[name="input_tingkat"]').val('').trigger('change');
            $('[name="input_provinsi"]').val('').trigger('change');
            $('[name="input_kotkab"]').val('').trigger('change');
            $('[name="input_puskesmas"]').val('').trigger('change');
        });

        $('[name="input_provinsi"]').on('change', function(e) {
            var id = $('[name="input_provinsi"]').val();
            Get_Kabupaten(id);
        });

        $('[name="input_kotkab"]').on('change', function(e) {
            var id = $('[name="input_kotkab"]').val();
            Get_Puskesmas(id);
        });

        $('[name="input_tingkat"]').on('change', function(e) {
            Set_Tingkat()
        });

        function Set_Tingkat() {
            var tingkat = $('[name="input_tingkat"]').val();
            $('[name="input_provinsi"]').val(<?= Auth::user()->provinsi_id ?>).trigger('change');
            // console.log(<?= Auth::user()->provinsi_id ?>);

            if (tingkat == 'nasional') {
                $('[name="input_provinsi"]').parent().parent().hide();
                $('[name="input_kotkab"]').parent().parent().hide();
                $('[name="input_puskesmas"]').parent().parent().hide();

                $('[name="input_provinsi"]').val('').trigger('change');
                $('[name="input_kotkab"]').val('').trigger('change');
                $('[name="input_puskesmas"]').val('').trigger('change');
            } else if (tingkat == 'provinsi') {
                $('[name="input_provinsi"]').parent().parent().show();
                $('[name="input_kotkab"]').parent().parent().hide();
                $('[name="input_puskesmas"]').parent().parent().hide();

                // $('[name="input_provinsi"]').val('').trigger('change');
                $('[name="input_kotkab"]').val('').trigger('change');
                $('[name="input_puskesmas"]').val('').trigger('change');
            } else if (tingkat == 'kotkab') {
                $('[name="input_provinsi"]').parent().parent().show();
                $('[name="input_kotkab"]').parent().parent().show();
                $('[name="input_puskesmas"]').parent().parent().hide();

                // $('[name="input_provinsi"]').val('').trigger('change');
                // $('[name="input_kotkab"]').val('').trigger('change');
                $('[name="input_puskesmas"]').val('').trigger('change');

            } else if (tingkat == 'puskesmas') {
                $('[name="input_provinsi"]').parent().parent().show();
                $('[name="input_kotkab"]').parent().parent().show();
                $('[name="input_puskesmas"]').parent().parent().show();
            } else {
                $('[name="input_provinsi"]').parent().parent().hide();
                $('[name="input_kotkab"]').parent().parent().hide();
                $('[name="input_puskesmas"]').parent().parent().hide();

                $('[name="input_provinsi"]').val('').trigger('change');
                $('[name="input_kotkab"]').val('').trigger('change');
                $('[name="input_puskesmas"]').val('').trigger('change');
            }
        }

        function Get_Kabupaten(id) {
            var NewData = {
                "id": id,
            };

            // console.log(NewData);

            $.ajax({
                url: '{{ route('wil.kotkab') }}',
                type: "POST",
                data: NewData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
            }).done(function(response) {

                var auto = $('#input_kotkab');
                auto.empty();

                if (response.success) {
                    var txt = "<option disabled selected value=''>-- Pilih Kabupaten --</option>";
                    $.each(response.data, function(i, j) {
                        txt += '<option value="' + j.id + '">' + j.nama + '</option>';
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

        function Get_Puskesmas(id) {
            var NewData = {
                "id": id,
            };

            // console.log(NewData);

            $.ajax({
                url: '{{ route('wil.puskesmas') }}',
                type: "POST",
                data: NewData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
            }).done(function(response) {

                var auto = $('#input_puskesmas');
                auto.empty();

                if (response.success) {
                    var txt = "<option disabled selected value=''>-- Pilih Puskesmas --</option>";
                    $.each(response.data, function(i, j) {
                        txt += '<option value="' + j.id + '">' + j.nama_fasyankes + '</option>';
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

        function DataTable() {
            $('#tbl_data').DataTable({
                ajax: {
                    url: "{{ route('provinsi.get_Data_User') }}",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        var input_srch_ukk = $('#input_cari').val();

                        if (input_srch_ukk != "") {
                            d.search['value'] = input_srch_ukk;
                        }
                    }
                },
                serverSide: true,
                processing: true,
                destroy: true,
                aaSorting: [
                    [0, "asc"]
                ],
                columns: [{
                        data: null,
                        class: "align-top",
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'nama',
                        name: 'nama'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'scope',
                        name: 'scope'
                    },
                    {
                        data: 'wilayah',
                        name: 'wilayah'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ]
            });
        }

        function edit_data(id) {
            $("#create_user_mdl").modal("show");
            var NewData = new FormData();
            NewData.append('id', id);

            $.ajax({
                url: '{{ route('provinsi.get_User_id') }}',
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
                    var data = response.data;

                    $("#input_id").val(data['id']);
                    $("#input_nama_depan").val(data['first_name']);
                    $("#input_nama_belakang").val(data['last_name']);
                    $("#input_email").val(data['email']);
                    $("#input_telepon").val(data['phone']);

                    $('[name="input_tingkat"]').val(data['scope']).trigger('change');
                    $('[name="input_provinsi"]').val(data['provinsi_id']).trigger('change');
                    $('[name="input_kotkab"]').val(data['kabupaten_id']).trigger('change');
                    $('[name="input_puskesmas"]').val(data['puskesmas_id']).trigger('change');

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.msg,
                    });
                }
            });
        }

        function save_data() {
            var form = $('#form_data');
            var data = form.serializeArray();
            // console.log(data);

            var formHtml = form[0];
            var NewData = new FormData(formHtml);

            var valid = false

            if (data.length >= 7 && data[1]['value'] && data[3]['value'] && data[4]['value'] && data[5]['value']) {
                if (data[6]['value'] == 'provinsi' && data.length == 7) {
                    valid = true;
                } else if (data[6]['value'] == 'kotkab' && data.length == 8) {
                    valid = true;
                } else if (data[6]['value'] == 'puskesmas' && data.length == 9) {
                    valid = true;
                } else if (data[6]['value'] == 'nasional') {
                    valid = true
                }
            }

            if (valid) {
                $.ajax({
                    url: '{{ route('provinsi.save_user') }}',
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
                    icon: 'warning',
                    title: 'Gagal',
                    text: 'Data Belum Lengkap',
                });
            }
        }

        function del_data(id) {
            var confirmed = confirm("Apakah anda yakin menghapus data ini?");

            var NewData = new FormData();
            NewData.append('id', id);

            if (confirmed) {
                $.ajax({
                    url: '{{ route('provinsi.del_user') }}',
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
                });
            }
        }
    </script>
@endsection

@endsection
