<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        // Pengecekan login ditangani middleware 'auth' pada route.
        return view('admin.dashboard');
    }
}
