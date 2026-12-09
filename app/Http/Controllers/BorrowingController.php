<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        if (!in_array($status, ['all', 'borrowed', 'overdue', 'returned'])) {
            $status = 'all';
        }

        $query = Borrowing::with('book');

        if ($status === 'borrowed') {
            $query->whereNull('returned_at')
                ->whereDate('due_date', '>=', today());
        } elseif ($status === 'overdue') {
            $query->whereNull('returned_at')
                ->whereDate('due_date', '<', today());
        } elseif ($status === 'returned') {
            $query->whereNotNull('returned_at');
        }

        $borrowings = $query->latest()->paginate(10)->withQueryString();

        $counts = [
            'all' => Borrowing::count(),

            'borrowed' => Borrowing::whereNull('returned_at')
                ->whereDate('due_date', '>=', today())
                ->count(),

            'overdue' => Borrowing::overdue()->count(),

            'returned' => Borrowing::whereNotNull('returned_at')
                ->count(),
        ];

        return view('borrowings.index', compact(
            'borrowings',
            'status',
            'counts'
        ));
    }

    public function create(Request $request)
    {
        $books = Book::available()
            ->orderBy('title')
            ->get();

        $selected = $request->query('book_id');

        return view('borrowings.create', compact(
            'books',
            'selected'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',

            'borrower_name' => 'required|string|max:255',

            'borrower_id_number' => 'required|string|max:100',

            'due_date' => 'required|date|after:today',
        ]);

        DB::transaction(function () use ($validated) {

            $book = Book::whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->copies_available < 1) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'book_id' => 'This book has no available copies.',
                ]);
            }

            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => $validated['borrower_name'],
                'borrower_id_number' => $validated['borrower_id_number'],
                'borrowed_at' => today(),
                'due_date' => $validated['due_date'],
                'returned_at' => null,
            ]);

            $book->decrement('copies_available');
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Book borrowed successfully!');
    }

    public function returnBook($id)
    {
        DB::transaction(function () use ($id) {

            $borrowing = Borrowing::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($borrowing->returned_at !== null) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'borrowing' => 'This book has already been returned.',
                ]);
            }

            $book = Book::whereKey($borrowing->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            $borrowing->update([
                'returned_at' => today(),
            ]);

            $book->increment('copies_available');
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Book returned successfully!');
    }
}
