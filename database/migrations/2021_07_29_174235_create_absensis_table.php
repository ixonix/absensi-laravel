<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAbsensisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('guru_id')->nullable(); // FOREIGN KEY
            $table->date('tglmasuk');
            $table->time('jammasuk')->nullable();
            $table->time('jampulang')->nullable();
            $table->enum('status_absen', ['Masuk', 'Telat'])->default('Masuk');

            $table->timestamps();

            // Relasi Table dengan Table Guru
            $table->foreign('guru_id')->references('id')->on('guru')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('absensi');
    }
}
