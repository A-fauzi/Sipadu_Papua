<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Kita akan gunakan DB facade

class DashboardController extends Controller
{
    public function index()
    {
        // Tentukan query dasar berdasarkan role
        $baseQuery = Asset::query();

        // Sesuai backlog 5.B, Operator hanya lihat data mereka
        if (Auth::user()->hasRole('Operator')) {
            $baseQuery->where('created_by_id', Auth::id());
        }
        // Admin, Pimpinan, Verifikator bisa lihat semua

        // 1. Ambil Statistik Utama (Stat Cards)
        $stats = [];
        $stats['total_aset'] = $baseQuery->count();
        $stats['total_nilai'] = $baseQuery->sum('nilai_perolehan');

        // Kita clone() agar query sum() tidak memengaruhi query count()
        $stats['aset_lengkap'] = $baseQuery->clone()->where('status_verifikasi', 'Lengkap')->count();
        $stats['perlu_koreksi'] = $baseQuery->clone()->where('status_verifikasi', 'Perlu Koreksi')->count();
        $stats['belum_lengkap'] = $baseQuery->clone()->where('status_verifikasi', 'Belum Lengkap')->count();

        $stats['kondisi_baik'] = $baseQuery->clone()->where('kondisi', 'Baik')->count();
        $stats['kondisi_rusak_ringan'] = $baseQuery->clone()->where('kondisi', 'Rusak Ringan')->count();
        $stats['kondisi_rusak_berat'] = $baseQuery->clone()->where('kondisi', 'Rusak Berat')->count();

        // 2. Ambil Data untuk Chart (Opsional, tapi bagus untuk nanti)
        // (Kita siapkan datanya sekarang, kita tampilkan nanti)
        $chartStatus = $baseQuery->clone()
            ->groupBy('status_verifikasi')
            ->select('status_verifikasi', DB::raw('count(*) as total'))
            ->get();

        $chartKondisi = $baseQuery->clone()
            ->groupBy('kondisi')
            ->select('kondisi', DB::raw('count(*) as total'))
            ->get();

        // Kirim semua data ke view
        return view('dashboard', [
            'stats' => $stats,
            'chartStatus' => $chartStatus,
            'chartKondisi' => $chartKondisi,
        ]);
    }
}
