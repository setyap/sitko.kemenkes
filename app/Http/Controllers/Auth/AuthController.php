<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
// use Illuminate\Support\Facades\Auth;

use Auth;
use Session;
use Validator;
use Carbon\Carbon;

use App\Models\User;
use App\Models\Auth\UserModel;

class AuthController extends Controller {

    public function index_login() {
        return view('auth.login');
    }

    function go_login(LoginRequest $request) {
        $password = $request->get('password');
        $email = $request->get('email');

        $is_auth = Auth::attempt(['email' => $email, 'password' => $password]);
        $intendedRoute = "";

        if ($is_auth) {
            $user_scope = Auth::user()->scope;
            Session::put('email', $email);

            switch ($user_scope) {
                case 'puskesmas':
                    $intendedRoute = "pkm.index";
                    break;

                case 'kotkab':
                    $intendedRoute = "kotkab.index";
                    break;

                case 'provinsi':
                    $intendedRoute = "provinsi.index";
                    break;

                case 'nasional':
                    $intendedRoute = "pusat.index";
                    break;
            }

            return redirect()->intended(route($intendedRoute));

            dd($user_scope);
            dd("Sukses");
        } else {
            $checkScope = UserModel::checkScopeByEmail($email);

            $msg = "Email atau Password salah!";

            if (!empty($checkScope)) {
                $msg .= "\n" . $checkScope;
            }

            Session::put('ckemail', $email);
            Session::flash('error', $msg);
        }

        return redirect()->back()->withErrors([
            'email' => trans('auth.failed'),
        ]);
    }

    function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.login.form');
    }

    public function update_password(Request $request)
    {
        $curr_password = $request->input('curr_password');
        $new_password = $request->input('new_password');
        $conf_password = $request->input('conf_password');

        if (!(Hash::check($curr_password, Auth::user()->password))) {
            // The passwords matches
            $is_success = false;
            $msg = "Password saat ini tidak sesuai.";
        } else if (strcmp($curr_password, $new_password) == 0) {
            //Current password and new password are same
            $is_success = false;
            $msg = "Password baru tidak boleh sama.";
        } else if (!(strcmp($new_password, $conf_password)) == 0) {
            //New password and confirm password are not same
            $is_success = false;
            $msg = '"Retype Password Baru" tidak sesuai.';
        } else {
            $user = Auth::user();
            $user->password = Hash::make($new_password);
            $user->save();
            $is_success = true;
            $msg = "Password Berhasil Diubah";
        }

        $r = array('success' => $is_success, 'msg' => $msg);
        // dd($r);
        return response()->json($r);
    }

    public function update_account(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'email' => 'required|email',
        ]);

        // dd($validator->errors()->all());
        if($validator->passes()){
            $user = Auth::user();
            $user->first_name = $request->input('first_name');
            $user->last_name = $request->input('last_name');
            $user->email = $request->input('email');
            $user->save();

            if ($user->save()) {
                $is_success = true;
                $msg = "Update data berhasil";
            }
        }else{
            $is_success = false;
            $msg = $validator->errors()->all()[0];
        }
        $r = array('success' => $is_success, 'msg' => $msg);
        // dd($r);
        return response()->json($r);
    }
}
