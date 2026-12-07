@csrf

<div class="row g-3">

    <div class="col-md-8">
        <label class="form-label" for="title">Title</label>

        <input type="text"
            id="title"
            name="title"
            value="{{ old('title', $book->title) }}"
            class="form-control @error('title') is-invalid @enderror">

        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="author">Author</label>

        <input type="text"
            id="author"
            name="author"
            value="{{ old('author', $book->author) }}"
            class="form-control @error('author') is-invalid @enderror">

        @error('author')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-5">
        <label class="form-label" for="isbn">ISBN</label>

        <input type="text"
            id="isbn"
            name="isbn"
            value="{{ old('isbn', $book->isbn) }}"
            class="form-control @error('isbn') is-invalid @enderror">

        @error('isbn')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="category">Category</label>

        <input type="text"
            id="category"
            name="category"
            list="cats"
            value="{{ old('category', $book->category) }}"
            class="form-control @error('category') is-invalid @enderror"
            placeholder="Fiction, Science, IT…">

        <datalist id="cats">
            @foreach($categories as $c)
                <option value="{{ $c }}">
            @endforeach
        </datalist>

        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label" for="copies_available">
            Copies available
        </label>

        <input type="number"
            min="0"
            id="copies_available"
            name="copies_available"
            value="{{ old('copies_available', $book->copies_available) }}"
            class="form-control @error('copies_available') is-invalid @enderror">

        @error('copies_available')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>

<div class="mt-4 d-flex gap-2">

    <button class="btn btn-pine px-4">
        Save book
    </button>

    <a href="{{ route('books.index') }}"
       class="btn btn-outline-secondary">
        Cancel
    </a>

</div>