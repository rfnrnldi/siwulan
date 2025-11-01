<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\HalteBrt;
use App\Models\JadwalBrt;
use App\Rules\NoScriptRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BrtController extends Controller
{
    public function index()
    {
        $haltes = HalteBrt::with('jadwal')->orderBy('id')->get();
        $maxBus = JadwalBrt::max('nomor_bus') ?: 3;
        $maxRute = JadwalBrt::max('nomor_rute') ?: 5;

        return view('admin.brt.index', compact('haltes', 'maxBus', 'maxRute'));
    }

    public function create()
    {
        $buses = [1, 2, 3];
        $rutes = [1, 2, 3, 4, 5];

        return view('admin.brt.create', compact('buses', 'rutes'));
    }

    public function store(Request $request)
    {
        // Validasi dengan NoScriptRule
        $request->validate([
            'nama_jalan' => ['required', 'string', 'max:100', new NoScriptRule()],
            'lokasi_pemberhentian_bus' => ['required', 'string', 'max:100', new NoScriptRule()],
            'titik_bus_stop_halte' => ['nullable', 'string', new NoScriptRule()],
            'jenis_prasarana' => ['required', 'string', 'max:50', new NoScriptRule()],
            'jadwal' => 'required|array',
            'jadwal.*.nomor_bus' => 'required|integer|min:1',
            'jadwal.*.nomor_rute' => 'required|integer|min:1',
            'jadwal.*.waktu' => 'required',
        ]);

        DB::beginTransaction();

        try {
            // Sanitasi data sebelum disimpan
            $halte = HalteBrt::create([
                'nama_jalan' => htmlspecialchars($request->nama_jalan, ENT_QUOTES, 'UTF-8'),
                'lokasi_pemberhentian_bus' => htmlspecialchars($request->lokasi_pemberhentian_bus, ENT_QUOTES, 'UTF-8'),
                'titik_bus_stop_halte' => $request->titik_bus_stop_halte ? htmlspecialchars($request->titik_bus_stop_halte, ENT_QUOTES, 'UTF-8') : null,
                'jenis_prasarana' => htmlspecialchars($request->jenis_prasarana, ENT_QUOTES, 'UTF-8'),
            ]);

            // Simpan jadwal (nomor_bus, nomor_rute, waktu adalah safe karena sudah di-validate sebagai integer dan time)
            foreach ($request->jadwal as $jadwalData) {
                if (!empty($jadwalData['waktu'])) {
                    JadwalBrt::create([
                        'halte_id' => $halte->id,
                        'nomor_bus' => $jadwalData['nomor_bus'],
                        'nomor_rute' => $jadwalData['nomor_rute'],
                        'waktu' => $jadwalData['waktu'],
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('brt.index')->with('success', 'Data BRT berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function show(HalteBrt $brt)
    {
        $brt->load('jadwal');
        $maxBus = $brt->jadwal->max('nomor_bus') ?: 3;
        $maxRute = $brt->jadwal->max('nomor_rute') ?: 5;

        return view('admin.brt.show', compact('brt', 'maxBus', 'maxRute'));
    }

    public function edit(HalteBrt $brt)
    {
        $brt->load('jadwal');
        $buses = [1, 2, 3];
        $rutes = [1, 2, 3, 4, 5];

        return view('admin.brt.edit', compact('brt', 'buses', 'rutes'));
    }

    public function update(Request $request, HalteBrt $brt)
    {
        // Validasi dengan NoScriptRule
        $request->validate([
            'nama_jalan' => ['required', 'string', 'max:100', new NoScriptRule()],
            'lokasi_pemberhentian_bus' => ['required', 'string', 'max:100', new NoScriptRule()],
            'titik_bus_stop_halte' => ['nullable', 'string', new NoScriptRule()],
            'jenis_prasarana' => ['required', 'string', 'max:50', new NoScriptRule()],
            'jadwal' => 'required|array',
            'jadwal.*.id' => 'nullable|integer|exists:jadwal_brt,id',
            'jadwal.*.nomor_bus' => 'required|integer|min:1',
            'jadwal.*.nomor_rute' => 'required|integer|min:1',
            'jadwal.*.waktu' => 'required',
        ]);

        DB::beginTransaction();

        try {
            // Update halte dengan sanitasi
            $brt->update([
                'nama_jalan' => htmlspecialchars($request->nama_jalan, ENT_QUOTES, 'UTF-8'),
                'lokasi_pemberhentian_bus' => htmlspecialchars($request->lokasi_pemberhentian_bus, ENT_QUOTES, 'UTF-8'),
                'titik_bus_stop_halte' => $request->titik_bus_stop_halte ? htmlspecialchars($request->titik_bus_stop_halte, ENT_QUOTES, 'UTF-8') : null,
                'jenis_prasarana' => htmlspecialchars($request->jenis_prasarana, ENT_QUOTES, 'UTF-8'),
            ]);

            // Hapus semua jadwal lama
            JadwalBrt::where('halte_id', $brt->id)->delete();

            // Buat jadwal baru
            foreach ($request->jadwal as $jadwalData) {
                if (!empty($jadwalData['waktu'])) {
                    JadwalBrt::create([
                        'halte_id' => $brt->id,
                        'nomor_bus' => $jadwalData['nomor_bus'],
                        'nomor_rute' => $jadwalData['nomor_rute'],
                        'waktu' => $jadwalData['waktu'],
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('brt.index')->with('success', 'Data BRT berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function destroy(HalteBrt $brt)
    {
        try {
            $brt->delete();
            return redirect()->route('brt.index')->with('success', 'Data BRT berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('brt.index')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function search(Request $request)
    {
        // Validasi dan sanitasi keyword
        $request->validate([
            'keyword' => ['nullable', 'string', 'max:100', new NoScriptRule()]
        ]);

        $keyword = $request->keyword ? htmlspecialchars($request->keyword, ENT_QUOTES, 'UTF-8') : '';

        $haltes = HalteBrt::with('jadwal')
            ->where(function ($query) use ($keyword) {
                $query->where('nama_jalan', 'LIKE', "%{$keyword}%")
                    ->orWhere('lokasi_pemberhentian_bus', 'LIKE', "%{$keyword}%")
                    ->orWhere('titik_bus_stop_halte', 'LIKE', "%{$keyword}%");
            })
            ->orderBy('id')
            ->get();

        $maxBus = JadwalBrt::max('nomor_bus') ?: 3;
        $maxRute = JadwalBrt::max('nomor_rute') ?: 5;

        return view('admin.brt.index', compact('haltes', 'maxBus', 'maxRute', 'keyword'));
    }
}
