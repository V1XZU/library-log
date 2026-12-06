<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BorrowingFactory extends Factory
{
    public function definition(): array
    {
        $borrowed = now()->subDays(fake()->numberBetween(1, 5));

        return [
            'book_id'            => Book::factory(),
            'borrower_name'      => fake()->name(),
            'borrower_id_number' => fake()->numerify('2##-#####'),
            'borrowed_at'        => $borrowed->toDateString(),
            'due_date'           => now()->addDays(fake()->numberBetween(3, 14))->toDateString(),
            'returned_at'        => null,
        ];
    }

    public function active(): static
    {
        return $this->state(fn () => []);
    }

    public function overdue(): static
    {
        return $this->state(function () {
            $borrowed = now()->subDays(fake()->numberBetween(20, 30));
            return [
                'borrowed_at' => $borrowed->toDateString(),
                'due_date'    => now()->subDays(fake()->numberBetween(2, 10))->toDateString(),
            ];
        });
    }

    public function returned(): static
    {
        return $this->state(function () {
            $borrowed = now()->subDays(fake()->numberBetween(15, 25));
            return [
                'borrowed_at' => $borrowed->toDateString(),
                'due_date'    => $borrowed->copy()->addDays(14)->toDateString(),
                'returned_at' => $borrowed->copy()->addDays(fake()->numberBetween(3, 12))->toDateString(),
            ];
        });
    }
}
