<?php

namespace App\Http\Controllers;

use App\Models\Petani;
use App\Models\Lahan;
use App\Models\KunjunganLahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'total_petani' => Petani::count(),
            'total_lahan' => Lahan::count(),
            'total_kunjungan' => KunjunganLahan::count(),
        ];

        if ($user->role === 'petugas') {
            $stats['total_kunjungan_saya'] = KunjunganLahan::where('user_id', $user->id)->count();
            $recent_visits = KunjunganLahan::with(['lahan', 'user'])
                ->where('user_id', $user->id)
                ->latest()
                ->limit(5)
                ->get();
        } else {
            $recent_visits = KunjunganLahan::with(['lahan', 'user'])->latest()->limit(5)->get();
        }

        return view('admin.dashboard', compact('stats', 'recent_visits'));
    }
}
