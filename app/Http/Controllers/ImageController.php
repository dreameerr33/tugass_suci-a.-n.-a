<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    public function index()
    {
        $images = Image::all();
        return view('images.index', compact('images'));
    }

    public function create()
    {
        return view('images.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $path = $request->file('gambar')->store('images', 'public');

        Image::create([
            'nama_file' => $path
        ]);

        return redirect()->route('images.index')->with('success', 'Gambar berhasil diupload!');
    }

    public function show($id)
    {
        $image = Image::findOrFail($id);
        return view('images.detail', compact('image'));
    }

    public function edit($id)
    {
        $image = Image::findOrFail($id);
        return view('images.edit', compact('image'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'gambar' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $image = Image::findOrFail($id);

        if ($request->hasFile('gambar')) {

            // hapus gambar lama
            Storage::disk('public')->delete($image->nama_file);

            $path = $request->file('gambar')->store('images', 'public');
            $image->nama_file = $path;
        }

        $image->save();

        return redirect()->route('images.index')->with('success', 'Gambar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $image = Image::findOrFail($id);

        Storage::disk('public')->delete($image->nama_file);

        $image->delete();

        return redirect()->route('images.index')->with('success', 'Gambar berhasil dihapus!');
    }
}
