<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add missing composite indexes:
 * - messages: (receiver_id, read_at) for unread count queries on every page load
 * - messages: (sender_id, receiver_id) for conversation thread lookups
 * - bookings: (listing_id, status, start_date, end_date) for overlap checks
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->index(['receiver_id', 'read_at'], 'messages_receiver_unread_idx');
            $table->index(['sender_id', 'receiver_id'], 'messages_conversation_idx');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->index(
                ['listing_id', 'status', 'start_date', 'end_date'],
                'bookings_overlap_check_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex('messages_receiver_unread_idx');
            $table->dropIndex('messages_conversation_idx');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex('bookings_overlap_check_idx');
        });
    }
};
