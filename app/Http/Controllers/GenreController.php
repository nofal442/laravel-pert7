<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    // Menampilkan semua data genre
    public function index()
    {
        $genres = Genre::all();
        return response()->json($genres);
    }

    // Menampilkan satu data genre berdasarkan ID
    public function show($id)
    {
        $genre = Genre::find($id);
        if (!$genre) {
            return response()->json(['message' => 'Genre tidak ditemukan'], 404);
        }
        return response()->json($genre);
    }

    // Menyimpan data genre baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $genre = Genre::create($request->all());
        return response()->json(['message' => 'Genre berhasil ditambahkan', 'data' => $genre], 201);
    }

    // Memperbarui data genre berdasarkan ID
    public function update(Request $request, $id)
    {
        $genre = Genre::find($id);
        if (!$genre) {
            return response()->json(['message' => 'Genre tidak ditemukan'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $genre->update($request->all());
        return response()->json(['message' => 'Genre berhasil diperbarui', 'data' => $genre]);
    }

    // Menghapus data genre berdasarkan ID
    public function destroy($id)
    {
        $genre = Genre::find($id);
        if (!$genre) {
            return response()->json(['message' => 'Genre tidak ditemukan'], 404);
        }

        $genre->delete();
        return response()->json(['message' => 'Genre berhasil dihapus']);
    }
}
