<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add unique constraint on email to OTP tables so only one valid OTP
 * can exist per email at a time, preventing brute-force with old OTPs.
 *
 * The application layer should DELETE the old row before inserting a new one.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('password_reset_otps', function (Blueprint $table) {
            // Drop the plain index first, then add unique
            $table->dropIndex(['email']);
            $table->unique('email');
        });

        Schema::table('email_verification_otps', function (Blueprint $table) {
            $table->dropIndex(['email']);
            $table->unique('email');
        });
    }

    public function down(): void
    {
        Schema::table('password_reset_otps', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->index('email');
        });

        Schema::table('email_verification_otps', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->index('email');
        });
    }
};
