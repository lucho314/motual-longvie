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
      if (!Schema::hasColumn('retencions', 'adel_vaca')) {
        Schema::table('retencions', function (Blueprint $table) {
          $table->decimal('adel_vaca', 10, 2)->default(0.00);
        });
      }

      if (!Schema::hasColumn('retencion_mensuals', 'adel_vaca')) {
        Schema::table('retencion_mensuals', function (Blueprint $table) {
          $table->decimal('adel_vaca', 10, 2)->default(0.00);
        });
      }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
      if (Schema::hasColumn('retencions', 'adel_vaca')) {
        Schema::table('retencions', function (Blueprint $table) {
          $table->dropColumn('adel_vaca');
        });
      }

      if (Schema::hasColumn('retencion_mensuals', 'adel_vaca')) {
        Schema::table('retencion_mensuals', function (Blueprint $table) {
          $table->dropColumn('adel_vaca');
        });
      }
    }
};
