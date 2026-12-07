<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
</head>
<body>

    <h1>Edit Book</h1>

    <a href="{{ route('books.index') }}">Back to Books</a>

    @if ($errors->any())
        <div>
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Book Title:</label>
            <input type="text" name="title"
                value="{{ old('title', $book->title) }}" required>
        </div>

        <div>
            <label>Author:</label>
            <input type="text" name="author"
                value="{{ old('author', $book->author) }}" required>
        </div>

        <div>
            <label>ISBN:</label>
            <input type="text" name="isbn"
                value="{{ old('isbn', $book->isbn) }}" required>
        </div>

        <div>
            <label>Category:</label>
            <input type="text" name="category"
                value="{{ old('category', $book->category) }}" required>
        </div>

        <div>
            <label>Available Copies:</label>
            <input type="number" name="copies_available"
                value="{{ old('copies_available', $book->copies_available) }}"
                min="0" required>
        </div>

        <button type="submit">Update Book</button>
    </form>

</body>
</html>