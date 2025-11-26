<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $books = [
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'isbn' => '9780743273565',
                'published_year' => 1925,
                'total_copies' => 5,
                'available_copies' => 3,
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'isbn' => '9780061120084',
                'published_year' => 1960,
                'total_copies' => 4,
                'available_copies' => 2,
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'isbn' => '9780451524935',
                'published_year' => 1949,
                'total_copies' => 6,
                'available_copies' => 4,
            ],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'isbn' => '9780141439518',
                'published_year' => 1813,
                'total_copies' => 3,
                'available_copies' => 3,
            ],
            [
                'title' => 'The Catcher in the Rye',
                'author' => 'J.D. Salinger',
                'isbn' => '9780316769174',
                'published_year' => 1951,
                'total_copies' => 4,
                'available_copies' => 1,
            ],
            [
                'title' => 'Lord of the Flies',
                'author' => 'William Golding',
                'isbn' => '9780571056866',
                'published_year' => 1954,
                'total_copies' => 5,
                'available_copies' => 5,
            ],
            [
                'title' => 'Jane Eyre',
                'author' => 'Charlotte Brontë',
                'isbn' => '9780142437209',
                'published_year' => 1847,
                'total_copies' => 3,
                'available_copies' => 2,
            ],
            [
                'title' => 'The Hobbit',
                'author' => 'J.R.R. Tolkien',
                'isbn' => '9780547928227',
                'published_year' => 1937,
                'total_copies' => 8,
                'available_copies' => 6,
            ],
            [
                'title' => 'Fahrenheit 451',
                'author' => 'Ray Bradbury',
                'isbn' => '9781451673319',
                'published_year' => 1953,
                'total_copies' => 4,
                'available_copies' => 3,
            ],
            [
                'title' => 'Of Mice and Men',
                'author' => 'John Steinbeck',
                'isbn' => '9780140177398',
                'published_year' => 1937,
                'total_copies' => 5,
                'available_copies' => 4,
            ],
        ];

        foreach ($books as $bookData) {
            Book::updateOrCreate(
                ['isbn' => $bookData['isbn']],
                $bookData
            );
        }

        $this->command->info('Books seeded successfully!');
    }
}
