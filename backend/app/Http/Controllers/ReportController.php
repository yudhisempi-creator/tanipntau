<?php

namespace App\Http\Controllers;

use App\Models\Petani;
use App\Models\Lahan;
use App\Models\KunjunganLahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        // Admin and Manager can access (enforced by middleware in web.php, but double checking here)
        abort_if(!in_array(Auth::user()->role, ['admin', 'manager']), 403);

        $totalPetani = Petani::count();
        $totalLahan = Lahan::count();
        $totalKunjungan = KunjunganLahan::count();

        // Stats by Komoditas
        $komoditasStats = Lahan::selectRaw('komoditas, count(*) as count')
            ->groupBy('komoditas')
            ->get();

        // Stats by Status Fase
        $faseStats = Lahan::selectRaw('status_fase, count(*) as count')
            ->groupBy('status_fase')
            ->get();

        return view('admin.report.index', compact('totalPetani', 'totalLahan', 'totalKunjungan', 'komoditasStats', 'faseStats'));
    }
}
