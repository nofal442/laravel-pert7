<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    // Menampilkan semua data author
    public function index()
    {
        $authors = Author::all();
        return response()->json($authors);
    }

    // Menampilkan satu data author berdasarkan ID
    public function show($id)
    {
        $author = Author::find($id);
        if (!$author) {
            return response()->json(['message' => 'Author tidak ditemukan'], 404);
        }
        return response()->json($author);
    }

    // Menyimpan data author baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $author = Author::create($request->all());
        return response()->json(['message' => 'Author berhasil ditambahkan', 'data' => $author], 201);
    }

    // Memperbarui data author berdasarkan ID
    public function update(Request $request, $id)
    {
        $author = Author::find($id);
        if (!$author) {
            return response()->json(['message' => 'Author tidak ditemukan'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $author->update($request->all());
        return response()->json(['message' => 'Author berhasil diperbarui', 'data' => $author]);
    }

    // Menghapus data author berdasarkan ID
    public function destroy($id)
    {
        $author = Author::find($id);
        if (!$author) {
            return response()->json(['message' => 'Author tidak ditemukan'], 404);
        }

        $author->delete();
        return response()->json(['message' => 'Author berhasil dihapus']);
    }
}