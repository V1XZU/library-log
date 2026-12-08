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
        if (! in_array($status, ['all', 'borrowed', 'overdue', 'returned'])) {
            $status = 'all';
        }

        $borrowings = Borrowing::with('book')
            ->status($status)
            ->latest('borrowed_at')
            ->latest('id')
            ->get();

        $counts = [
            'all'      => Borrowing::count(),
            'borrowed' => Borrowing::borrowed()->count(),
            'overdue'  => Borrowing::overdue()->count(),
            'returned' => Borrowing::returned()->count(),
        ];

        return view('borrowings.index', compact('borrowings', 'status', 'counts'));
    }

    public function create(Request $request)
    {
        $books = Book::available()->orderBy('title')->get();
        $selected = $request->query('book_id');

        return view('borrowings.create', compact('books', 'selected'));
    }

    public function store(Request $request)
    {
$request->merge(['borrower_id_number' => preg_replace('/[^0-9-]/', '', str_replace(['–', '—', '‑', '−'], '-', (string) $request->borrower_id_number))]);

        $data = $request->validate([
            'book_id'            => 'required|exists:books,id',
            'borrower_name'      => 'required|string|max:255',
            'borrower_id_number' => ['required', 'regex:/^(221|231|241|251|261)-[0-9]{5}$/'],
            'due_date'           => 'required|date|after:today', // must be after today
        ], [
            'borrower_id_number.regex' => 'Please enter a valid CSU ID number.',
        ]);

        $book = Book::findOrFail($data['book_id']);

        // no copies left
        if ($book->copies_available < 1) {
            return back()->withInput()->withErrors([
                'book_id' => "No copies of “{$book->title}” are available right now.",
            ]);
        }

        DB::transaction(function () use ($data, $book) {
            Borrowing::create($data + ['borrowed_at' => today()]);
            $book->decrement('copies_available');
        });

        return redirect()->route('borrowings.index')
            ->with('success', "“{$book->title}” was borrowed by {$data['borrower_name']}.");
    }

    public function returnBook(Borrowing $borrowing)
    {
        // already returned
        if ($borrowing->returned_at) {
            return back()->with('error', 'This book has already been returned.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->update(['returned_at' => today()]);
            $borrowing->book->increment('copies_available');
        });

        return back()->with('success', "“{$borrowing->book->title}” was returned. Thanks, {$borrowing->borrower_name}!");
    }
}
