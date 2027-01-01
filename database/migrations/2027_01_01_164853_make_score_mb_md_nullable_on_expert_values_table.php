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
        Schema::table('expert_values', function (Blueprint $table) {
            $table->decimal('score', 3, 1)->nullable()->change();
            $table->decimal('mb', 3, 2)->nullable()->change();
            $table->decimal('md', 3, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expert_values', function (Blueprint $table) {
            $table->decimal('score', 3, 1)->nullable(false)->change();
            $table->decimal('mb', 3, 2)->nullable(false)->change();
            $table->decimal('md', 3, 2)->nullable(false)->change();
        });
    }
};
