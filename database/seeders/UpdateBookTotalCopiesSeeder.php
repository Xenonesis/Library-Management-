<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class UpdateBookTotalCopiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Update existing books to set total_copies
        $books = Book::whereNull('total_copies')->orWhere('total_copies', 0)->get();
        
        foreach ($books as $book) {
            // Set total_copies to be at least equal to available_copies
            // For books with 0 available, assume at least 1 total copy
            $totalCopies = max($book->available_copies, 1);
            
            $book->update(['total_copies' => $totalCopies]);
            
            $this->command->info("Updated: {$book->title} - Total: {$totalCopies}");
        }
        
        $this->command->info("Book total copies updated successfully!");
    }
}