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
        Schema::create('orderlines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                ->constrained()                                // references orders.id
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->string('artist')->collation('nocase');       // snapshot: copied from record at time of order
            $table->string('title')->collation('nocase');        // snapshot: copied from record at time of order
            $table->char('mb_id', 36)->nullable();               // snapshot: nullable if the record had no mb_id
            $table->unsignedInteger('quantity');
            $table->decimal('total_price', 6, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orderlines');
    }
};
