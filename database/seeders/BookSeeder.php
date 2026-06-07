<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => "Harry Potter and the Philosopher's Stone", 'isbn' => '9780747532699', 'price' => 15.00, 'description' => 'A young wizard discovers his magical heritage and attends Hogwarts School. Adventures ensue with friends and foes.', 'cover_url' => 'https://example.com/cover1.jpg',  'author_id' => 1, 'publisher_id' => 1, 'category_id' => 1],
            ['title' => 'It',                                       'isbn' => '9780451169518', 'price' => 20.00, 'description' => 'A group of children confront a shape-shifting evil in their town. Years later, they reunite to defeat it.',         'cover_url' => 'https://example.com/cover2.jpg',  'author_id' => 2, 'publisher_id' => 2, 'category_id' => 2],
            ['title' => 'The Hobbit',                               'isbn' => '9780261102217', 'price' => 12.00, 'description' => 'Bilbo Baggins embarks on an unexpected journey with dwarves to reclaim their homeland.',                          'cover_url' => 'https://example.com/cover3.jpg',  'author_id' => 3, 'publisher_id' => 3, 'category_id' => 5],
            ['title' => 'A Game of Thrones',                        'isbn' => '9780553103540', 'price' => 18.00, 'description' => 'Noble families vie for control of the Iron Throne in a land of intrigue and war.',                              'cover_url' => 'https://example.com/cover4.jpg',  'author_id' => 4, 'publisher_id' => 4, 'category_id' => 1],
            ['title' => 'Murder on the Orient Express',             'isbn' => '9780062073495', 'price' => 10.00, 'description' => 'Detective Hercule Poirot solves a murder aboard a luxurious train.',                                            'cover_url' => 'https://example.com/cover5.jpg',  'author_id' => 5, 'publisher_id' => 5, 'category_id' => 3],
            ['title' => 'The Shining',                              'isbn' => '9780385121675', 'price' => 22.00, 'description' => 'A family caretakes an isolated hotel where supernatural forces drive the father mad.',                          'cover_url' => 'https://example.com/cover6.jpg',  'author_id' => 2, 'publisher_id' => 1, 'category_id' => 2],
            ['title' => 'The Fellowship of the Ring',               'isbn' => '9780261103573', 'price' => 25.00, 'description' => 'Frodo Baggins sets out to destroy a powerful ring with a fellowship of allies.',                                'cover_url' => 'https://example.com/cover7.jpg',  'author_id' => 3, 'publisher_id' => 2, 'category_id' => 1],
            ['title' => 'And Then There Were None',                 'isbn' => '9780062073488', 'price' => 14.00, 'description' => 'Ten strangers are invited to an island where they are killed one by one.',                                     'cover_url' => 'https://example.com/cover8.jpg',  'author_id' => 5, 'publisher_id' => 3, 'category_id' => 3],
            ['title' => 'A Clash of Kings',                         'isbn' => '9780553579901', 'price' => 19.00, 'description' => 'War rages across Westeros as kings clash for power.',                                                           'cover_url' => 'https://example.com/cover9.jpg',  'author_id' => 4, 'publisher_id' => 4, 'category_id' => 4],
            ['title' => 'Carrie',                                   'isbn' => '9780385086950', 'price' => 16.00, 'description' => 'A teenage girl with telekinetic powers seeks revenge on her tormentors.',                                       'cover_url' => 'https://example.com/cover10.jpg', 'author_id' => 2, 'publisher_id' => 5, 'category_id' => 2],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
