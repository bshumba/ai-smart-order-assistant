<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('quotation_items', function (Blueprint $table) {
            $table->string('unit');
        });

        Schema::table('quotation_items', function (Blueprint $table) {
            $table->decimal('unit_price', 10, 2)->nullable()->change();
            $table->decimal('line_total', 10, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotation_items', function (Blueprint $table) {
            $table->decimal('unit_price', 10, 2)->nullable(false)->change();
            $table->decimal('line_total', 10, 2)->nullable(false)->change();
        });

        Schema::table('quotation_items', function (Blueprint $table) {
            $table->dropColumn('unit');
        });
    }
};
