<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Akap;
use App\Rules\NoScriptRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AkapController extends Controller
{
    public function index()
    {
        $akaps = Akap::paginate(10);
        return view('admin.akap.index', compact('akaps'));
    }

    public function create()
    {
        return view('admin.akap.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bus_shuttle' => ['required', 'string', 'max:255', new NoScriptRule()],
            'tujuan' => ['required', 'string', 'max:255', new NoScriptRule()],
            'tarif' => ['required', 'numeric'],
            'kelas_bus' => ['required', 'string', 'max:255', new NoScriptRule()],
            'waktu_kedatangan' => ['required', 'date_format:H:i', new NoScriptRule()],
            'waktu_keberangkatan' => ['required', 'date_format:H:i', new NoScriptRule()],
            'kontak_po' => ['required', 'string', 'max:255', new NoScriptRule()],
            'nama_po' => ['required', 'string', 'max:255', new NoScriptRule()],
            'keterangan' => ['nullable', 'string', new NoScriptRule()],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('akap.create')
                ->withErrors($validator)
                ->withInput();
        }

        // Sanitasi data sebelum disimpan
        $data = [
            'bus_shuttle' => htmlspecialchars($request->bus_shuttle, ENT_QUOTES, 'UTF-8'),
            'tujuan' => htmlspecialchars($request->tujuan, ENT_QUOTES, 'UTF-8'),
            'tarif' => $request->tarif, // numeric, aman
            'kelas_bus' => htmlspecialchars($request->kelas_bus, ENT_QUOTES, 'UTF-8'),
            'waktu_kedatangan' => htmlspecialchars($request->waktu_kedatangan, ENT_QUOTES, 'UTF-8'),
            'waktu_keberangkatan' => htmlspecialchars($request->waktu_keberangkatan, ENT_QUOTES, 'UTF-8'),
            'kontak_po' => htmlspecialchars($request->kontak_po, ENT_QUOTES, 'UTF-8'),
            'nama_po' => htmlspecialchars($request->nama_po, ENT_QUOTES, 'UTF-8'),
            'keterangan' => $request->keterangan ? htmlspecialchars($request->keterangan, ENT_QUOTES, 'UTF-8') : null
        ];

        Akap::create($data);

        return redirect()->route('akap.index')
            ->with('success', 'Data AKAP berhasil ditambahkan.');
    }

    public function show(Akap $akap)
    {
        return view('admin.akap.show', compact('akap'));
    }

    public function edit(Akap $akap)
    {
        return view('admin.akap.edit', compact('akap'));
    }

    public function update(Request $request, Akap $akap)
    {
        $validator = Validator::make($request->all(), [
            'bus_shuttle' => ['required', 'string', 'max:255', new NoScriptRule()],
            'tujuan' => ['required', 'string', 'max:255', new NoScriptRule()],
            'tarif' => ['required', 'numeric'],
            'kelas_bus' => ['required', 'string', 'max:255', new NoScriptRule()],
            'waktu_kedatangan' => ['required', 'date_format:H:i', new NoScriptRule()],
            'waktu_keberangkatan' => ['required', 'date_format:H:i', new NoScriptRule()],
            'kontak_po' => ['required', 'string', 'max:255', new NoScriptRule()],
            'nama_po' => ['required', 'string', 'max:255', new NoScriptRule()],
            'keterangan' => ['nullable', 'string', new NoScriptRule()],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('akap.edit', $akap->id)
                ->withErrors($validator)
                ->withInput();
        }

        // Sanitasi data sebelum update
        $data = [
            'bus_shuttle' => htmlspecialchars($request->bus_shuttle, ENT_QUOTES, 'UTF-8'),
            'tujuan' => htmlspecialchars($request->tujuan, ENT_QUOTES, 'UTF-8'),
            'tarif' => $request->tarif,
            'kelas_bus' => htmlspecialchars($request->kelas_bus, ENT_QUOTES, 'UTF-8'),
            'waktu_kedatangan' => htmlspecialchars($request->waktu_kedatangan, ENT_QUOTES, 'UTF-8'),
            'waktu_keberangkatan' => htmlspecialchars($request->waktu_keberangkatan, ENT_QUOTES, 'UTF-8'),
            'kontak_po' => htmlspecialchars($request->kontak_po, ENT_QUOTES, 'UTF-8'),
            'nama_po' => htmlspecialchars($request->nama_po, ENT_QUOTES, 'UTF-8'),
            'keterangan' => $request->keterangan ? htmlspecialchars($request->keterangan, ENT_QUOTES, 'UTF-8') : null
        ];

        $akap->update($data);

        return redirect()->route('akap.index')
            ->with('success', 'Data AKAP berhasil diperbarui.');
    }

    public function destroy(Akap $akap)
    {
        $akap->delete();

        return redirect()->route('akap.index')
            ->with('success', 'Data AKAP berhasil dihapus.');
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

        $akaps = Akap::where('tujuan', 'like', '%' . $keyword . '%')
            ->orWhere('nama_po', 'like', '%' . $keyword . '%')
            ->orWhere('bus_shuttle', 'like', '%' . $keyword . '%')
            ->orWhere('kelas_bus', 'like', '%' . $keyword . '%')
            ->paginate(10);

        $akaps->appends(['keyword' => $keyword]);

        return view('admin.akap.index', compact('akaps', 'keyword'));
    }
}
