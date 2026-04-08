<?php

namespace App\Http\Controllers;

use App\Mail\GuiMail;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function guimail()
    {
        Mail::to('nguoinhan@example.com')->send(new GuiMail());

        return 'Email đã được gửi thành công!';
    }
}
