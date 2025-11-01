<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Angkot;
use App\Rules\NoScriptRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AngkotController extends Controller
{
    public function index()
    {
        $angkot = Angkot::paginate(10);
        return view('admin.angkot.index', compact('angkot'));
    }

    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'keyword' => ['nullable', 'string', 'max:100', new NoScriptRule()]
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        $keyword = $request->keyword ? htmlspecialchars($request->keyword, ENT_QUOTES, 'UTF-8') : '';

        $angkot = Angkot::where('kode_trayek', 'LIKE', "%{$keyword}%")
            ->orWhere('jalur_trayek', 'LIKE', "%{$keyword}%")
            ->paginate(10);

        return view('admin.angkot.index', compact('angkot', 'keyword'));
    }

    public function create()
    {
        return view('admin.angkot.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_trayek' => ['required', 'string', 'max:10', new NoScriptRule()],
            'jumlah_angkot' => ['required', 'string', new NoScriptRule()],
            'jalur_trayek' => ['required', 'string', new NoScriptRule()],
        ], [
            'kode_trayek.required' => 'Kode trayek harus diisi',
            'jumlah_angkot.required' => 'Jumlah angkot harus diisi',
            'jalur_trayek.required' => 'Jalur trayek harus diisi',
        ]);

        if ($validator->fails()) {
            return redirect()->route('angkot.create')
                ->withErrors($validator)
                ->withInput();
        }

        // Sanitasi data sebelum disimpan
        Angkot::create([
            'kode_trayek' => htmlspecialchars($request->kode_trayek, ENT_QUOTES, 'UTF-8'),
            'jumlah_angkot' => htmlspecialchars($request->jumlah_angkot, ENT_QUOTES, 'UTF-8'),
            'jalur_trayek' => htmlspecialchars($request->jalur_trayek, ENT_QUOTES, 'UTF-8'),
        ]);

        return redirect()->route('angkot.index')
            ->with('success', 'Data angkot berhasil ditambahkan');
    }

    public function show($id)
    {
        $angkot = Angkot::findOrFail($id);
        return view('admin.angkot.show', compact('angkot'));
    }

    public function edit($id)
    {
        $angkot = Angkot::findOrFail($id);
        return view('admin.angkot.edit', compact('angkot'));
    }

    public function update(Request $request, $id)
    {
        $angkot = Angkot::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_trayek' => ['required', 'string', 'max:10', new NoScriptRule()],
            'jumlah_angkot' => ['required', 'string', new NoScriptRule()],
            'jalur_trayek' => ['required', 'string', new NoScriptRule()],
        ], [
            'kode_trayek.required' => 'Kode trayek harus diisi',
            'jumlah_angkot.required' => 'Jumlah angkot harus diisi',
            'jalur_trayek.required' => 'Jalur trayek harus diisi',
        ]);

        if ($validator->fails()) {
            return redirect()->route('angkot.edit', $id)
                ->withErrors($validator)
                ->withInput();
        }

        // Sanitasi data sebelum update
        $angkot->update([
            'kode_trayek' => htmlspecialchars($request->kode_trayek, ENT_QUOTES, 'UTF-8'),
            'jumlah_angkot' => htmlspecialchars($request->jumlah_angkot, ENT_QUOTES, 'UTF-8'),
            'jalur_trayek' => htmlspecialchars($request->jalur_trayek, ENT_QUOTES, 'UTF-8'),
        ]);

        return redirect()->route('angkot.index')
            ->with('success', 'Data angkot berhasil diperbarui');
    }

    public function destroy($id)
    {
        $angkot = Angkot::findOrFail($id);
        $angkot->delete();

        return redirect()->route('angkot.index')
            ->with('success', 'Data angkot berhasil dihapus');
    }
}
