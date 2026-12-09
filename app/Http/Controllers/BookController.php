<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(10);

        $stats = [
            'titles' => Book::count(),

            'copies' => Book::sum('copies_available'),

            'out' => Borrowing::whereNull('returned_at')->count(),

            'available' => Book::sum('copies_available'),

            'overdue' => Borrowing::whereNull('returned_at')
                ->whereDate('due_date', '<', today())
                ->count(),
        ];

        $categories = Book::distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('books.index', compact(
            'books',
            'stats',
            'categories'
        ));
    }

    public function create()
    {
        $book = new Book();

        $categories = Book::distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('books.create', compact(
            'book',
            'categories'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|max:50|unique:books,isbn',
            'category' => 'required|string|max:100',
            'copies_available' => 'required|integer|min:0',
        ]);

        Book::create($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Book added successfully!');
    }

    public function show(Book $book)
    {
        $book->load('borrowings');

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Book::distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('books.edit', compact(
            'book',
            'categories'
        ));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',

            'author' => 'required|string|max:255',

            'isbn' => [
                'required',
                'string',
                'max:50',
                Rule::unique('books', 'isbn')->ignore($book->id),
            ],

            'category' => 'required|string|max:100',

            'copies_available' => 'required|integer|min:0',
        ]);

        $book->update($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        if ($book->borrowings()->whereNull('returned_at')->exists()) {
            return redirect()
                ->route('books.index')
                ->with('error', 'Cannot delete a book with unreturned borrowings.');
        }

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Book deleted successfully!');
    }
}
