<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('handover_proofs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();

            // 'pickup' = item handed over to renter, 'return' = item returned to host
            $table->enum('type', ['pickup', 'return'])->index();

            // 'host' or 'renter' — who is uploading this proof
            $table->enum('role', ['host', 'renter'])->index();

            // Up to 5 proof photos
            $table->json('photos');

            // Optional note e.g. "Minor scratch on left side noted"
            $table->text('note')->nullable();

            // Admin/system can flag a dispute on this proof
            $table->boolean('disputed')->default(false);
            $table->text('dispute_note')->nullable();

            $table->timestamps();

            // Each user can only submit one proof per booking per type
            $table->unique(['booking_id', 'uploaded_by', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('handover_proofs');
    }
};
