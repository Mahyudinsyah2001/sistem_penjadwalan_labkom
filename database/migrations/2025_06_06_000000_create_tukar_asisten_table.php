<?php
// database/migrations/2025_06_06_000000_create_tukar_asisten_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tukar_asisten', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jadwal_id');
            $table->unsignedBigInteger('asisten_lama_id');
            $table->unsignedBigInteger('asisten_pengganti_id');
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->timestamps();

            $table->foreign('jadwal_id')->references('id')->on('data_jadwal')->onDelete('cascade');
            $table->foreign('asisten_lama_id')->references('id')->on('data_asisten')->onDelete('cascade');
            $table->foreign('asisten_pengganti_id')->references('id')->on('data_asisten')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tukar_asisten');
    }
};
