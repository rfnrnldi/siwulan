<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\JenisAngkutan;
use App\Rules\NoScriptRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JenisAngkutanController extends Controller
{
    /**
     * Menampilkan daftar jenis angkutan.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $jenisAngkutan = JenisAngkutan::all();
        return view('admin.jenis-angkutan.index', compact('jenisAngkutan'));
    }

    /**
     * Menampilkan form untuk membuat jenis angkutan baru.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.jenis-angkutan.create');
    }

    /**
     * Menyimpan jenis angkutan baru ke dalam database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_jenis' => ['required', 'string', 'max:10', 'unique:jenis_angkutan', new NoScriptRule()],
            'nama_jenis' => ['required', 'string', 'max:50', new NoScriptRule()],
            'deskripsi' => ['nullable', 'string', new NoScriptRule()]
        ]);

        if ($validator->fails()) {
            return redirect()->route('jenis-angkutan.create')
                ->withErrors($validator)
                ->withInput();
        }

        // Sanitasi data sebelum disimpan
        $data = [
            'kode_jenis' => htmlspecialchars($request->kode_jenis, ENT_QUOTES, 'UTF-8'),
            'nama_jenis' => htmlspecialchars($request->nama_jenis, ENT_QUOTES, 'UTF-8'),
            'deskripsi' => $request->deskripsi ? htmlspecialchars($request->deskripsi, ENT_QUOTES, 'UTF-8') : null
        ];

        JenisAngkutan::create($data);

        return redirect()->route('jenis-angkutan.index')
            ->with('success', 'Informasi angkutan berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail dari jenis angkutan tertentu.
     *
     * @param  \App\Models\JenisAngkutan  $jenisAngkutan
     * @return \Illuminate\Http\Response
     */
    public function show(JenisAngkutan $jenisAngkutan)
    {
        return view('admin.jenis-angkutan.show', compact('jenisAngkutan'));
    }

    /**
     * Menampilkan form untuk mengedit jenis angkutan.
     *
     * @param  \App\Models\JenisAngkutan  $jenisAngkutan
     * @return \Illuminate\Http\Response
     */
    public function edit(JenisAngkutan $jenisAngkutan)
    {
        return view('admin.jenis-angkutan.edit', compact('jenisAngkutan'));
    }

    /**
     * Mengupdate jenis angkutan di dalam database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\JenisAngkutan  $jenisAngkutan
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, JenisAngkutan $jenisAngkutan)
    {
        $validator = Validator::make($request->all(), [
            'kode_jenis' => ['required', 'string', 'max:10', 'unique:jenis_angkutan,kode_jenis,' . $jenisAngkutan->id . ',id', new NoScriptRule()],
            'nama_jenis' => ['required', 'string', 'max:50', new NoScriptRule()],
            'deskripsi' => ['nullable', 'string', new NoScriptRule()]
        ]);

        if ($validator->fails()) {
            return redirect()->route('jenis-angkutan.edit', $jenisAngkutan->id)
                ->withErrors($validator)
                ->withInput();
        }

        // Sanitasi data sebelum update
        $data = [
            'kode_jenis' => htmlspecialchars($request->kode_jenis, ENT_QUOTES, 'UTF-8'),
            'nama_jenis' => htmlspecialchars($request->nama_jenis, ENT_QUOTES, 'UTF-8'),
            'deskripsi' => $request->deskripsi ? htmlspecialchars($request->deskripsi, ENT_QUOTES, 'UTF-8') : null
        ];

        $jenisAngkutan->update($data);

        return redirect()->route('jenis-angkutan.index')
            ->with('success', 'Informasi angkutan berhasil diperbarui!');
    }

    /**
     * Menghapus jenis angkutan dari database.
     *
     * @param  \App\Models\JenisAngkutan  $jenisAngkutan
     * @return \Illuminate\Http\Response
     */
    public function destroy(JenisAngkutan $jenisAngkutan)
    {
        try {
            $jenisAngkutan->delete();

            return redirect()->route('jenis-angkutan.index')
                ->with('success', 'Informasi angkutan berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('jenis-angkutan.index')
                ->with('error', 'Gagal menghapus informasi angkutan. Silakan coba lagi.');
        }
    }

    /**
     * Search function dengan XSS protection
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'keyword' => ['nullable', 'string', 'max:100', new NoScriptRule()]
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        $keyword = $request->keyword ? htmlspecialchars($request->keyword, ENT_QUOTES, 'UTF-8') : '';

        $jenisAngkutan = JenisAngkutan::where('nama_jenis', 'like', '%' . $keyword . '%')
            ->orWhere('kode_jenis', 'like', '%' . $keyword . '%')
            ->get();

        return view('admin.jenis-angkutan.index', compact('jenisAngkutan', 'keyword'));
    }
}
