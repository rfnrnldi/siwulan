<?php

namespace App\Http\Controllers\visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class AKDPController extends Controller
{
    public function index(){
        return view('visitor.akdp.akdp');
    }
    public function jadwal(){
        $data = DB::table('akdp')->paginate(10);
        return view('visitor.akdp.jadwal-akdp', compact('data'));
    }
    public function search(Request $request)
    {
        $query = $request->input('query');

        $results = DB::table('akdp')
            ->where('bus_shuttle', 'like', '%' . $query . '%')
            ->orWhere('tujuan', 'like', '%' . $query . '%')
            ->get();

        return view('visitor.akdp.akdp', compact('results'));
    }
}
