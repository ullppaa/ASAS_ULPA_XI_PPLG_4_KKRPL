<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Guru;
use App\Models\Mapel;

class GuruController extends Controller
{
    // Menampilkan data guru
    public function index()
    {
        $gurus = Guru::with('mapel')->get();

        return view('data-guru', compact('gurus'));
    }

    // Menambahkan data guru
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:tbl_guru,nip',
            'nama_guru' => 'required',
            'nama_mapel' => 'required|string|max:100',
        ]);

        $mapel = Mapel::firstOrCreate([
            'nama_mapel' => trim($request->nama_mapel),
        ]);

        Guru::create([
            'nip' => $request->nip,
            'nama_guru' => $request->nama_guru,
            'id_mapel' => $mapel->id,
        ]);

        return redirect()->route('data.guru')
            ->with('success', 'Data guru berhasil ditambahkan!');
    }

    // Mengubah data guru
    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'nip' => [
                'required',
                Rule::unique('tbl_guru', 'nip')
                    ->ignore($guru->id_guru, 'id_guru'),
            ],
            'nama_guru' => 'required',
            'nama_mapel' => 'required|string|max:100',
        ]);

        $mapel = Mapel::firstOrCreate([
            'nama_mapel' => trim($request->nama_mapel),
        ]);

        $guru->update([
            'nip' => $request->nip,
            'nama_guru' => $request->nama_guru,
            'id_mapel' => $mapel->id,
        ]);

        return redirect()->route('data.guru')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    // Menghapus data guru
    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();

        return redirect()->route('data.guru')
            ->with('success', 'Data guru berhasil dihapus!');
    }
}
