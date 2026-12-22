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
        if (Schema::hasTable('tbl_jadwal_ujian')) {
            Schema::table('tbl_jadwal_ujian', function (Blueprint $table) {
                if (!Schema::hasColumn('tbl_jadwal_ujian', 'nama_pengawas_2_uts')) {
                    $table->string('nama_pengawas_2_uts', 150)->nullable()->after('master_paraf_uas');
                }
                if (!Schema::hasColumn('tbl_jadwal_ujian', 'nama_pengawas_2_uas')) {
                    $table->string('nama_pengawas_2_uas', 150)->nullable()->after('nama_pengawas_2_uts');
                }
                if (!Schema::hasColumn('tbl_jadwal_ujian', 'master_paraf_2_uts')) {
                    $table->longText('master_paraf_2_uts')->nullable()->after('nama_pengawas_2_uas');
                }
                if (!Schema::hasColumn('tbl_jadwal_ujian', 'master_paraf_2_uas')) {
                    $table->longText('master_paraf_2_uas')->nullable()->after('master_paraf_2_uts');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('tbl_jadwal_ujian')) {
            Schema::table('tbl_jadwal_ujian', function (Blueprint $table) {
                $cols = [
                    'nama_pengawas_2_uts',
                    'nama_pengawas_2_uas',
                    'master_paraf_2_uts',
                    'master_paraf_2_uas',
                ];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('tbl_jadwal_ujian', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
