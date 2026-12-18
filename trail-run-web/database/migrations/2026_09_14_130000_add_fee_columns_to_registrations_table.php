<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->decimal('biaya_tiket', 15, 2)->default(0)->after('kode_pendaftaran');
            $table->decimal('biaya_layanan', 15, 2)->default(10000)->after('biaya_tiket');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn(['biaya_tiket', 'biaya_layanan']);
        });
    }
};
