<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;

class MailModel extends Model {
    use HasFactory;


    function sendMail($titleSubject,$emailTo, $dataArr = array(), $viewRouteName) {

        try {

            Mail::send($viewRouteName, $dataArr, function ($message) use ($emailTo) {
                $message->subject('Reset Password');
                $message->from('donotreply@sitko-kesjaor.id', 'SITKO');
                $message->to($emailTo);
            });

            // return redirect()->back()->withSuccess('Request Reset Password Berhasil!');
        } catch (Exception $e) {
            return response(['status' => false, 'errors' => $e->getMessage()]);
        }
    }
}
