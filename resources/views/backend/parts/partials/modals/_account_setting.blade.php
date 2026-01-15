{{-- @section('mdl_acc_setting') --}}
<div class="modal fade" id="mdl_acc_setting" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Account Setting</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </div>
            </div>
            <div class="modal-body">
                <form action="" id="frm_acc_setting">
                    <div class="form-group row mb-5">
                        <label class="col-sm-3 col-form-label">Nama Depan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" readonly name="first_name"
                                value="{{ Auth::user()->first_name }}">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-sm-3 col-form-label">Nama Belakang</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" readonly name="last_name"
                                value="{{ Auth::user()->last_name }}">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-sm-3 col-form-label">Email</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="email"
                                value="{{ Auth::user()->email }}">
                        </div>
                    </div>
                </form>


                <form action="" id="frm_chg_pass">
                    <div class="form-group row mb-5">
                        <label class="col-sm-3 col-form-label">Password Saat Ini</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="curr_password" value="">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-sm-3 col-form-label">Password Baru</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="new_password" value="">
                        </div>
                    </div>
                    <div class="form-group row mb-5">
                        <label class="col-sm-3 col-form-label">Retype Password Baru</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="conf_password" value="">
                        </div>
                    </div>
                </form>

            </div>
            <div class="modal-footer">
                <div id="btn_acc">
                    <button type="button" id="btn_change_pass" class="btn btn-secondary"> Change Password</button>
                    <button type="button" class="btn btn-primary" id="btn_save_acc" onclick="upd_account()"
                        onclick="">Save</button>
                </div>
                <div id="btn_pass">
                    <button type="button" id="btn_cancel_pass" class="btn btn-secondary">Cancel</button>
                    <button type="button" id="btn_save_pass" class="btn btn-primary" onclick="chg_pass()">Save</button>
                </div>

            </div>
        </div>
    </div>


</div>


{{-- @endsection --}}
