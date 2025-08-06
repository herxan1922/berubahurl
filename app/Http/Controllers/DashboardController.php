<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->session()->get('2fa_passed')) {
            return redirect()->route('two-factor.index');
        }

        return view('dashboard');
    }
}
