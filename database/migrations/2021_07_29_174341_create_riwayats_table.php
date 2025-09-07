<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRiwayatsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('riwayat', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('guru_id')->nullable(); // FOREIGN KEY
            // $table->unsignedBigInteger('absen_id')->nullable(); // FOREIGN KEY
            $table->date('tglabsen');
            $table->time('jammasuk')->nullable();
            $table->time('jampulang')->nullable();
            $table->enum('status_riwayat', ['Masuk-Tepat', 'Masuk-Telat'])->default('Masuk-Tepat');
            $table->enum('status_pulang', ['PulangAwal', 'Pulang', 'BelumPulang'])->default('BelumPulang');
            $table->string('keterangan')->nullable();
            $table->timestamps();

            // Relasi Table dengan Table Guru
            $table->foreign('guru_id')->references('id')->on('guru')->onDelete('cascade')->onUpdate('cascade');
            // $table->foreign('absen_id')->references('id')->on('absensi')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('riwayat');
    }
}
