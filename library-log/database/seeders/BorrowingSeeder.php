<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        // 4 returned (copies already back on the shelf)
        for ($i = 0; $i < 4; $i++) {
            Borrowing::factory()->returned()->create([
                'book_id' => Book::inRandomOrder()->value('id'),
            ]);
        }

        // 4 still borrowed + 4 overdue (these keep a copy out)
        foreach (['active', 'overdue'] as $state) {
            for ($i = 0; $i < 4; $i++) {
                $book = Book::available()->inRandomOrder()->first();
                Borrowing::factory()->{$state}()->create(['book_id' => $book->id]);
                $book->decrement('copies_available');
            }
        }
    }
}
