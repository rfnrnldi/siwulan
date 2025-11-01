<?php

namespace App\Http\Controllers\Backend;

use App\Models\Akdp;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Rules\NoScriptRule;

class AkdpController extends Controller
{
    /**
     * Menampilkan daftar semua data AKDP dengan pagination.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $akdps = Akdp::paginate(10); // Pagination dengan 10 data per halaman
        return view('admin.akdp.index', compact('akdps'));
    }

    /**
     * Menampilkan form untuk membuat data AKDP baru.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.akdp.create');
    }

    /**
     * Menyimpan data AKDP baru ke dalam database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bus_shuttle' => ['required', 'string', 'max:255', new NoScriptRule()],
            'tujuan' => ['required', 'string', 'max:255', new NoScriptRule()],
            'tarif' => 'required|numeric',
            'waktu_kedatangan' => ['required', 'date_format:H:i', new NoScriptRule()],
            'waktu_keberangkatan' => ['required', 'date_format:H:i', new NoScriptRule()],
            'kontak_po' => ['required', 'string', 'max:255', new NoScriptRule()],
            'nama_po' => ['required', 'string', 'max:255', new NoScriptRule()],
            'keterangan' => ['nullable', 'string', new NoScriptRule()],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('akdp.create')
                ->withErrors($validator)
                ->withInput();
        }

        // Input sanitization sebelum menyimpan
        $sanitizedData = [
            'bus_shuttle' => htmlspecialchars($request->bus_shuttle, ENT_QUOTES, 'UTF-8'),
            'tujuan' => htmlspecialchars($request->tujuan, ENT_QUOTES, 'UTF-8'),
            'tarif' => $request->tarif,
            'waktu_kedatangan' => htmlspecialchars($request->waktu_kedatangan, ENT_QUOTES, 'UTF-8'),
            'waktu_keberangkatan' => htmlspecialchars($request->waktu_keberangkatan, ENT_QUOTES, 'UTF-8'),
            'kontak_po' => htmlspecialchars($request->kontak_po, ENT_QUOTES, 'UTF-8'),
            'nama_po' => htmlspecialchars($request->nama_po, ENT_QUOTES, 'UTF-8'),
            'keterangan' => $request->keterangan ? htmlspecialchars($request->keterangan, ENT_QUOTES, 'UTF-8') : null,
        ];

        Akdp::create($sanitizedData);

        return redirect()->route('akdp.index')
            ->with('success', 'Data AKDP berhasil ditambahkan.');
    }

    /**
     * Menampilkan data AKDP tertentu.
     *
     * @param  \App\Models\Akdp $akdp
     * @return \Illuminate\Http\Response
     */
    public function show(Akdp $akdp)
    {
        return view('admin.akdp.show', compact('akdp'));
    }

    /**
     * Menampilkan form untuk mengedit data AKDP.
     *
     * @param  \App\Models\Akdp  $akdp
     * @return \Illuminate\Http\Response
     */
    public function edit(Akdp $akdp)
    {
        return view('admin.akdp.edit', compact('akdp'));
    }

    /**
     * Memperbarui data AKDP di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Akdp  $akdp
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Akdp $akdp)
    {
        $validator = Validator::make($request->all(), [
            'bus_shuttle' => ['required', 'string', 'max:255', new NoScriptRule()],
            'tujuan' => ['required', 'string', 'max:255', new NoScriptRule()],
            'tarif' => 'required|numeric',
            'waktu_kedatangan' => ['required', 'date_format:H:i', new NoScriptRule()],
            'waktu_keberangkatan' => ['required', 'date_format:H:i', new NoScriptRule()],
            'kontak_po' => ['required', 'string', 'max:255', new NoScriptRule()],
            'nama_po' => ['required', 'string', 'max:255', new NoScriptRule()],
            'keterangan' => ['nullable', 'string', new NoScriptRule()],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('akdp.edit', $akdp->id)
                ->withErrors($validator)
                ->withInput();
        }

        // Input sanitization untuk update
        $sanitizedData = [
            'bus_shuttle' => htmlspecialchars($request->bus_shuttle, ENT_QUOTES, 'UTF-8'),
            'tujuan' => htmlspecialchars($request->tujuan, ENT_QUOTES, 'UTF-8'),
            'tarif' => $request->tarif,
            'waktu_kedatangan' => htmlspecialchars($request->waktu_kedatangan, ENT_QUOTES, 'UTF-8'),
            'waktu_keberangkatan' => htmlspecialchars($request->waktu_keberangkatan, ENT_QUOTES, 'UTF-8'),
            'kontak_po' => htmlspecialchars($request->kontak_po, ENT_QUOTES, 'UTF-8'),
            'nama_po' => htmlspecialchars($request->nama_po, ENT_QUOTES, 'UTF-8'),
            'keterangan' => $request->keterangan ? htmlspecialchars($request->keterangan, ENT_QUOTES, 'UTF-8') : null,
        ];

        $akdp->update($sanitizedData);

        return redirect()->route('akdp.index')
            ->with('success', 'Data AKDP berhasil diperbarui.');
    }

    /**
     * Menghapus data AKDP dari database.
     *
     * @param  \App\Models\Akdp  $akdp
     * @return \Illuminate\Http\Response
     */
    public function destroy(Akdp $akdp)
    {
        $akdp->delete();

        return redirect()->route('akdp.index')
            ->with('success', 'Data AKDP berhasil dihapus.');
    }

    /**
     * Menampilkan data AKDP berdasarkan kriteria pencarian dengan pagination.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        // Sanitasi input search untuk mencegah XSS
        $keyword = htmlspecialchars($request->input('keyword'), ENT_QUOTES, 'UTF-8');

        $akdps = Akdp::where('tujuan', 'like', "%$keyword%")
            ->orWhere('nama_po', 'like', "%$keyword%")
            ->orWhere('bus_shuttle', 'like', "%$keyword%")
            ->paginate(10);

        $akdps->appends(['keyword' => $keyword]);

        return view('admin.akdp.index', compact('akdps'));
    }
}
