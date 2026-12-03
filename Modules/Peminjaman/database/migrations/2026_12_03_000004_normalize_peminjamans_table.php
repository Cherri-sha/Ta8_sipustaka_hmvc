<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('peminjamans')) {
            return;
        }

        Schema::table('peminjamans', function (Blueprint $table) {
            if (! Schema::hasColumn('peminjamans', 'berkas')) {
                $table->string('berkas')->nullable();
            }

            if (! Schema::hasColumn('peminjamans', 'nama_berkas')) {
                $table->string('nama_berkas')->nullable();
            }
        });

        if (Schema::hasColumn('peminjamans', 'bukti_file')) {
            DB::table('peminjamans')
                ->whereNull('berkas')
                ->whereNotNull('bukti_file')
                ->update(['berkas' => DB::raw('bukti_file')]);

            Schema::table('peminjamans', function (Blueprint $table) {
                $table->dropColumn('bukti_file');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('peminjamans')) {
            return;
        }

        Schema::table('peminjamans', function (Blueprint $table) {
            if (Schema::hasColumn('peminjamans', 'berkas')) {
                $table->dropColumn('berkas');
            }

            if (Schema::hasColumn('peminjamans', 'nama_berkas')) {
                $table->dropColumn('nama_berkas');
            }
        });
    }
};
