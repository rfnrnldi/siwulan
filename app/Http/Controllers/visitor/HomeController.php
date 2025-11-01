<?php

namespace App\Http\Controllers\visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class HomeController extends Controller
{
    public function index(){
        $total_akap = DB::table('akap')->count();
        $total_akdp = DB::table('akdp')->count();
        $total_titik_brt = DB::table('halte_brt')->count();
        $total_semua_angkot = DB::table('angkot')->sum('jumlah_angkot');
        return view('visitor.index.index', compact('total_akap', 'total_akdp', 'total_titik_brt', 'total_semua_angkot'));
    }

}
