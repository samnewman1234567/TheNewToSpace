<?php

namespace App\Http\Controllers;

use App\Models\Share;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SharepageController extends Controller
{



    public function index(Request $request)
{
   
    // تحسين: جلب عينة من المستخدمين بدلاً من All لسرعة الأداء
    $users = User::limit(10)->get();

    return view('shares', compact( 'users'));
}



}













































