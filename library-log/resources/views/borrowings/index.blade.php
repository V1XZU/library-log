@extends('layouts.app')
@section('title', 'Borrowing Log')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
    <div>
        <h1 class="mb-0">Borrowing Log</h1>
        <div class="text-muted">Who has what, and when it's due back.</div>
    </div>
    <a href="{{ route('borrowings.create') }}" class="btn btn-pine">+ Borrow a book</a>
</div>

<ul class="nav nav-pills pill-tabs mb-3 flex-wrap">
    @foreach(['all' => 'All', 'borrowed' => 'Borrowed', 'overdue' => 'Overdue', 'returned' => 'Returned'] as $key => $label)
        <li class="nav-item">
            <a class="nav-link {{ $status === $key ? 'active' : '' }}" href="{{ route('borrowings.index', ['status' => $key]) }}">
                {{ $label }} <span class="badge rounded-pill text-bg-light">{{ $counts[$key] }}</span>
            </a>
        </li>
    @endforeach
</ul>

<div class="paper p-2 table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Book</th><th>Borrower</th><th>Borrowed</th><th>Due</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
        @forelse($borrowings as $b)
            <tr class="{{ $b->status === 'overdue' ? 'table-danger' : '' }}">
                <td class="fw-semibold">{{ $b->book->title }}</td>
                <td>{{ $b->borrower_name }}<div class="small text-muted">{{ $b->borrower_id_number }}</div></td>
                <td>{{ $b->borrowed_at->format('M d, Y') }}</td>
                <td>
                    {{ $b->due_date->format('M d, Y') }}
                    @if($b->status === 'overdue')<div class="small text-danger fw-semibold">{{ $b->days_overdue }} day(s) late</div>
                    @elseif($b->status === 'borrowed')<div class="small text-muted">{{ $b->days_left }} day(s) left</div>@endif
                </td>
                <td><span class="badge {{ $b->badge_class }}">{{ ucfirst($b->status) }}</span></td>
                <td class="text-end">
                    @unless($b->returned_at)
                        <form action="{{ route('borrowings.return', $b) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-pine">Return</button>
                        </form>
                    @endunless
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-5">Nothing here yet. 🕊️</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
