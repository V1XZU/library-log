<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::factory(15)->create([
            'copies_available' => 3,
        ]);

        // 4 returned borrowings
        foreach ($books->take(4) as $book) {
            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => fake()->name(),
                'borrower_id_number' => fake()->numerify('2026-####'),
                'borrowed_at' => today()->subDays(10),
                'due_date' => today()->subDays(5),
                'returned_at' => today()->subDays(2),
            ]);
        }

        // 3 currently borrowed
        foreach ($books->slice(4, 3) as $book) {
            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => fake()->name(),
                'borrower_id_number' => fake()->numerify('2026-####'),
                'borrowed_at' => today()->subDays(3),
                'due_date' => today()->addDays(7),
                'returned_at' => null,
            ]);

            $book->decrement('copies_available');
        }

        // 3 overdue
        foreach ($books->slice(7, 3) as $book) {
            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => fake()->name(),
                'borrower_id_number' => fake()->numerify('2026-####'),
                'borrowed_at' => today()->subDays(10),
                'due_date' => today()->subDays(2),
                'returned_at' => null,
            ]);

            $book->decrement('copies_available');
        }
    }
}
