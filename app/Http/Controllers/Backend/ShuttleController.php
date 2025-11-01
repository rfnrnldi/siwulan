<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Shuttle;
use App\Rules\NoScriptRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShuttleController extends Controller
{
    /**
     * Display a listing of the shuttles.
     */
    public function index(Request $request)
    {
        $query = Shuttle::query();

        // Filter berdasarkan keyword pencarian dengan XSS protection
        if ($request->filled('keyword')) {
            // Validasi input search
            $validator = Validator::make($request->all(), [
                'keyword' => ['nullable', 'string', 'max:100', new NoScriptRule()]
            ]);

            if ($validator->fails()) {
                return redirect()->route('shuttle.index')
                    ->with('error', 'Kata kunci pencarian mengandung karakter yang tidak diizinkan.');
            }

            $keyword = htmlspecialchars($request->keyword, ENT_QUOTES, 'UTF-8');

            $query->where(function ($q) use ($keyword) {
                $q->where('nama_shuttle', 'like', '%' . $keyword . '%')
                    ->orWhere('tujuan', 'like', '%' . $keyword . '%')
                    ->orWhere('kontak_po', 'like', '%' . $keyword . '%')
                    ->orWhere('ket', 'like', '%' . $keyword . '%');
            });
        }

        $shuttles = $query->orderBy('created_at', 'desc')->get();

        return view('admin.shuttle.index', compact('shuttles'));
    }

    /**
     * Show the form for creating a new shuttle.
     */
    public function create()
    {
        return view('admin.shuttle.create');
    }

    /**
     * Store a newly created shuttle in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_shuttle' => ['required', 'string', 'max:255', new NoScriptRule()],
            'tujuan' => ['required', 'string', 'max:255', new NoScriptRule()],
            'waktu_keberangkatan' => ['required', 'string', new NoScriptRule()],
            'harga_tiket' => 'required|integer|min:0',
            'kontak_po' => ['nullable', 'string', 'max:20', new NoScriptRule()],
            'ket' => ['nullable', 'string', 'max:500', new NoScriptRule()],
            'alamat' => ['nullable', 'string', 'max:1000', new NoScriptRule()],
        ]);

        try {
            // Sanitize input data
            $sanitizedData = [
                'nama_shuttle' => htmlspecialchars($validated['nama_shuttle'], ENT_QUOTES, 'UTF-8'),
                'tujuan' => htmlspecialchars($validated['tujuan'], ENT_QUOTES, 'UTF-8'),
                'waktu_keberangkatan' => htmlspecialchars($validated['waktu_keberangkatan'], ENT_QUOTES, 'UTF-8'),
                'harga_tiket' => $validated['harga_tiket'], // Integer, no sanitization needed
                'kontak_po' => $validated['kontak_po'] ? htmlspecialchars($validated['kontak_po'], ENT_QUOTES, 'UTF-8') : null,
                'ket' => $validated['ket'] ? htmlspecialchars($validated['ket'], ENT_QUOTES, 'UTF-8') : null,
                'alamat' => $validated['alamat'] ? htmlspecialchars($validated['alamat'], ENT_QUOTES, 'UTF-8') : null,
            ];

            Shuttle::create($sanitizedData);

            return redirect()->route('shuttle.index')
                ->with('success', 'Data shuttle berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified shuttle.
     */
    public function show(Shuttle $shuttle)
    {
        return view('admin.shuttle.show', compact('shuttle'));
    }

    /**
     * Show the form for editing the specified shuttle.
     */
    public function edit(Shuttle $shuttle)
    {
        return view('admin.shuttle.edit', compact('shuttle'));
    }

    /**
     * Update the specified shuttle in database.
     */
    public function update(Request $request, Shuttle $shuttle)
    {
        $validated = $request->validate([
            'nama_shuttle' => ['required', 'string', 'max:255', new NoScriptRule()],
            'tujuan' => ['required', 'string', 'max:255', new NoScriptRule()],
            'waktu_keberangkatan' => ['required', 'string', new NoScriptRule()],
            'harga_tiket' => 'required|integer|min:0',
            'kontak_po' => ['nullable', 'string', 'max:20', new NoScriptRule()],
            'ket' => ['nullable', 'string', 'max:500', new NoScriptRule()],
            'alamat' => ['nullable', 'string', 'max:1000', new NoScriptRule()],
        ]);

        try {
            // Sanitize input data
            $sanitizedData = [
                'nama_shuttle' => htmlspecialchars($validated['nama_shuttle'], ENT_QUOTES, 'UTF-8'),
                'tujuan' => htmlspecialchars($validated['tujuan'], ENT_QUOTES, 'UTF-8'),
                'waktu_keberangkatan' => htmlspecialchars($validated['waktu_keberangkatan'], ENT_QUOTES, 'UTF-8'),
                'harga_tiket' => $validated['harga_tiket'], // Integer, no sanitization needed
                'kontak_po' => $validated['kontak_po'] ? htmlspecialchars($validated['kontak_po'], ENT_QUOTES, 'UTF-8') : null,
                'ket' => $validated['ket'] ? htmlspecialchars($validated['ket'], ENT_QUOTES, 'UTF-8') : null,
                'alamat' => $validated['alamat'] ? htmlspecialchars($validated['alamat'], ENT_QUOTES, 'UTF-8') : null,
            ];

            $shuttle->update($sanitizedData);

            return redirect()->route('shuttle.index')
                ->with('success', 'Data shuttle berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified shuttle from database.
     */
    public function destroy(Shuttle $shuttle)
    {
        try {
            $shuttle->delete();

            return redirect()->route('shuttle.index')
                ->with('success', 'Data shuttle berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus data. Silakan coba lagi.');
        }
    }

    /**
     * Search shuttles (alternative method if needed separately)
     */
    public function search(Request $request)
    {
        // Validasi input search dengan XSS protection
        $validator = Validator::make($request->all(), [
            'keyword' => ['nullable', 'string', 'max:100', new NoScriptRule()]
        ]);

        if ($validator->fails()) {
            return redirect()->route('shuttle.index')
                ->with('error', 'Kata kunci pencarian mengandung karakter yang tidak diizinkan.');
        }

        // Redirect to index with search parameters
        return redirect()->route('shuttle.index', ['keyword' => $request->keyword]);
    }
}
