<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use Session;
use App\Models\User;

class UserModel extends Model {
    use HasFactory;

    function checkScopeByEmail($email) {

        $result = "";

        $getData = User::where('email', $email)
            ->where('scope', "=", null)
            ->first();

        if ($getData) {
            $result = "User tidak valid";
        }
        return $result;
    }

    function genToken($email){
        $token = sha1($this->generateRandomString(20).$email);
    }

    private function generateRandomString($length = 10) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()<>?';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomString;
    }
}
