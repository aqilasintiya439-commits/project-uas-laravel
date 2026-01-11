<?php

namespace App\Http\Controllers;


use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalProduk = Product::count();
        return view('dashboard.index', compact('totalUsers', 'totalProduk'));
    }
}
