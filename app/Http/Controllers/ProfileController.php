<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function form()
    {
        return view('form');
    }

    public function submit(Request $request)
    {

        return view('result', [
            'nama' => $request->input('nama'),
            'email' => $request->input('email'),
        ]);
    }
}
