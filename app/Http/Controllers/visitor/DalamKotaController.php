<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DalamKotaController extends Controller
{
    public function jadwal()
    {
        $data = DB::table('angkot')->get();
        return view('visitor.dalam-kota.dalam-kota', compact('data'));
    }
    public function searchAngkot(Request $request)
    {
        $query = $request->input('query');

        $results = DB::table('angkot')
            ->where('kode_trayek', 'like', '%' . $query . '%')
            ->orWhere('jalur_trayek', 'like', '%' . $query . '%')
            ->get();

        return view('visitor.dalam-kota.hasil-pencarian-trayek', compact('results'));
    }
    public function searchBRT(Request $request)
    {
        $halte = $request->input('halte');
        $waktu = $request->input('waktu');

        $results = DB::table('jadwal_brt')
            ->join('halte_brt', 'jadwal_brt.halte_id', '=', 'halte_brt.id')
            ->select(
                'halte_brt.nama_jalan',
                'halte_brt.lokasi_pemberhentian_bus',
                'halte_brt.titik_bus_stop_halte',
                'halte_brt.jenis_prasarana',
                'jadwal_brt.nomor_bus',
                'jadwal_brt.nomor_rute',
                'jadwal_brt.waktu as waktu_asli',
                DB::raw("DATE_FORMAT(jadwal_brt.waktu, '%H:%i') as waktu")
            )
            ->when($halte, function ($query) use ($halte) {
                return $query->where('halte_brt.titik_bus_stop_halte', 'like', '%' . $halte . '%');
            })
            ->when($waktu, function ($query) use ($waktu) {
                return $query->where(DB::raw("DATE_FORMAT(jadwal_brt.waktu, '%H:%i')"), '>=', $waktu);
            })
            ->get();

        $now = \Carbon\Carbon::now('Asia/Jakarta');
        $results->transform(function ($item) use ($now) {
            $busTime = \Carbon\Carbon::today('Asia/Jakarta')->setTimeFromTimeString($item->waktu);

            if ($busTime->lessThan($now)) {
                $busTime->addDay();
            }

            $item->estimasi_menit = $now->diffInMinutes($busTime);
            return $item;
        });


        return view('visitor.dalam-kota.view-brt', compact('results'));
    }
}
