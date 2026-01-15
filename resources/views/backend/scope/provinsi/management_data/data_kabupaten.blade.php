@extends('backend.parts.master')

@section('app.title', Str::title('Data Kabupaten - Sistem Informasi Terpadu Kesehatan Kerja'))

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
                    <span class="fs-5 fw-bold text-dark lh-1 ls-2">Data Kabupaten</span>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#create_kabupaten_mdl"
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
                            <th>Kode Kemendagri</th>
                            <th>Nama</th>
                            <th>Provinsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.scope.provinsi.management_data.modal.create_kabupaten')

@section('js.code.private')
    <script>
        var months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        var bulanInt = $('#input_bulan').val();
        var tahun = $('#input_tahun').val();
        var bulan = months[bulanInt - 1];

        $(document).ready(function() {

            // $('#tbl_data').DataTable();
            $('#tbl_data').DataTable({
                scrollX: true,
                columnDefs: [{
                    className: "dt-body-left",
                    "targets": [1]
                }],
            });

            DataTable();
            $('[name="input_provinsi"]').val({{$provinsi_id}}).trigger('change');

        });

        $('#btn_cari').on('click', function(e) {
            DataTable();
        });

        $('#input_cari').keyup(function(e) {
            DataTable();
        });

        $('#btn_batal').on('click', function(e) {
            $("#create_kabupaten_mdl").modal("hide");
            $("#input_id").val('');
            $("#input_kode").val('');
            $("#input_nama").val('');

        });

        function DataTable() {
            $('#tbl_data').DataTable({
                ajax: {
                    url: "{{ route('provinsi.get_Data_Kabupaten') }}",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        var input_srch = $('#input_cari').val();

                        if (input_srch != "") {
                            d.search['value'] = input_srch;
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
                        data: 'kode_kabupaten',
                        name: 'kode_kabupaten'
                    },
                    {
                        data: 'nama',
                        name: 'nama'
                    },
                    {
                        data: 'provinsi',
                        name: 'provinsi'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ]
            });
        }

        function edit_data(id) {
            $("#create_kabupaten_mdl").modal("show");
            var NewData = new FormData();
            NewData.append('id', id);

            $.ajax({
                url: '{{ route('provinsi.get_Kabupaten_id') }}',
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
                    $("#input_nama").val(data['nama']);
                    $("#input_kode").val(data['kode_kabupaten']);

                    $('[name="input_provinsi"]').val(data['provinsi_id']).trigger('change');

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

            var isvalid = true

            for (let i = 1; i < data.length; i++) {
                $("#"+data[i]['name']).prev().hide();
                if (data[i]['value']=='') {

                    $("#"+data[i]['name']).prev().show();
                    isvalid = false;
                    break;
                }
            }

            if (isvalid) {
                $.ajax({
                    url: '{{ route('provinsi.save_kabupaten') }}',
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
            }

        }

        function del_data(id) {
            var confirmed = confirm("Apakah anda yakin menghapus data ini?");

            var NewData = new FormData();
            NewData.append('id', id);

            if (confirmed) {
                $.ajax({
                    url: '{{ route('provinsi.del_kabupaten') }}',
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
