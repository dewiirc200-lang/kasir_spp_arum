<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jenjang;
use Illuminate\Validation\Rule;

class JenjangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $jenjangs = Jenjang::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama_jenjang', 'like', "%{$search}%")
                      ->orWhere('keterangan', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('jenjang.index', compact('jenjangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jenjang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_jenjang' => 'required|string|max:225',
            'keterangan'   => 'nullable|string',
            'status'       => 'required|string|max:20',
        ]);

        Jenjang::create($data);

        return redirect()->route('jenjang.index')
            ->with('success', 'Data jenjang berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jenjang $jenjang)
    {
        return view('jenjang.edit', compact('jenjang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jenjang $jenjang)
    {
        $data = $request->validate([
            'nama_jenjang' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status'     => 'required|string|max:20',
        ]);

        $jenjang->update($data);

        return redirect()->route('jenjang.index')
            ->with('success', 'Data jenjang berhasil diperbarui.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Jenjang $jenjang)
    {
        return view('jenjang.show', compact('jenjang'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jenjang $jenjang)
    {
        $jenjang->delete();

        return redirect()->route('jenjang.index')
            ->with('success', 'Data jenjang berhasil dihapus.');
    }
}
