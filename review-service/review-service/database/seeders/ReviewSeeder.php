<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('reviews')->insert([
            // Reviews for Book ID 1
            [
                'book_id'    => 1,
                'rating'     => 5,
                'comment'    => 'A must-read for any aspiring developer. Clear and concise.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'book_id'    => 1,
                'rating'     => 4,
                'comment'    => 'Great introductory material, though a bit fast-paced.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Review for Book ID 2
            [
                'book_id'    => 2,
                'rating'     => 5,
                'comment'    => 'This book takes your skills to the next level. Highly recommended.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
