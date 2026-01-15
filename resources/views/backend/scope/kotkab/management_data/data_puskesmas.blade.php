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
                    <span class="fs-5 fw-bold text-dark lh-1 ls-2">Data Puskesmas</span>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#create_puskesmas_mdl"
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
                            <th>Kode</th>
                            <th>Nama Fasyankes </th>
                            <th>Alamat</th>
                            <th>Provinsi</th>
                            <th>Kota/Kabupaten</th>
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

    @include('backend.scope.kotkab.management_data.modal.create_puskesmas')

@section('js.code.private')
    <script>
        $(document).ready(function() {
            DataTable();
            // $('.form-select').select2();
        });

        $('#btn_cari').on('click', function(e) {
            DataTable();
        });

        $('#input_cari').keyup(function(e) {
            DataTable();
        });

        $('#btn_batal').on('click', function(e) {
            $("#create_puskesmas_mdl").modal("hide");
            $("#input_id").val('');
            $("#input_kode").val('');
            $("#input_nama").val('');
            $("#input_alamat").val('');

            $('[name="input_provinsi"]').val('').trigger('change');
            $('[name="input_kotkab"]').val('').trigger('change');
        });

        $('[name="input_provinsi"]').on('change', function(e) {
            var id = $('[name="input_provinsi"]').val();
            Get_Kabupaten(id);
        });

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

        function DataTable() {
            $('#tbl_data').DataTable({
                ajax: {
                    url: "{{ route('kotkab.get_Data_Puskesmas') }}",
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
                columns: [
                    // {
                    //     data: null,
                    //     class: "align-top",
                    //     orderable: false,
                    //     searchable: false,
                    //     render: function(data, type, row, meta) {
                    //         return meta.row + meta.settings._iDisplayStart + 1;
                    //     }
                    // },
                    {
                        data: 'kode_fasyankes',
                        name: 'kode_fasyankes'
                    },
                    {
                        data: 'nama_fasyankes',
                        name: 'nama_fasyankes'
                    },
                    {
                        data: 'alamat_fasyankes',
                        name: 'alamat_fasyankes'
                    },
                    {
                        data: 'provinsi',
                        name: 'provinsi'
                    },
                    {
                        data: 'kabupaten',
                        name: 'kabupaten'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ]
            });
        }

        function edit_data(id) {
            $("#create_puskesmas_mdl").modal("show");
            var NewData = new FormData();
            NewData.append('id', id);

            $.ajax({
                url: '{{ route('kotkab.get_Puskesmas_id') }}',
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
                    $("#input_kode").val(data['kode_fasyankes']);
                    $("#input_nama").val(data['nama_fasyankes']);
                    $("#input_alamat").val(data['alamat_fasyankes']);

                    // $('[name="input_provinsi"]').val(data['id_provinsi']).trigger('change');
                    // $('[name="input_kotkab"]').val(data['id_kabupaten']).trigger('change');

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

            if (data.length == 4 && data[1]['value'] && data[2]['value'] && data[3]['value']) {
                valid = true;
            }

            if (valid) {
                $.ajax({
                    url: '{{ route('kotkab.save_puskesmas') }}',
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
                    url: '{{ route('kotkab.del_puskesmas') }}',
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
