<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Akap;
use App\Models\Akdp;
use App\Models\Angkot;
use App\Models\HalteBrt;
use App\Models\JadwalBrt;
use App\Models\Shuttle;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Mengambil data statistik dari semua layanan
        $statistics = [
            'akap' => [
                'total' => Akap::count(),
                'recent' => Akap::latest()->limit(5)->get(),
                'icon' => 'bus',
                'color' => 'primary',
                'title' => 'AKAP (Antar Kota Antar Provinsi)'
            ],
            'akdp' => [
                'total' => Akdp::count(),
                'recent' => Akdp::latest()->limit(5)->get(),
                'icon' => 'truck',
                'color' => 'success',
                'title' => 'AKDP (Antar Kota Dalam Provinsi)'
            ],
            'angkot' => [
                'total' => Angkot::count(),
                'recent' => Angkot::latest()->limit(5)->get(),
                'icon' => 'navigation',
                'color' => 'warning',
                'title' => 'Angkutan Kota'
            ],
            'brt' => [
                'total' => HalteBrt::count(),
                'recent' => HalteBrt::with('jadwal')->latest()->limit(5)->get(),
                'total_jadwal' => JadwalBrt::count(),
                'icon' => 'map-pin',
                'color' => 'info',
                'title' => 'BRT (Bus Rapid Transit)'
            ],
            'shuttle' => [
                'total' => Shuttle::count(),
                'recent' => Shuttle::latest()->limit(5)->get(),
                'icon' => 'users',
                'color' => 'danger',
                'title' => 'Shuttle Service'
            ]
        ];

        // Menghitung total semua layanan
        $totalServices = $statistics['akap']['total'] +
            $statistics['akdp']['total'] +
            $statistics['angkot']['total'] +
            $statistics['brt']['total'] +
            $statistics['shuttle']['total'];

        // Data untuk chart (contoh data untuk grafik bulanan)
        $monthlyData = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'akap' => [12, 15, 20, 18, 25, 22],
            'akdp' => [8, 12, 15, 20, 18, 25],
            'angkot' => [5, 8, 10, 12, 15, 18],
            'brt' => [3, 5, 7, 9, 12, 15],
            'shuttle' => [2, 4, 6, 8, 10, 12]
        ];

        // Data aktivitas terbaru dari semua layanan
        $recentActivities = collect()
            ->merge($statistics['akap']['recent']->map(function ($item) {
                return [
                    'type' => 'AKAP',
                    'title' => $item->nama_po ?? 'N/A',
                    'description' => $item->tujuan ?? 'N/A',
                    'date' => $item->created_at ?? now(),
                    'icon' => 'bus',
                    'color' => 'primary'
                ];
            }))
            ->merge($statistics['akdp']['recent']->map(function ($item) {
                return [
                    'type' => 'AKDP',
                    'title' => $item->nama_po ?? 'N/A',
                    'description' => $item->tujuan ?? 'N/A',
                    'date' => $item->created_at ?? now(),
                    'icon' => 'truck',
                    'color' => 'success'
                ];
            }))
            ->merge($statistics['angkot']['recent']->map(function ($item) {
                return [
                    'type' => 'Angkot',
                    'title' => $item->kode_trayek ?? 'N/A',
                    'description' => $item->jalur_trayek ?? 'N/A',
                    'date' => $item->created_at ?? now(),
                    'icon' => 'navigation',
                    'color' => 'warning'
                ];
            }))
            ->merge($statistics['brt']['recent']->map(function ($item) {
                return [
                    'type' => 'BRT',
                    'title' => $item->nama_jalan ?? 'N/A',
                    'description' => $item->lokasi_pemberhentian_bus ?? 'N/A',
                    'date' => $item->created_at ?? now(),
                    'icon' => 'map-pin',
                    'color' => 'info'
                ];
            }))
            ->merge($statistics['shuttle']['recent']->map(function ($item) {
                return [
                    'type' => 'Shuttle',
                    'title' => $item->nama_shuttle ?? 'N/A',
                    'description' => $item->tujuan ?? 'N/A',
                    'date' => $item->created_at ?? now(),
                    'icon' => 'users',
                    'color' => 'danger'
                ];
            }))
            ->filter(function ($item) {
                return $item['date'] !== null;
            })
            ->sortByDesc('date')
            ->take(10);

        return view('admin.index', compact(
            'statistics',
            'totalServices',
            'monthlyData',
            'recentActivities'
        ));
    }

    /**
     * Mendapatkan data untuk AJAX requests (opsional)
     */
    public function getServiceStats()
    {
        return response()->json([
            'akap_count' => Akap::count(),
            'akdp_count' => Akdp::count(),
            'angkot_count' => Angkot::count(),
            'brt_count' => HalteBrt::count(),
            'shuttle_count' => Shuttle::count(),
        ]);
    }

    /**
     * Mendapatkan aktivitas terbaru untuk AJAX
     */
    public function getRecentActivities($limit = 5)
    {
        // Implementasi serupa dengan yang ada di dashboard()
        // tetapi dengan limit yang bisa disesuaikan
        return response()->json([
            'activities' => [] // data aktivitas terbaru
        ]);
    }
}
