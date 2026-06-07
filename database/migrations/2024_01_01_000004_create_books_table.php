<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('isbn', 13);
            $table->decimal('price', 10, 2);
            $table->text('description')->nullable();
            $table->string('cover_url')->nullable();

            $table->foreignId('author_id')->nullable()
                ->constrained('authors')->nullOnDelete();
            $table->foreignId('publisher_id')->nullable()
                ->constrained('publishers')->nullOnDelete();
            $table->foreignId('category_id')->nullable()
                ->constrained('categories')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
