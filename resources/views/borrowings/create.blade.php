@extends('layouts.app')
@section('title', 'Borrow a Book')

@section('content')
<h1 class="mb-3">Borrow a book</h1>
<div class="paper p-4">
    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="book_id">Book</label>
                <select id="book_id" name="book_id" class="form-select @error('book_id') is-invalid @enderror">
                    <option value="">— choose a book —</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" @selected(old('book_id', $selected) == $book->id)>
                            {{ $book->title }} — {{ $book->author }} ({{ $book->copies_available }} left)
                        </option>
                    @endforeach
                </select>
                @error('book_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="borrower_name">Borrower name</label>
                <input type="text" id="borrower_name" name="borrower_name" value="{{ old('borrower_name') }}" class="form-control @error('borrower_name') is-invalid @enderror">
                @error('borrower_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="borrower_id_number">Student / employee ID</label>
                <input type="text" id="borrower_id_number" name="borrower_id_number" value="{{ old('borrower_id_number') }}" class="form-control @error('borrower_id_number') is-invalid @enderror">
                @error('borrower_id_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="due_date">Due date</label>
                <input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}" class="form-control @error('due_date') is-invalid @enderror">
                @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="mt-2 d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-dark" data-days="7">+7 days</button>
                    <button type="button" class="btn btn-sm btn-outline-dark" data-days="14">+14 days</button>
                    <button type="button" class="btn btn-sm btn-outline-dark" data-days="30">+30 days</button>
                </div>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-pine px-4">Borrow</button>
            <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
    // +7 / +14 / +30 day buttons
    document.querySelectorAll('[data-days]').forEach(btn => btn.addEventListener('click', () => {
        const d = new Date();
        d.setDate(d.getDate() + parseInt(btn.dataset.days));
        const pad = n => String(n).padStart(2, '0');
        document.getElementById('due_date').value = `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    }));
</script>
@endsection
