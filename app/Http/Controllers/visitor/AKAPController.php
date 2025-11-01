<?php

namespace App\Http\Controllers\visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AKAPController extends Controller
{
    public function index()
    {
        return view('visitor.akap.akap');
    }
    public function jadwal()
    {
        $data = DB::table('akap')->paginate(10);
        return view('visitor.akap.jadwal-akap', compact('data'));
    }
    public function search(Request $request)
    {
        $query = $request->input('query');

        $results = DB::table('akap')
            ->where('bus_shuttle', 'like', '%' . $query . '%')
            ->orWhere('tujuan', 'like', '%' . $query . '%')
            ->get();

        return view('visitor.akap.akap', compact('results'));
    }

}
