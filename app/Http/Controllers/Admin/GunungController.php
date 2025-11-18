<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gunung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GunungController extends Controller
{
    public function index()
    {
        $gunungs = Gunung::orderBy('created_at', 'desc')->get();
        return view('admin.gunung.index', compact('gunungs'));
    }

    public function create()
    {
        return view('admin.gunung.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_gunung' => 'required',
            'deskripsi' => 'required',
            'tips' => 'required',
            'estimasi_pendakian' => 'required',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'foto' => 'nullable|image',
            'foto_view1' => 'nullable|image',
            'foto_view2' => 'nullable|image',
            'foto_view3' => 'nullable|image',
            'foto_view4' => 'nullable|image',
            'foto_view5' => 'nullable|image',
            'is_popular' => 'nullable|boolean',
        ]);

        // Foto utama
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('gunung', 'public');
        }

        // Foto view1 - view5
        foreach (range(1,5) as $i) {
            $field = "foto_view$i";
            if ($request->hasFile($field)) {
                $validated[$field] = $request->file($field)->store('gunung/view', 'public');
            }
        }

        // Simpan is_popular
        $validated['is_popular'] = $request->has('is_popular');

        Gunung::create($validated);

        return redirect()->route('admin.gunung.index')->with('success', 'Gunung berhasil ditambahkan!');
    }

    public function edit(Gunung $gunung)
    {
        return view('admin.gunung.edit', compact('gunung'));
    }

    public function update(Request $request, Gunung $gunung)
    {
        $validated = $request->validate([
            'nama_gunung' => 'required',
            'deskripsi' => 'required',
            'tips' => 'required',
            'estimasi_pendakian' => 'required',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'foto' => 'nullable|image',
            'foto_view1' => 'nullable|image',
            'foto_view2' => 'nullable|image',
            'foto_view3' => 'nullable|image',
            'foto_view4' => 'nullable|image',
            'foto_view5' => 'nullable|image',
            'is_popular' => 'nullable|boolean',
        ]);

        // Update foto utama
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('gunung', 'public');
        }

        // Update foto view1 - view5
        foreach (range(1,5) as $i) {
            $field = "foto_view$i";
            if ($request->hasFile($field)) {
                $validated[$field] = $request->file($field)->store('gunung/view', 'public');
            }
        }

        // Update is_popular
        $validated['is_popular'] = $request->has('is_popular');

        $gunung->update($validated);

        return redirect()->route('admin.gunung.index')->with('success', 'Gunung berhasil diperbarui!');
    }

    public function destroy(Gunung $gunung)
    {
        // Hapus foto utama
        if ($gunung->foto && Storage::disk('public')->exists($gunung->foto)) {
            Storage::disk('public')->delete($gunung->foto);
        }

        // Hapus gunung
        $gunung->delete();

        return redirect()->route('admin.gunung.index')->with('success', 'Gunung berhasil dihapus.');
    }
}
