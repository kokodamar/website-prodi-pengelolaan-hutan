<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameJurusanToGelarAkademikInRiwayatPendidikansTable extends Migration
{
    public function up()
    {
        Schema::table('riwayat_pendidikans', function (Blueprint $table) {
            $table->renameColumn('jurusan', 'gelar_akademik');
        });
    }

    public function down()
    {
        Schema::table('riwayat_pendidikans', function (Blueprint $table) {
            $table->renameColumn('gelar_akademik', 'jurusan');
        });
    }
}
