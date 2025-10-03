<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $users = User::all();
        
        // Route berdasarkan role user
        switch ($user->role) {
            case 'staff_produksi':
                // Dashboard PPIC untuk Bagus Ario Saloko
                return view('dashboards.ppic-dashboard', compact('user', 'users'));
                
            case 'staff':
                // Dashboard Produksi untuk John Doe
                return view('dashboards.production-dashboard', compact('user', 'users'));
                
            case 'manager':
                // Dashboard Manager (jika ada)
                return view('dashboards.manager-dashboard', compact('user', 'users'));
                
            case 'admin':
                // Dashboard Admin (jika ada)
                return view('dashboards.admin-dashboard', compact('user', 'users'));
                
            default:
                // Default dashboard untuk role yang tidak dikenal
                return view('dashboard', compact('user', 'users'));
        }
    }
}