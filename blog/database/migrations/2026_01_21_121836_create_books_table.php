<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('isbn13');
            $table->string('title');
            $table->integer('pages');
            $table->decimal('price', total: 8,places: 2)->default(0);
            $table->integer("tax")->default(4);
            $table->integer("stock")->default(0);
            $table->string("image")->nullable();

            //$table->foreignId('author_id')->constrained()->onDelete('cascade');

            //$table->unsignedBigInteger("author_id");
            //$table->foreign("author_id")->references("id")->on("authors")->onDelete("cascade");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
