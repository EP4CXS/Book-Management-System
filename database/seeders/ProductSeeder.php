<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'To Kill a Mockingbird',
            'author' => 'Harper Lee',
            'genre' => 'Fiction',
            'isbn' => '978-0-06-112008-4',
            'price' => 12.99,
            'description' => 'A gripping tale of racial injustice and childhood innocence in the American South.',
        ]);

        Product::create([
            'name' => '1984',
            'author' => 'George Orwell',
            'genre' => 'Dystopian',
            'isbn' => '978-0-452-26423-5',
            'price' => 13.99,
            'description' => 'A haunting novel of totalitarianism and surveillance that remains undeniably relevant.',
        ]);

        Product::create([
            'name' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'genre' => 'Fiction',
            'isbn' => '978-0-7432-7356-5',
            'price' => 11.99,
            'description' => 'An masterpiece of American literature exploring themes of wealth, love, and the American Dream.',
        ]);

        Product::create([
            'name' => 'Pride and Prejudice',
            'author' => 'Jane Austen',
            'genre' => 'Romance',
            'isbn' => '978-0-14-143951-8',
            'price' => 9.99,
            'description' => 'A witty and engaging novel of manners featuring one of literature\'s most beloved heroines.',
        ]);

        Product::create([
            'name' => 'The Catcher in the Rye',
            'author' => 'J.D. Salinger',
            'genre' => 'Fiction',
            'isbn' => '978-0-316-76948-0',
            'price' => 15.99,
            'description' => 'A controversial and influential novel following the misadventures of teenager Holden Caulfield.',
        ]);

        Product::create([
            'name' => 'Sapiens',
            'author' => 'Yuval Noah Harari',
            'genre' => 'Non-Fiction',
            'isbn' => '978-0-06-231609-7',
            'price' => 18.99,
            'description' => 'A fascinating exploration of how Homo sapiens came to dominate the world.',
        ]);
    }
}
