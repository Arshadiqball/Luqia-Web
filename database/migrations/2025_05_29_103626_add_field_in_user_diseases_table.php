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
        Schema::table('user_diseases', function (Blueprint $table) {
            $table->unsignedBigInteger('genetic_disease_variant_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_diseases', function (Blueprint $table) {
            $table->dropColumn('genetic_disease_variant_id');
        });
    }
};
