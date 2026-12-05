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
        Schema::create('records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('genre_id')
                ->constrained()                                // references genres.id
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->string('artist')->collation('nocase');
            $table->string('title')->collation('nocase');
            $table->char('mb_id', 36)->unique();                 // MusicBrainz ID, always exactly 36 characters
            $table->decimal('price', 5, 2)->default(19.99);      // up to 999.99
            $table->unsignedInteger('stock')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('records');
    }
};
