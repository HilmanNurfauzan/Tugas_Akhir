<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Support\Facades\Auth;

class PasienController extends Controller
{
    public function index()
    {
        $pasienList = Pasien::orderBy('created_at', 'desc')->get();

        $stats = [
            'total'             => Pasien::count(),
            'sudahDiperiksa'    => Pasien::where('status', 'Sudah Diperiksa')->count(),
            'menunggu'          => Pasien::where('status', 'Menunggu')->count(),
            'dalamPemeriksaan'  => Pasien::where('status', 'Dalam Pemeriksaan')->count(),
        ];

        return view('data-pasien', [
            'pasienList' => $pasienList,
            'stats'      => $stats,
            'username'   => Auth::user()->username,
        ]);
    }
}
