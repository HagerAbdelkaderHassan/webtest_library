<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        // التحقق من الصلاحية (Admin أو Librarian)
        if (!auth()->user()->isAdmin() && !auth()->user()->isLibrarian()) {
            return redirect('/dashboard')->with('error', 'Access denied.');
        }
        return view('books.create');
    }

    public function store(Request $request)
    {
        // التحقق من الصلاحية
        if (!auth()->user()->isAdmin() && !auth()->user()->isLibrarian()) {
            return redirect('/dashboard')->with('error', 'Access denied.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'description' => 'required|string',
            'available_copies' => 'required|integer|min:0',
            'total_copies' => 'required|integer|min:1',
        ]);

        Book::create($request->all());
        return redirect()->route('books.index')->with('success', 'Book added successfully!');
    }

    public function edit(Book $book)
    {
        // التحقق من الصلاحية
        if (!auth()->user()->isAdmin() && !auth()->user()->isLibrarian()) {
            return redirect('/dashboard')->with('error', 'Access denied.');
        }
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        // التحقق من الصلاحية
        if (!auth()->user()->isAdmin() && !auth()->user()->isLibrarian()) {
            return redirect('/dashboard')->with('error', 'Access denied.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn,' . $book->id,
            'description' => 'required|string',
            'available_copies' => 'required|integer|min:0',
            'total_copies' => 'required|integer|min:1',
        ]);

        $book->update($request->all());
        return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        // التحقق من الصلاحية
        if (!auth()->user()->isAdmin() && !auth()->user()->isLibrarian()) {
            return redirect('/dashboard')->with('error', 'Access denied.');
        }
        
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }
}