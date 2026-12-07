<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
</head>
<body>

    <h1>Library Management System</h1>

    <h2>Dashboard</h2>

    <p>Total Books: {{ $totalBooks }}</p>
    <p>Currently Borrowed: {{ $totalBorrowed }}</p>
    <p>Overdue Books: {{ $overdueBooks }}</p>

    <hr>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <h2>Book List</h2>

    <a href="{{ route('books.create') }}">Add New Book</a>

    <form action="{{ route('books.index') }}" method="GET">

        <input
            type="text"
            name="q"
            placeholder="Search title, author, or ISBN"
            value="{{ request('q') }}"
        >

        <select name="category">
            <option value="">All Categories</option>

            @foreach ($categories as $category)
                <option value="{{ $category }}"
                    {{ request('category') == $category ? 'selected' : '' }}>
                    {{ $category }}
                </option>
            @endforeach
        </select>

        <button type="submit">Search</button>

        <a href="{{ route('books.index') }}">Clear</a>

    </form>

    <br>

    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Category</th>
                <th>Available Copies</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($books as $book)

                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->isbn }}</td>
                    <td>{{ $book->category }}</td>
                    <td>{{ $book->copies_available }}</td>

                    <td>

                        <a href="{{ route('books.show', $book->id) }}">
                            View
                        </a>

                        |

                        <a href="{{ route('books.edit', $book->id) }}">
                            Edit
                        </a>

                        |

                        <form action="{{ route('books.destroy', $book->id) }}"
                              method="POST"
                              style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                onclick="return confirm('Are you sure you want to delete this book?')">
                                Delete
                            </button>

                        </form>

                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6">No books found.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <br>

    {{ $books->links() }}

</body>
</html>