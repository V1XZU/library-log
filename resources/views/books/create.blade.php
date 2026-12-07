@extends('layouts.app')

@section('title', 'Add Book')

@section('content')

<h1 class="mb-3">Add a book</h1>

<div class="paper p-4">

    <form action="{{ route('books.store') }}" method="POST">

        @include('books._form')

    </form>

</div>

@endsection