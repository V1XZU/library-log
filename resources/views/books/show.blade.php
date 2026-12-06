@extends('layouts.app')
@section('title', $book->title)

@section('content')
<a href="{{ route('books.index') }}" class="text-decoration-none">← Back to the shelf</a>

<div class="paper p-4 my-3">
    <div class="d-flex justify-content-between flex-wrap gap-3">
        <div>
            <span class="chip" style="background:{{ $book->category_color }}">{{ $book->category }}</span>
            <h1 class="mt-2 mb-0">{{ $book->title }}</h1>
            <div class="text-muted">by {{ $book->author }} · ISBN {{ $book->isbn }}</div>
        </div>
        <div class="text-end">
            <div class="text-muted small">Copies available</div>
            <div class="stat n" style="font-family:Fraunces,serif;font-size:2.4rem">{{ $book->copies_available }}</div>
            @if($book->copies_available > 0)
                <a href="{{ route('borrowings.create', ['book_id' => $book->id]) }}" class="btn btn-pine btn-sm">Borrow this book</a>
            @endif
            <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-primary btn-sm">Edit</a>
        </div>
    </div>
</div>

<h3>Borrowing history</h3>
<div class="paper p-2 table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Borrower</th><th>ID</th><th>Borrowed</th><th>Due</th><th>Returned</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($book->borrowings as $b)
            <tr class="{{ $b->status === 'overdue' ? 'table-danger' : '' }}">
                <td>{{ $b->borrower_name }}</td>
                <td>{{ $b->borrower_id_number }}</td>
                <td>{{ $b->borrowed_at->format('M d, Y') }}</td>
                <td>{{ $b->due_date->format('M d, Y') }}</td>
                <td>{{ $b->returned_at?->format('M d, Y') ?? '—' }}</td>
                <td><span class="badge {{ $b->badge_class }}">{{ ucfirst($b->status) }}</span></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Nobody has borrowed this book yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
