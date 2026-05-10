<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Bookshelf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['books'] = Book::all();
        return view('books.index', $data);
    }

    /**
     * Show form create
     */
    public function create()
    {
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');
        return view('books.create', $data);
    }

    /**
     * Store new book
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'year' => 'required|integer|digits:4|min:1900|max:' . date('Y'),
            'publisher' => 'required|max:255',
            'city' => 'required|max:255',
            'cover' => 'required|image',
            'bookshelf_id' => 'required'
        ]);

        if ($request->hasFile('cover')) {
            $fileName = 'cover_' . time() . '.' . $request->file('cover')->extension();

            $path = $request->file('cover')->storeAs(
                'cover_buku',
                $fileName,
                'public'
            );

            $validated['cover'] = $fileName;
        }

        Book::create($validated);

        return redirect()->route('book.index')
            ->with('message', 'Data Berhasil Disimpan!');
    }

    /**
     * Show edit form
     */
    public function edit(string $id)
    {
        $data['book'] = Book::findOrFail($id);
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');

        return view('books.update', $data);
    }

    /**
     * Update book
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'year' => 'required|integer|digits:4|min:1900|max:' . date('Y'),
            'publisher' => 'required|max:255',
            'city' => 'required|max:255',
            'cover' => 'nullable|image',
            'bookshelf_id' => 'required'
        ]);

        $book = Book::findOrFail($id);

        if ($request->hasFile('cover')) {

            // hapus file lama
            if ($book->cover) {
                Storage::disk('public')->delete('cover_buku/' . $book->cover);
            }

            $fileName = 'cover_' . time() . '.' . $request->file('cover')->extension();

            $request->file('cover')->storeAs(
                'cover_buku',
                $fileName,
                'public'
            );

            $validated['cover'] = $fileName;
        }

        $book->update($validated);

        return redirect()->route('book.index')
            ->with('message', 'Data Berhasil Diupdate!');
    }

    /**
     * Delete book (FULL FIXED)
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        if ($book->cover) {
            Storage::disk('public')->delete('cover_buku/' . $book->cover);
        }

        $book->delete();

        return redirect()->route('book.index')
            ->with('message', 'Data Berhasil Dihapus!');
        }
}