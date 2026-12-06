<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    private function rules(?Book $book = null): array
    {
        return [
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'isbn'             => ['required', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($book?->id)], // isbn must be unique
            'category'         => 'required|string|max:100',
            'copies_available' => 'required|integer|min:0',
        ];
    }

    public function index(Request $request)
    {
        $books = Book::query()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$s}%")
                ->orWhere('author', 'like', "%{$s}%")
                ->orWhere('isbn', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->orderBy('title')
            ->get();

        $stats = [
            'titles'  => Book::count(),
            'copies'  => Book::sum('copies_available'),
            'out'     => Borrowing::unreturned()->count(),
            'overdue' => Borrowing::overdue()->count(),
        ];

        $categories = Book::orderBy('category')->distinct()->pluck('category');

        return view('books.index', compact('books', 'stats', 'categories'));
    }

    public function create()
    {
        $book = new Book(['copies_available' => 1]);
        $categories = Book::orderBy('category')->distinct()->pluck('category');

        return view('books.create', compact('book', 'categories'));
    }

    public function store(Request $request)
    {
        $book = Book::create($request->validate($this->rules()));

        return redirect()->route('books.index')->with('success', "“{$book->title}” was added to the shelf.");
    }

    public function show(Book $book)
    {
        $book->load(['borrowings' => fn ($q) => $q->latest('borrowed_at')->latest('id')]);

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Book::orderBy('category')->distinct()->pluck('category');

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $book->update($request->validate($this->rules($book)));

        return redirect()->route('books.index')->with('success', "“{$book->title}” was updated.");
    }

    public function destroy(Book $book)
    {
        // can't delete if still borrowed
        if ($book->hasUnreturnedBorrowings()) {
            return redirect()->route('books.index')
                ->with('error', "Can't delete “{$book->title}” — it still has unreturned borrowings.");
        }

        $title = $book->title;
        $book->delete();

        return redirect()->route('books.index')->with('success', "“{$title}” was deleted.");
    }
}
