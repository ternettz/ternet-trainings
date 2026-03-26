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
        Schema::table('training_categories', function (Blueprint $table) {
            $table->unique('name');
        });

        Schema::table('trainers', function (Blueprint $table) {
            $table->dropColumn('profession');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trainers', function (Blueprint $table) {
            $table->string('profession');
        });

        Schema::table('training_categories', function (Blueprint $table) {
            $table->dropUnique(['name']);
        });
    }
};
