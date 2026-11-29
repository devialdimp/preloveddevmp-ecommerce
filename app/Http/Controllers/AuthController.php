<?php

namespace App\Http\Controllers;

use App\models\Administrator;
use App\models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index()
    {
        return view('login.customerlogin');
    }
    public function process_login(request $request)
    {
        $login = [
            'email' => $request->email,
            'password' => $request->password
        ];
        if (Auth::guard('admin')->attempt($login)) {
            return view('/');
        }
    }
    public function customer_login()
    {
        return view('login.customerlogin');
    }
    public function customer_process_login(request $request)
    {
        $login = [
            'email' => $request->email,
            'password' => $request->password
        ];
        if (Auth::attempt($login)) {
            $customer = User::where('email', $request->email)->first();
            $request->session()->put('customer_id', $customer->id);
            $request->session()->put('log_name', $customer->name);
            $request->session()->put('log_mail', $customer->email);
            $request->session()->put('log_address', $customer->alamat);
            $request->session()->put('log_phone', $customer->nohp);
            $request->session()->put('login', 'customer');
            return redirect('/');
        } else {
            return back();
        }
    }
    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
    public function customer_register()
    {
        return view('login.register');
    }
    public function customer_proses_register(request $r)
    {
        $x = array(
            'id' => $r->id,
            'name' => $r->name,
            'email' => $r->email,
            'password' => bcrypt($r->password),
            'alamat' => $r->alamat,
            'nohp' => $r->nohp,
        );

        DB::table('users')->insert($x);
        return view ('login.register');
    }
}
