<!DOCTYPE html>
<html>
<head>
    <title>Book Details</title>
</head>
<body>

    <h1>Book Details</h1>

    <a href="{{ route('books.index') }}">Back to Books</a>

    <hr>

    <h2>{{ $book->title }}</h2>

    <p><strong>Author:</strong> {{ $book->author }}</p>

    <p><strong>ISBN:</strong> {{ $book->isbn }}</p>

    <p><strong>Category:</strong> {{ $book->category }}</p>

    <p><strong>Available Copies:</strong> {{ $book->copies_available }}</p>

    <hr>

    <h2>Borrowing Records</h2>

    @forelse ($book->borrowings as $borrowing)

        <p>
            <strong>Borrower:</strong>
            {{ $borrowing->borrower_name }}
        </p>

        <p>
            <strong>Borrowed Date:</strong>
            {{ $borrowing->borrowed_at }}
        </p>

        <p>
            <strong>Due Date:</strong>
            {{ $borrowing->due_date }}
        </p>

        <p>
            <strong>Returned Date:</strong>
            {{ $borrowing->returned_at ?? 'Not yet returned' }}
        </p>

        <hr>

    @empty

        <p>No borrowing records found for this book.</p>

    @endforelse

    <a href="{{ route('books.edit', $book->id) }}">Edit Book</a>

</body>
</html>