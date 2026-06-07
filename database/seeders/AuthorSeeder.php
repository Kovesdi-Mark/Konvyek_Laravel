<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            ['name' => 'J.K. Rowling',       'bio' => 'British author best known for the Harry Potter fantasy series, which has sold millions worldwide and been adapted into films.'],
            ['name' => 'Stephen King',       'bio' => 'American author of horror, supernatural fiction, suspense, and fantasy novels, with over 60 books published.'],
            ['name' => 'J.R.R. Tolkien',     'bio' => 'English writer and philologist famous for The Hobbit and The Lord of the Rings, pioneering high fantasy literature.'],
            ['name' => 'George R.R. Martin', 'bio' => 'American novelist and screenwriter renowned for A Song of Ice and Fire series, adapted into Game of Thrones TV show.'],
            ['name' => 'Agatha Christie',    'bio' => 'English writer known as the Queen of Crime, author of 66 detective novels featuring characters like Hercule Poirot.'],
        ];

        foreach ($authors as $author) {
            Author::create($author);
        }
    }
}
