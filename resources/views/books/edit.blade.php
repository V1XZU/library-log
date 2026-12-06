@extends('layouts.app')
@section('title', 'Edit Book')

@section('content')
<h1 class="mb-3">Edit “{{ $book->title }}”</h1>
<div class="paper p-4">
    <form action="{{ route('books.update', $book) }}" method="POST">
        @method('PUT')
        @include('books._form')
    </form>
</div>
@endsection
