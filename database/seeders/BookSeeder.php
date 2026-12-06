<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['Noli Me Tangere', 'José Rizal', '9780140445084', 'Fiction', 4],
            ['El Filibusterismo', 'José Rizal', '9780824805326', 'Fiction', 3],
            ['Clean Code', 'Robert C. Martin', '9780132350884', 'IT', 3],
            ['The Pragmatic Programmer', 'Andrew Hunt', '9780135957059', 'IT', 2],
            ['Introduction to Algorithms', 'Thomas H. Cormen', '9780262046305', 'IT', 3],
            ['Eloquent JavaScript', 'Marijn Haverbeke', '9781593279509', 'IT', 2],
            ['A Brief History of Time', 'Stephen Hawking', '9780553380163', 'Science', 3],
            ['Cosmos', 'Carl Sagan', '9780345539434', 'Science', 2],
            ['The Selfish Gene', 'Richard Dawkins', '9780198788607', 'Science', 2],
            ['Sapiens', 'Yuval Noah Harari', '9780062316097', 'History', 4],
            ['Guns, Germs, and Steel', 'Jared Diamond', '9780393354324', 'History', 2],
            ['The Hobbit', 'J.R.R. Tolkien', '9780547928227', 'Fantasy', 5],
            ['Harry Potter and the Sorcerer\'s Stone', 'J.K. Rowling', '9780590353427', 'Fantasy', 4],
            ['To Kill a Mockingbird', 'Harper Lee', '9780061120084', 'Fiction', 3],
            ['Calculus: Early Transcendentals', 'James Stewart', '9781285741550', 'Math', 2],
            ['Discrete Mathematics', 'Kenneth Rosen', '9781259676512', 'Math', 3],
            ['Atomic Habits', 'James Clear', '9780735211292', 'Self-Help', 4],
        ];

        foreach ($books as [$title, $author, $isbn, $category, $copies]) {
            Book::create([
                'title' => $title, 'author' => $author, 'isbn' => $isbn,
                'category' => $category, 'copies_available' => $copies,
            ]);
        }
    }
}
