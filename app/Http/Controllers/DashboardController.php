<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Research;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;
        if ($role == 'Admin') return redirect()->route('dashboard.admin');
        if ($role == 'Dosen') return redirect()->route('dashboard.dosen');
        if ($role == 'Reviewer') return redirect()->route('dashboard.reviewer');
    }

    public function admin()
    {
        return view('dashboard.admin', [
            'totalResearch' => Research::count(),
            'completedResearch' => Research::where('status', 'Selesai')->count(),
            'totalDosen' => User::where('role', 'Dosen')->count()
        ]);
    }

    public function dosen()
    {
        $uid = Auth::id();
        return view('dashboard.dosen', [
            'myResearch' => Research::where('user_id', $uid)->count(),
            'myPublication' => 0 // nanti bisa diisi data publikasi
        ]);
    }

    public function reviewer()
    {
        return view('dashboard.reviewer', [
            'pendingReview' => Research::where('status','Pengajuan')->count(),
            'completedReview' => Research::where('status','Disetujui')->count()
        ]);
    }
}

