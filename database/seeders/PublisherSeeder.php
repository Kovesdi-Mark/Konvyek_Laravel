<?php

namespace Database\Seeders;

use App\Models\Publisher;
use Illuminate\Database\Seeder;

class PublisherSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Penguin Random House', 'HarperCollins', 'Simon & Schuster', 'Macmillan Publishers', 'Hachette Livre'] as $name) {
            Publisher::create(['name' => $name]);
        }
    }
}
