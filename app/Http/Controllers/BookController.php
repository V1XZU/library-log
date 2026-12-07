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
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => [
                'required',
                'string',
                'max:20',
                Rule::unique('books', 'isbn')->ignore($book?->id),
            ],
            'category' => 'required|string|max:255',
            'copies_available' => 'required|integer|min:0',
        ];
    }

    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $books = $query->orderBy('title')->paginate(10);

        $categories = Book::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $totalBooks = Book::count();

        $totalBorrowed = Borrowing::whereNull('returned_at')->count();

        $overdueBooks = Borrowing::whereNull('returned_at')
            ->whereDate('due_date', '<', now())
            ->count();

        return view('books.index', compact(
            'books',
            'categories',
            'totalBooks',
            'totalBorrowed',
            'overdueBooks'
        ));
    }

    public function create()
    {
        $book = new Book([
            'copies_available' => 1,
        ]);

        return view('books.create', compact('book'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book added successfully.');
    }

    public function show(Book $book)
    {
        $book->load('borrowings');

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate($this->rules($book));

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        if ($book->borrowings()->whereNull('returned_at')->exists()) {
            return redirect()->route('books.index')
                ->with('error', 'Cannot delete a book with unreturned borrowings.');
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted successfully.');
    }
}
