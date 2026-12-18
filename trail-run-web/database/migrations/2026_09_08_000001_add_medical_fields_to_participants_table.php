<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            if (!Schema::hasColumn('participants', 'golongan_darah')) {
                $table->string('golongan_darah', 5)->nullable()->after('ukuran_jersey');
            }
            if (!Schema::hasColumn('participants', 'pengalaman_trail')) {
                $table->string('pengalaman_trail')->nullable()->after('golongan_darah');
            }
            if (!Schema::hasColumn('participants', 'riwayat_penyakit')) {
                $table->text('riwayat_penyakit')->nullable()->after('pengalaman_trail');
            }
            if (!Schema::hasColumn('participants', 'catatan_medis')) {
                $table->text('catatan_medis')->nullable()->after('riwayat_penyakit');
            }
        });
    }

    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn(['golongan_darah', 'pengalaman_trail', 'riwayat_penyakit', 'catatan_medis']);
        });
    }
};
