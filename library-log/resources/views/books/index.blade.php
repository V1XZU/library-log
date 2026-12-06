@extends('layouts.app')
@section('title', 'Books')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
    <div>
        <h1 class="mb-0">The Shelf</h1>
        <div class="text-muted">Every title in the library, at a glance.</div>
    </div>
    <a href="{{ route('books.create') }}" class="btn btn-pine">+ Add a book</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="paper stat"><div class="n">{{ $stats['titles'] }}</div><small class="text-muted">Titles</small></div></div>
    <div class="col-6 col-md-3"><div class="paper stat"><div class="n">{{ $stats['copies'] }}</div><small class="text-muted">Copies on shelf</small></div></div>
    <div class="col-6 col-md-3"><div class="paper stat"><div class="n">{{ $stats['out'] }}</div><small class="text-muted">Currently out</small></div></div>
    <div class="col-6 col-md-3"><div class="paper stat" style="border-color:var(--rust)"><div class="n" style="color:var(--rust)">{{ $stats['overdue'] }}</div><small class="text-muted">Overdue</small></div></div>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search title, author or ISBN…"></div>
    <div class="col-md-3">
        <select name="category" class="form-select">
            <option value="">All categories</option>
            @foreach($categories as $c)<option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2"><button class="btn btn-outline-dark">Filter</button><a href="{{ route('books.index') }}" class="btn btn-link">Reset</a></div>
</form>

<div class="paper p-2 table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Title</th><th>Author</th><th>Category</th><th class="text-center">Copies available</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse($books as $book)
            <tr>
                <td class="fw-semibold"><a class="text-decoration-none text-dark" href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                <td>{{ $book->author }}</td>
                <td><span class="chip" style="background:{{ $book->category_color }}">{{ $book->category }}</span></td>
                <td class="text-center">
                    @if($book->copies_available > 0)
                        <span class="badge text-bg-success">{{ $book->copies_available }}</span>
                    @else
                        <span class="badge text-bg-danger">All out</span>
                    @endif
                </td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-dark">View</a>
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this book?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-5">No books found. 📚</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
