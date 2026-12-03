<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $mata_pelajarans = MataPelajaran::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_mapel', 'like', "%{$search}%")
                      ->orWhere('nama_mapel', 'like', "%{$search}%");
                });
            })
            ->paginate(10);

        return view('mata_pelajaran.index', compact('mata_pelajarans'));
    }

    public function create()
    {
        return view('mata_pelajaran.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_mapel' => 'required|string|unique:mata_pelajarans,kode_mapel|max:20',
            'nama_mapel' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status'     => 'required|string|max:20',
        ]);

        MataPelajaran::create($data);

        return redirect()->route('mata_pelajaran.index')
            ->with('success', 'Data mata pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mata_pelajaran)
    {
        return view('mata_pelajaran.edit', compact('mata_pelajaran'));
    }

    public function update(Request $request, MataPelajaran $mata_pelajaran)
    {
        $data = $request->validate([
            'kode_mapel' => 'required|string|unique:mata_pelajarans,kode_mapel,' . $mata_pelajaran->id . '|max:20',
            'nama_mapel' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status'     => 'required|string|max:20',
        ]);

        $mata_pelajaran->update($data);

        return redirect()->route('mata_pelajaran.index')
            ->with('success', 'Data mata pelajaran berhasil diperbarui.');
    }

    public function show(MataPelajaran $mata_pelajaran)
    {
        return view('mata_pelajaran.show', compact('mata_pelajaran'));
    }

    public function destroy(MataPelajaran $mata_pelajaran)
    {
        $mata_pelajaran->delete();

        return redirect()->route('mata_pelajaran.index')
            ->with('success', 'Data mata pelajaran berhasil dihapus.');
    }
}
