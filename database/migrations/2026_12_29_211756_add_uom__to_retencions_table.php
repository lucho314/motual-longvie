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
      if (!Schema::hasColumn('retencions', 'uom_')) {
        Schema::table('retencions', function (Blueprint $table) {
          $table->decimal('uom_', 10, 2)->default(0.00);
        });
      }

      if (!Schema::hasColumn('retencion_mensuals', 'uom_')) {
        Schema::table('retencion_mensuals', function (Blueprint $table) {
          $table->decimal('uom_', 10, 2)->default(0.00);
        });
      }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
      if (Schema::hasColumn('retencions', 'uom_')) {
        Schema::table('retencions', function (Blueprint $table) {
          $table->dropColumn('uom_');
        });
      }

      if (Schema::hasColumn('retencion_mensuals', 'uom_')) {
        Schema::table('retencion_mensuals', function (Blueprint $table) {
          $table->dropColumn('uom_');
        });
      }
    }
};
