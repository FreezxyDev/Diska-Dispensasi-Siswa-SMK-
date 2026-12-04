<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('izins', function (Blueprint $table) {
            // Surat pendukung tambahan (dari guru/orangtua/dll) yang diunggah setelah izin dibuat
            $table->string('surat_pendukung')->nullable()->after('surat_dokter');
            // Catatan penolakan dari wali kelas atau kesiswaan
            $table->text('catatan_wali')->nullable()->after('status_wali');
            $table->text('catatan_kesiswaan')->nullable()->after('status_kesiswaan');
        });
    }

    public function down(): void
    {
        Schema::table('izins', function (Blueprint $table) {
            $table->dropColumn(['surat_pendukung', 'catatan_wali', 'catatan_kesiswaan']);
        });
    }
};
