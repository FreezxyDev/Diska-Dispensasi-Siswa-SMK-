<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom untuk menyimpan guru yang menyetujui izin.
     * - wali_guru_id     : FK ke tabel gurus (wali kelas yang approve)
     * - kesiswaan_guru_id: FK ke tabel gurus (staf kesiswaan yang approve)
     */
    public function up(): void
    {
        Schema::table('izins', function (Blueprint $table) {
            $table->unsignedBigInteger('wali_guru_id')->nullable()->after('status_kesiswaan');
            $table->unsignedBigInteger('kesiswaan_guru_id')->nullable()->after('wali_guru_id');

            $table->foreign('wali_guru_id')->references('id')->on('gurus')->nullOnDelete();
            $table->foreign('kesiswaan_guru_id')->references('id')->on('gurus')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('izins', function (Blueprint $table) {
            $table->dropForeign(['wali_guru_id']);
            $table->dropForeign(['kesiswaan_guru_id']);
            $table->dropColumn(['wali_guru_id', 'kesiswaan_guru_id']);
        });
    }
};
