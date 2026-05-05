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
        Schema::create('listing_availabilities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('listing_id')->index();
            $table->date('date')->index();
            $table->boolean('is_available')->default(true);
            $table->decimal('override_price', 10, 2)->nullable();
            $table->string('note')->nullable();
            $table->timestamps();

            $table->unique(['listing_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listing_availabilities');
    }
};
