<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendees', function (Blueprint $table) {
            $table->string('last_name')->nullable(false)->change();
            $table->string('email')->nullable(false)->unique()->change();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->string('location')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('attendees', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->string('last_name')->nullable()->change();
            $table->string('email')->nullable()->change();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->string('location')->nullable()->change();
        });
    }
};
