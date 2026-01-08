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
        Schema::table('plumber_requests', function (Blueprint $table) {
            // unitType kolonu yoksa ekle
            if (!Schema::hasColumn('plumber_requests', 'unitType')) {
                $table->string('unitType')->nullable()->after('problemDescription');
            }
            
            // detectedCategory kolonu yoksa ekle
            if (!Schema::hasColumn('plumber_requests', 'detectedCategory')) {
                $table->string('detectedCategory')->nullable()->after('unitType');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plumber_requests', function (Blueprint $table) {
            if (Schema::hasColumn('plumber_requests', 'detectedCategory')) {
                $table->dropColumn('detectedCategory');
            }
            // unitType kolonunu silme, çünkü başka bir migration'da var
        });
    }
};
