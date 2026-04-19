<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsAktifToTahunAkademikTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('tahun_akademik', function (Blueprint $table) {
            $table->boolean('is_aktif')->default(false)->after('nama');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tahun_akademik', function (Blueprint $table) {
            $table->dropColumn('is_aktif');
        });
    }
}
