<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Menampilkan semua daftar buku.
     */
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Book::all()
        ], 200);
    }

    /**
     * Menambahkan data buku baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'author' => 'required',
            'year' => 'required|integer',
            'description' => 'required'
        ]);

        $book = Book::create($validated);

        return response()->json([
            'status' => 'success',
            'data' => $book
        ], 201);
    }

    /**
     * Menampilkan detail satu buku berdasarkan ID.
     */
    public function show(Book $book)
    {
        return response()->json([
            'status' => 'success',
            'data' => $book
        ], 200);
    }

    /**
     * Memperbarui data buku berdasarkan ID.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required',
            'author' => 'sometimes|required',
            'year' => 'sometimes|required|integer',
            'description' => 'sometimes|required'
        ]);

        $book->update($validated);

        return response()->json([
            'status' => 'success',
            'data' => $book
        ], 200);
    }

    /**
     * Menghapus buku berdasarkan ID.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Buku berhasil dihapus'
        ], 200);
    }
}
